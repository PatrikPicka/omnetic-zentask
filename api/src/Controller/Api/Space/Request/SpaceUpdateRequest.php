<?php

declare(strict_types=1);

namespace App\Controller\Api\Space\Request;

use App\Dto\Space\Data\SpaceDataDto;
use Symfony\Component\Validator\Constraints as Assert;

/** The prefix is not editable: keys already given out keep pointing at their todos. */
class SpaceUpdateRequest
{
	public function __construct(
		#[Assert\NotBlank(message: 'The field is mandatory.', allowNull: true, normalizer: 'trim')]
		#[Assert\Length(max: 80)]
		public ?string $name = null,
	) {
	}

	public function toDataDto(int $id): SpaceDataDto
	{
		return new SpaceDataDto($id, $this->name);
	}
}
