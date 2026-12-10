<?php

declare(strict_types=1);

namespace App\Tests\Functional\Todo;

use App\Tests\Support\ApiTestCase;

class TodoTest extends ApiTestCase
{
	public function test_full_crud(): void
	{
		$this->loginAs($this->createUser());

		$created = $this->postJson('/api/v1/todos', ['title' => 'Meeting with the contributors', 'description' => 'Agenda in the doc.']);
		self::assertSame('ZEN-00001', $created['key']);
		self::assertSame(1, $created['number']);
		self::assertSame('Agenda in the doc.', $created['description']);
		self::assertFalse($created['completed']);
		self::assertSame('ZEN', $created['space']['prefix']);

		self::assertSame($created, $this->getJson('/api/v1/todos/ZEN-00001'));

		$updated = $this->patchJson('/api/v1/todos/ZEN-00001', ['title' => 'Meeting with Isabelle']);
		self::assertSame('Meeting with Isabelle', $updated['title']);
		self::assertSame('Agenda in the doc.', $updated['description'], 'fields not sent stay as they are');

		$cleared = $this->patchJson('/api/v1/todos/ZEN-00001', ['description' => null]);
		self::assertNull($cleared['description']);

		$this->deleteJson('/api/v1/todos/ZEN-00001');
		$this->getJson('/api/v1/todos/ZEN-00001', 404);
		self::assertSame([], $this->getJson('/api/v1/todos'));
	}

	public function test_complete_and_incomplete(): void
	{
		$this->loginAs($this->createUser());
		$this->postJson('/api/v1/todos', ['title' => 'Lunch with Eddie']);

		$completed = $this->postJson('/api/v1/todos/ZEN-00001/complete', null, 200);
		self::assertTrue($completed['completed']);
		self::assertNotNull($completed['completedAt']);
		self::assertSame($completed['completedAt'], $this->postJson('/api/v1/todos/ZEN-00001/complete', null, 200)['completedAt']);

		$reopened = $this->postJson('/api/v1/todos/ZEN-00001/incomplete', null, 200);
		self::assertFalse($reopened['completed']);
		self::assertNull($reopened['completedAt']);

		self::assertTrue($this->patchJson('/api/v1/todos/ZEN-00001', ['completed' => true])['completed']);
	}

	public function test_list_filters_by_space_and_state(): void
	{
		$this->loginAs($this->createUser());
		$omnetic = $this->postJson('/api/v1/spaces', ['name' => 'Omnetic', 'prefix' => 'OMN']);
		$this->postJson('/api/v1/todos', ['title' => 'Zen one']);
		$this->postJson('/api/v1/todos', ['title' => 'Omn one', 'spaceId' => $omnetic['id']]);
		$this->postJson('/api/v1/todos', ['title' => 'Omn two', 'spaceId' => $omnetic['id']]);
		$this->postJson('/api/v1/todos/OMN-00002/complete', null, 200);

		self::assertSame(['ZEN-00001', 'OMN-00001', 'OMN-00002'], array_column($this->getJson('/api/v1/todos'), 'key'));
		self::assertSame(['OMN-00001', 'OMN-00002'], array_column($this->getJson('/api/v1/todos?spaceId=' . $omnetic['id']), 'key'));
		self::assertSame(['OMN-00002'], array_column($this->getJson('/api/v1/todos?completed=true'), 'key'));
		self::assertSame(['ZEN-00001', 'OMN-00001'], array_column($this->getJson('/api/v1/todos?completed=false'), 'key'));
	}

	public function test_validation(): void
	{
		$this->loginAs($this->createUser());

		$response = $this->postJson('/api/v1/todos', ['title' => '   '], 422);
		self::assertSame('The field is mandatory.', $response['error']['violations']['title']);

		$this->postJson('/api/v1/todos', ['title' => str_repeat('x', 256)], 422);
		$this->postJson('/api/v1/todos', ['title' => 'Fine']);
		$this->patchJson('/api/v1/todos/ZEN-00001', ['title' => ''], 422);
	}

	public function test_keys_are_case_insensitive_in_urls(): void
	{
		$this->loginAs($this->createUser());
		$this->postJson('/api/v1/todos', ['title' => 'Lunch with Eddie']);

		self::assertSame('ZEN-00001', $this->getJson('/api/v1/todos/zen-00001')['key']);
	}

	public function test_malformed_keys_are_not_routed(): void
	{
		$this->loginAs($this->createUser());

		$this->getJson('/api/v1/todos/ZEN00001', 404);
		$this->getJson('/api/v1/todos/..%2Fetc', 404);
	}
}
