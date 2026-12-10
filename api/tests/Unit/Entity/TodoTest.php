<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Identity\User;
use App\Entity\Space\Space;
use App\Entity\Todo\Todo;
use PHPUnit\Framework\TestCase;

class TodoTest extends TestCase
{
	public function test_trims_title_and_stores_blank_description_as_null(): void
	{
		$todo = $this->todo();
		$todo->setTitle('  Lunch with Eddie  ')->setDescription("  \n ");

		self::assertSame('Lunch with Eddie', $todo->getTitle());
		self::assertNull($todo->getDescription());
	}

	public function test_complete_is_idempotent_and_reopen_clears_it(): void
	{
		$todo = $this->todo();
		self::assertFalse($todo->isCompleted());

		$todo->complete();
		$completedAt = $todo->getCompletedAt();
		$todo->complete();

		self::assertTrue($todo->isCompleted());
		self::assertSame($completedAt, $todo->getCompletedAt());

		$todo->reopen();
		self::assertFalse($todo->isCompleted());
		self::assertNull($todo->getCompletedAt());
	}

	public function test_user_and_space_normalise_their_identifiers(): void
	{
		$user = new User('  Anette ', 'hash');
		$space = new Space($user, ' Omnetic ', ' omn ');

		self::assertSame('anette', $user->getUsername());
		self::assertSame('OMN', $space->getPrefix());
		self::assertSame('Omnetic', $space->getName());
		self::assertSame(0, $space->getLastTodoNumber());
	}

	private function todo(): Todo
	{
		return new Todo(new Space(new User('anette', 'hash'), 'Zentask', 'ZEN'), 1, 'ZEN-00001', 'Title');
	}
}
