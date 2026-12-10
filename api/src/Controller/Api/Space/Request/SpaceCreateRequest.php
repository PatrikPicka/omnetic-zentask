<?php

declare(strict_types=1);

namespace App\Controller\Api\Space\Request;

use App\Dto\Space\Data\SpaceDataDto;
use App\Validator\UniqueSpacePrefix;
use Symfony\Component\Validator\Constraints as Assert;

class SpaceCreateRequest
{
	public function __construct(
		#[Assert\NotBlank(message: 'The field is mandatory.', normalizer: 'trim')]
		#[Assert\Length(max: 80)]
		public string $name = '',
		#[Assert\NotBlank(message: 'The field is mandatory.', normalizer: 'trim')]
		#[Assert\Regex(pattern: '/^\s*[A-Za-z][A-Za-z0-9]{1,9}\s*$/', message: 'Use 2–10 letters or digits, starting with a letter (e.g. OMN).')]
		#[UniqueSpacePrefix]
		public string $prefix = '',
	) {
	}

	public function toDataDto(): SpaceDataDto
	{
		return new SpaceDataDto(null, $this->name, $this->prefix);
	}
}
