<?php

declare(strict_types=1);

namespace App\Dto\Todo\Assembler\View;

use App\Dto\Space\Assembler\View\SpaceViewDtoAssembler;
use App\Dto\Todo\View\TodoViewDto;
use App\Entity\Todo\Todo;

readonly class TodoViewDtoAssembler
{
	public function __construct(
		private SpaceViewDtoAssembler $spaceViewDtoAssembler,
	) {
	}

	public function assemble(Todo $todo): TodoViewDto
	{
		return new TodoViewDto(
			$todo->getId(),
			$todo->getKey(),
			$todo->getNumber(),
			$todo->getTitle(),
			$todo->getDescription(),
			$todo->isCompleted(),
			$todo->getCompletedAt(),
			$this->spaceViewDtoAssembler->assembleReference($todo->getSpace()),
			$todo->getDateCreated(),
			$todo->getDateUpdated(),
		);
	}
}
