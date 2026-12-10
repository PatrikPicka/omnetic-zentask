<?php

declare(strict_types=1);

namespace App\Tests\Functional\Space;

use App\Tests\Support\ApiTestCase;

class SpaceTest extends ApiTestCase
{
	public function test_create_normalises_the_prefix(): void
	{
		$this->loginAs($this->createUser());

		$space = $this->postJson('/api/v1/spaces', ['name' => ' Omnetic ', 'prefix' => ' omn ']);

		self::assertSame('Omnetic', $space['name']);
		self::assertSame('OMN', $space['prefix']);
		self::assertSame(0, $space['todoCount']);
		self::assertCount(2, $this->getJson('/api/v1/spaces'));
	}

	public function test_prefix_must_be_unique_per_user(): void
	{
		$this->loginAs($this->createUser());
		$this->postJson('/api/v1/spaces', ['name' => 'Omnetic', 'prefix' => 'OMN']);

		$response = $this->postJson('/api/v1/spaces', ['name' => 'Other', 'prefix' => 'omn'], 422);

		$this->assertError($response, 'validation_failed');
		self::assertStringContainsString('OMN', $response['error']['violations']['prefix']);
		self::assertFalse($this->getJson('/api/v1/spaces/prefix-availability?prefix=omn')['available']);
	}

	public function test_another_user_may_use_the_same_prefix(): void
	{
		$anette = $this->createUser('anette');
		$eddie = $this->createUser('eddie');

		$this->loginAs($anette);
		$this->postJson('/api/v1/spaces', ['name' => 'Carvago', 'prefix' => 'CRV']);

		$this->loginAs($eddie);
		self::assertTrue($this->getJson('/api/v1/spaces/prefix-availability?prefix=CRV')['available']);
		self::assertSame('CRV', $this->postJson('/api/v1/spaces', ['name' => 'Carvago', 'prefix' => 'CRV'])['prefix']);
	}

	public function test_prefix_format_is_validated(): void
	{
		$this->loginAs($this->createUser());

		foreach (['', 'A', '1AB', 'OMN-X', 'ABCDEFGHIJK'] as $prefix) {
			$response = $this->postJson('/api/v1/spaces', ['name' => 'Bad', 'prefix' => $prefix], 422);
			self::assertArrayHasKey('prefix', $response['error']['violations'], $prefix);
		}

		self::assertSame(
			['prefix' => 'OMN-X', 'valid' => false, 'available' => false],
			$this->getJson('/api/v1/spaces/prefix-availability?prefix=omn-x'),
		);
	}

	public function test_rename_keeps_the_prefix(): void
	{
		$this->loginAs($this->createUser());
		$space = $this->postJson('/api/v1/spaces', ['name' => 'Omnetic', 'prefix' => 'OMN']);

		$renamed = $this->patchJson('/api/v1/spaces/' . $space['id'], ['name' => 'Omnetic DMS', 'prefix' => 'XYZ']);

		self::assertSame('Omnetic DMS', $renamed['name']);
		self::assertSame('OMN', $renamed['prefix']);
	}

	public function test_delete_removes_its_todos_and_keeps_the_prefix_reserved(): void
	{
		$this->loginAs($this->createUser());
		$space = $this->postJson('/api/v1/spaces', ['name' => 'Omnetic', 'prefix' => 'OMN']);
		$this->postJson('/api/v1/todos', ['title' => 'In Omnetic', 'spaceId' => $space['id']]);

		$this->deleteJson('/api/v1/spaces/' . $space['id']);

		$this->getJson('/api/v1/spaces/' . $space['id'], 404);
		$this->getJson('/api/v1/todos/OMN-00001', 404);
		self::assertSame([], $this->getJson('/api/v1/todos'));
		// A new space with the same prefix would hand out OMN-00001 again.
		$this->postJson('/api/v1/spaces', ['name' => 'Omnetic again', 'prefix' => 'OMN'], 422);
	}

	public function test_the_last_space_cannot_be_deleted(): void
	{
		$this->loginAs($this->createUser());
		$space = $this->getJson('/api/v1/spaces')[0];

		$this->assertError($this->deleteJson('/api/v1/spaces/' . $space['id'], 422), 'business_rule');
	}

	public function test_counts_open_and_total_todos(): void
	{
		$this->loginAs($this->createUser());
		$this->postJson('/api/v1/todos', ['title' => 'One']);
		$this->postJson('/api/v1/todos', ['title' => 'Two']);
		$this->postJson('/api/v1/todos/ZEN-00001/complete', null, 200);

		$space = $this->getJson('/api/v1/spaces')[0];

		self::assertSame(2, $space['todoCount']);
		self::assertSame(1, $space['openTodoCount']);
	}
}
