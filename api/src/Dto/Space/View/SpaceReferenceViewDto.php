<?php

declare(strict_types=1);

namespace App\Dto\Space\View;

use JsonSerializable;

/** The space as part of a todo. */
class SpaceReferenceViewDto implements JsonSerializable
{
	public function __construct(
		public int $id,
		public string $name,
		public string $prefix,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function jsonSerialize(): array
	{
		return ['id' => $this->id, 'name' => $this->name, 'prefix' => $this->prefix];
	}
}
