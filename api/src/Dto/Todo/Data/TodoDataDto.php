<?php

declare(strict_types=1);

namespace App\Dto\Todo\Data;

class TodoDataDto
{
	public function __construct(
		public ?string $key = null,
		/** Only when creating; null = the user's first space. */
		public ?int $spaceId = null,
		public ?string $title = null,
		public ?string $description = null,
		/** PATCH: true when the request sent "description" (null or "" then removes it). */
		public bool $descriptionSent = false,
		public ?bool $completed = null,
	) {
	}
}
