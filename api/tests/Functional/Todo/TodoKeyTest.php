<?php

declare(strict_types=1);

namespace App\Tests\Functional\Todo;

use App\Entity\Identity\User;
use App\Entity\Space\Space;
use App\Tests\Support\ApiTestCase;

/**
 * The key rules from the assignment: per user (here: per space of the user), sequential, unique, never reused,
 * prefix and digit count from configuration, generated in application code.
 */
class TodoKeyTest extends ApiTestCase
{
	public function test_keys_are_sequential_per_space(): void
	{
		$this->loginAs($this->createUser());
		$omnetic = $this->postJson('/api/v1/spaces', ['name' => 'Omnetic', 'prefix' => 'OMN']);
		$carvago = $this->postJson('/api/v1/spaces', ['name' => 'Carvago', 'prefix' => 'CRV']);

		$keys = [
			$this->postJson('/api/v1/todos', ['title' => 'a', 'spaceId' => $omnetic['id']])['key'],
			$this->postJson('/api/v1/todos', ['title' => 'b', 'spaceId' => $carvago['id']])['key'],
			$this->postJson('/api/v1/todos', ['title' => 'c', 'spaceId' => $omnetic['id']])['key'],
			$this->postJson('/api/v1/todos', ['title' => 'd'])['key'],
		];

		self::assertSame(['OMN-00001', 'CRV-00001', 'OMN-00002', 'ZEN-00001'], $keys);
	}

	public function test_deleted_keys_are_never_reused(): void
	{
		$this->loginAs($this->createUser());
		$this->postJson('/api/v1/todos', ['title' => 'one']);
		$this->postJson('/api/v1/todos', ['title' => 'two']);

		$this->deleteJson('/api/v1/todos/ZEN-00002');
		$this->deleteJson('/api/v1/todos/ZEN-00001');

		self::assertSame('ZEN-00003', $this->postJson('/api/v1/todos', ['title' => 'three'])['key']);
	}

	public function test_every_user_has_their_own_sequence(): void
	{
		$anette = $this->createUser('anette');
		$eddie = $this->createUser('eddie');

		$this->loginAs($anette);
		$this->postJson('/api/v1/todos', ['title' => 'Anette 1']);
		$this->postJson('/api/v1/todos', ['title' => 'Anette 2']);

		$this->loginAs($eddie);
		self::assertSame('ZEN-00001', $this->postJson('/api/v1/todos', ['title' => 'Eddie 1'])['key']);
	}

	public function test_the_counter_lives_on_the_space(): void
	{
		$user = $this->createUser();
		$this->loginAs($user);
		$this->postJson('/api/v1/todos', ['title' => 'one']);
		$this->postJson('/api/v1/todos', ['title' => 'two']);

		$space = $this->defaultSpace($user);
		$this->em->refresh($space);

		self::assertSame(2, $space->getLastTodoNumber());
	}

	public function test_a_long_running_space_overflows_the_padding_instead_of_wrapping(): void
	{
		$user = $this->createUser();
		$this->loginAs($user);
		$space = $this->defaultSpace($user);
		$space->setLastTodoNumber(99999);
		$this->em->flush();

		self::assertSame('ZEN-100000', $this->postJson('/api/v1/todos', ['title' => 'the 100 000th'])['key']);
	}

	private function defaultSpace(User $user): Space
	{
		$space = $this->em->getRepository(Space::class)->findOneBy(['owner' => $user, 'prefix' => 'ZEN']);
		self::assertNotNull($space);

		return $space;
	}
}
