<?php

declare(strict_types=1);

namespace App\Controller\Api\Todo\Request;

use App\Dto\Todo\Data\TodoDataDto;
use Symfony\Component\Validator\Constraints as Assert;

class TodoCreateRequest
{
	public function __construct(
		#[Assert\NotBlank(message: 'The field is mandatory.', normalizer: 'trim')]
		#[Assert\Length(max: 255)]
		public string $title = '',
		#[Assert\Length(max: 10000)]
		public ?string $description = null,
		/** null = the first space of the user. */
		#[Assert\Positive]
		public ?int $spaceId = null,
	) {
	}

	public function toDataDto(): TodoDataDto
	{
		return new TodoDataDto(spaceId: $this->spaceId, title: $this->title, description: $this->description, descriptionSent: true);
	}
}
