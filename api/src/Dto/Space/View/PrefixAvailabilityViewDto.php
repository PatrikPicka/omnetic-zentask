<?php

declare(strict_types=1);

namespace App\Dto\Space\View;

use JsonSerializable;

class PrefixAvailabilityViewDto implements JsonSerializable
{
	public function __construct(
		public string $prefix,
		public bool $valid,
		public bool $available,
	) {
	}

	/**
	 * @return array<string, mixed>
	 */
	public function jsonSerialize(): array
	{
		return ['prefix' => $this->prefix, 'valid' => $this->valid, 'available' => $this->available];
	}
}
