<?php

declare(strict_types=1);

namespace App\Dto\Identity\View;

use DateTime;
use JsonSerializable;

class UserViewDto implements JsonSerializable
{
	public function __construct(
		public int $id,
		public string $username,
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
			'username' => $this->username,
			'createdAt' => $this->createdAt->format(DATE_ATOM),
		];
	}
}
