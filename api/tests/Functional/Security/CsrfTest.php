<?php

declare(strict_types=1);

namespace App\Tests\Functional\Security;

use App\Tests\Support\ApiTestCase;

class CsrfTest extends ApiTestCase
{
	public function test_state_changing_requests_need_the_header(): void
	{
		$this->loginAs($this->createUser());
		$this->postJson('/api/v1/todos', ['title' => 'Keep me']);

		$this->assertError($this->requestJson('POST', '/api/v1/todos', ['title' => 'Forged'], 403, csrfHeader: false), 'csrf');
		$this->requestJson('PATCH', '/api/v1/todos/ZEN-00001', ['title' => 'Forged'], 403, csrfHeader: false);
		$this->requestJson('DELETE', '/api/v1/todos/ZEN-00001', null, 403, csrfHeader: false);
		$this->requestJson('POST', '/api/v1/auth/logout', null, 403, csrfHeader: false);

		self::assertSame('Keep me', $this->getJson('/api/v1/todos/ZEN-00001')['title']);
	}

	public function test_login_is_protected_too(): void
	{
		$this->createUser('anette');

		$this->requestJson('POST', '/api/v1/auth/login', ['username' => 'anette', 'password' => self::PASSWORD], 403, csrfHeader: false);
	}

	public function test_reads_do_not_need_it_and_responses_are_never_cached(): void
	{
		$this->loginAs($this->createUser());

		$this->requestJson('GET', '/api/v1/todos', null, 200, csrfHeader: false);

		$headers = $this->client->getResponse()->headers;
		self::assertSame('no-store, private', $headers->get('Cache-Control'));
		self::assertSame('nosniff', $headers->get('X-Content-Type-Options'));
		self::assertSame('DENY', $headers->get('X-Frame-Options'));
	}
}
