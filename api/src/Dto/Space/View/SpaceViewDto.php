<?php

declare(strict_types=1);

namespace App\Dto\Space\View;

use DateTime;
use JsonSerializable;

class SpaceViewDto implements JsonSerializable
{
	public function __construct(
		public int $id,
		public string $name,
		public string $prefix,
		public int $todoCount,
		public int $openTodoCount,
		public DateTime $createdAt,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function jsonSerialize(): array
	{
		return [
			'id' => $this->id,
			'name' => $this->name,
			'prefix' => $this->prefix,
			'todoCount' => $this->todoCount,
			'openTodoCount' => $this->openTodoCount,
			'createdAt' => $this->createdAt->format(DATE_ATOM),
		];
	}
}
