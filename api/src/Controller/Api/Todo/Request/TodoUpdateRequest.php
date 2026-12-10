<?php

declare(strict_types=1);

namespace App\Controller\Api\Todo\Request;

use App\Dto\Todo\Data\TodoDataDto;
use Symfony\Component\Validator\Constraints as Assert;

/** PATCH: only the fields sent change. "description": null (or "") removes the description. */
class TodoUpdateRequest
{
	public function __construct(
		#[Assert\NotBlank(message: 'The field is mandatory.', allowNull: true, normalizer: 'trim')]
		#[Assert\Length(max: 255)]
		public ?string $title = null,
		#[Assert\Length(max: 10000)]
		public ?string $description = null,
		public ?bool $completed = null,
	) {
	}

	/**
	 * @param array<string, mixed> $payload the raw body — tells "description": null apart from no description at all
	 */
	public function toDataDto(string $key, array $payload): TodoDataDto
	{
		return new TodoDataDto(
			key: $key,
			title: $this->title,
			description: $this->description,
			descriptionSent: array_key_exists('description', $payload),
			completed: $this->completed,
		);
	}
}
