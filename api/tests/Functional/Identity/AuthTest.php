<?php

declare(strict_types=1);

namespace App\Tests\Functional\Identity;

use App\Tests\Support\ApiTestCase;

class AuthTest extends ApiTestCase
{
	public function test_register_signs_in_and_creates_the_default_space(): void
	{
		$user = $this->postJson('/api/v1/auth/register', ['username' => 'Anette', 'password' => self::PASSWORD]);

		self::assertSame('anette', $user['username']);
		// The session id travels only in an HttpOnly, SameSite=Lax cookie (the test storage names it MOCKSESSID,
		// production zentask_session — see framework.yaml).
		$cookies = $this->client->getResponse()->headers->getCookies();
		self::assertCount(1, $cookies);
		self::assertTrue($cookies[0]->isHttpOnly());
		self::assertSame('lax', $cookies[0]->getSameSite());

		self::assertSame('anette', $this->getJson('/api/v1/auth/me')['username']);
		$spaces = $this->getJson('/api/v1/spaces');
		self::assertCount(1, $spaces);
		self::assertSame('ZEN', $spaces[0]['prefix']);
	}

	public function test_register_validates_input(): void
	{
		$response = $this->postJson('/api/v1/auth/register', ['username' => 'a b', 'password' => 'short'], 422);

		$this->assertError($response, 'validation_failed');
		self::assertArrayHasKey('username', $response['error']['violations']);
		self::assertArrayHasKey('password', $response['error']['violations']);
	}

	public function test_username_is_unique_case_insensitively(): void
	{
		$this->createUser('anette');

		$response = $this->postJson('/api/v1/auth/register', ['username' => 'ANETTE', 'password' => self::PASSWORD], 422);

		self::assertSame('This username is already taken.', $response['error']['violations']['username']);
	}

	public function test_login_me_logout(): void
	{
		$this->createUser('anette');

		$this->getJson('/api/v1/auth/me', 401);
		$user = $this->postJson('/api/v1/auth/login', ['username' => 'Anette', 'password' => self::PASSWORD], 200);
		self::assertSame('anette', $user['username']);
		self::assertSame('anette', $this->getJson('/api/v1/auth/me')['username']);

		$this->postJson('/api/v1/auth/logout', null, 204);

		$this->assertError($this->getJson('/api/v1/auth/me', 401), 'unauthenticated');
		$this->getJson('/api/v1/todos', 401);
	}

	public function test_wrong_password_and_unknown_user_answer_the_same(): void
	{
		$this->createUser('anette');

		$wrongPassword = $this->postJson('/api/v1/auth/login', ['username' => 'anette', 'password' => 'nope-nope-nope'], 401);
		$unknownUser = $this->postJson('/api/v1/auth/login', ['username' => 'nobody', 'password' => self::PASSWORD], 401);

		self::assertSame($wrongPassword, $unknownUser);
		$this->assertError($wrongPassword, 'invalid_credentials');
	}

	public function test_login_is_throttled_after_repeated_failures(): void
	{
		$this->createUser('anette');
		$this->client->disableReboot(); // keep the (in-memory) rate limiter between requests

		// login_throttling max_attempts is 3 in the test environment
		for ($i = 0; $i < 3; $i++) {
			$this->postJson('/api/v1/auth/login', ['username' => 'anette', 'password' => 'wrong-password'], 401);
		}

		$response = $this->postJson('/api/v1/auth/login', ['username' => 'anette', 'password' => self::PASSWORD], 401);
		self::assertStringContainsString('Too many login attempts', $response['error']['message']);
	}

	public function test_protected_endpoints_require_a_session(): void
	{
		foreach (['/api/v1/todos', '/api/v1/spaces', '/api/v1/todos/ZEN-00001'] as $uri) {
			$this->assertError($this->getJson($uri, 401), 'unauthenticated');
		}
	}
}
