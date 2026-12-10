<?php

declare(strict_types=1);

namespace App\Dto\Space\Data;

class SpaceDataDto
{
	public function __construct(
		public ?int $id = null,
		public ?string $name = null,
		/** Only when creating — the prefix of a space never changes. */
		public ?string $prefix = null,
	) {
	}
}
