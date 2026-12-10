<?php

declare(strict_types=1);

namespace App\Tests\Functional\Security;

use App\Tests\Support\ApiTestCase;

/**
 * "A user can only ever see or touch their own todos": every endpoint, for another user's data, answers 404 —
 * the same as for data that does not exist — and changes nothing.
 */
class OwnershipTest extends ApiTestCase
{
	public function test_other_users_todos_and_spaces_are_invisible_and_untouchable(): void
	{
		$anette = $this->createUser('anette');
		$eddie = $this->createUser('eddie');

		$this->loginAs($anette);
		$space = $this->postJson('/api/v1/spaces', ['name' => 'Private', 'prefix' => 'PRV']);
		$this->postJson('/api/v1/todos', ['title' => 'Secret', 'spaceId' => $space['id']]);

		$this->loginAs($eddie);
		self::assertSame([], $this->getJson('/api/v1/todos'));
		self::assertCount(1, $this->getJson('/api/v1/spaces'));

		$this->getJson('/api/v1/todos/PRV-00001', 404);
		$this->patchJson('/api/v1/todos/PRV-00001', ['title' => 'Hacked'], 404);
		$this->postJson('/api/v1/todos/PRV-00001/complete', null, 404);
		$this->postJson('/api/v1/todos/PRV-00001/incomplete', null, 404);
		$this->deleteJson('/api/v1/todos/PRV-00001', 404);

		$this->getJson('/api/v1/spaces/' . $space['id'], 404);
		$this->patchJson('/api/v1/spaces/' . $space['id'], ['name' => 'Hacked'], 404);
		$this->deleteJson('/api/v1/spaces/' . $space['id'], 404);
		$this->getJson('/api/v1/todos?spaceId=' . $space['id'], 404);
		$this->postJson('/api/v1/todos', ['title' => 'Into a foreign space', 'spaceId' => $space['id']], 404);

		$this->loginAs($anette);
		$todo = $this->getJson('/api/v1/todos/PRV-00001');
		self::assertSame('Secret', $todo['title']);
		self::assertFalse($todo['completed']);
		self::assertSame('Private', $this->getJson('/api/v1/spaces/' . $space['id'])['name']);
	}

	public function test_same_key_of_two_users_resolves_to_each_ones_own_todo(): void
	{
		$anette = $this->createUser('anette');
		$eddie = $this->createUser('eddie');

		$this->loginAs($anette);
		$this->postJson('/api/v1/todos', ['title' => 'Anette task']);
		$this->loginAs($eddie);
		$this->postJson('/api/v1/todos', ['title' => 'Eddie task']);

		self::assertSame('Eddie task', $this->getJson('/api/v1/todos/ZEN-00001')['title']);
		$this->loginAs($anette);
		self::assertSame('Anette task', $this->getJson('/api/v1/todos/ZEN-00001')['title']);
	}
}
