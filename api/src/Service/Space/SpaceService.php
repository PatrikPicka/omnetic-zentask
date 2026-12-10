<?php

declare(strict_types=1);

namespace App\Service\Space;

use App\Business\Space\SpaceBusiness;
use App\Dto\Space\Assembler\View\SpaceViewDtoAssembler;
use App\Dto\Space\Data\SpaceDataDto;
use App\Dto\Space\View\PrefixAvailabilityViewDto;
use App\Dto\Space\View\SpaceViewDto;
use App\Entity\Space\Space;

readonly class SpaceService
{
	public function __construct(
		private SpaceBusiness $spaceBusiness,
		private SpaceViewDtoAssembler $viewDtoAssembler,
	) {
	}

	/**
	 * @return array<SpaceViewDto>
	 */
	public function list(): array
	{
		return $this->viewDtoAssembler->assembleList($this->spaceBusiness->listOwn());
	}

	public function get(int $id): SpaceViewDto
	{
		return $this->viewDtoAssembler->assemble($this->spaceBusiness->get($id));
	}

	public function updateOrCreateFromData(SpaceDataDto $data): SpaceViewDto
	{
		return $this->viewDtoAssembler->assemble($this->spaceBusiness->updateOrCreateFromData($data));
	}

	public function delete(int $id): void
	{
		$this->spaceBusiness->delete($id);
	}

	public function prefixAvailability(string $prefix): PrefixAvailabilityViewDto
	{
		$prefix = Space::normalizePrefix($prefix);
		$valid = preg_match(Space::PREFIX_PATTERN, $prefix) === 1;

		return new PrefixAvailabilityViewDto($prefix, $valid, $valid && $this->spaceBusiness->isPrefixAvailable($prefix));
	}
}
