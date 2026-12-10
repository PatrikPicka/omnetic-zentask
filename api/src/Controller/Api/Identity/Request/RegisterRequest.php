<?php

declare(strict_types=1);

namespace App\Controller\Api\Identity\Request;

use App\Dto\Identity\Data\RegistrationDataDto;
use App\Validator\UniqueUsername;
use Symfony\Component\Validator\Constraints as Assert;

class RegisterRequest
{
	public function __construct(
		#[Assert\NotBlank(message: 'The field is mandatory.', normalizer: 'trim')]
		#[Assert\Length(min: 3, max: 32, minMessage: 'Use at least {{ limit }} characters.', maxMessage: 'Use at most {{ limit }} characters.')]
		#[Assert\Regex(pattern: '/^[A-Za-z0-9._-]+$/', message: 'Use only letters, digits, dots, dashes and underscores.')]
		#[UniqueUsername]
		public string $username = '',
		#[Assert\NotBlank(message: 'The field is mandatory.')]
		#[Assert\Length(min: 8, max: 4096, minMessage: 'Use at least {{ limit }} characters.')]
		public string $password = '',
	) {
	}

	public function toDataDto(): RegistrationDataDto
	{
		return new RegistrationDataDto(trim($this->username), $this->password);
	}
}
