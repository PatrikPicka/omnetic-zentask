<?php

declare(strict_types=1);

namespace App\Dto\Space\Assembler\View;

use App\Dto\Space\View\SpaceReferenceViewDto;
use App\Dto\Space\View\SpaceViewDto;
use App\Entity\Space\Space;
use App\Repository\Space\SpaceRepository;

readonly class SpaceViewDtoAssembler
{
	public function __construct(
		private SpaceRepository $spaceRepository,
	) {
	}

	public function assemble(Space $space): SpaceViewDto
	{
		return $this->assembleList([$space])[0];
	}

	/**
	 * @param array<Space> $spaces
	 *
	 * @return array<SpaceViewDto>
	 */
	public function assembleList(array $spaces): array
	{
		$counts = $this->spaceRepository->getTodoCounts($spaces);

		return array_map(
			static fn (Space $space): SpaceViewDto => new SpaceViewDto(
				$space->getId(),
				$space->getName(),
				$space->getPrefix(),
				$counts[$space->getId()]['total'] ?? 0,
				$counts[$space->getId()]['open'] ?? 0,
				$space->getDateCreated(),
			),
			array_values($spaces),
		);
	}

	public function assembleReference(Space $space): SpaceReferenceViewDto
	{
		return new SpaceReferenceViewDto($space->getId(), $space->getName(), $space->getPrefix());
	}
}
