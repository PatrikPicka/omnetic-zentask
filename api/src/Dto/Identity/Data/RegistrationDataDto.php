<?php

declare(strict_types=1);

namespace App\Dto\Identity\Data;

class RegistrationDataDto
{
	public function __construct(
		public string $username,
		#[\SensitiveParameter]
		public string $plainPassword,
	) {
	}
}
