<?php

declare(strict_types=1);

namespace App\Dto\Todo\View;

use App\Dto\Space\View\SpaceReferenceViewDto;
use DateTime;
use JsonSerializable;

class TodoViewDto implements JsonSerializable
{
	public function __construct(
		public int $id,
		public string $key,
		public int $number,
		public string $title,
		public ?string $description,
		public bool $completed,
		public ?DateTime $completedAt,
		public SpaceReferenceViewDto $space,
		public DateTime $createdAt,
		public DateTime $updatedAt,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function jsonSerialize(): array
	{
		return [
			'id' => $this->id,
			'key' => $this->key,
			'number' => $this->number,
			'title' => $this->title,
			'description' => $this->description,
			'completed' => $this->completed,
			'completedAt' => $this->completedAt?->format(DATE_ATOM),
			'space' => $this->space,
			'createdAt' => $this->createdAt->format(DATE_ATOM),
			'updatedAt' => $this->updatedAt->format(DATE_ATOM),
		];
	}
}
