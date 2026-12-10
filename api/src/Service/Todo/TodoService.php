<?php

declare(strict_types=1);

namespace App\Service\Todo;

use App\Business\Todo\TodoBusiness;
use App\Dto\Todo\Assembler\View\TodoViewDtoAssembler;
use App\Dto\Todo\Data\TodoDataDto;
use App\Dto\Todo\View\TodoViewDto;
use App\Entity\Todo\Todo;

readonly class TodoService
{
	public function __construct(
		private TodoBusiness $todoBusiness,
		private TodoViewDtoAssembler $viewDtoAssembler,
	) {
	}

	/**
	 * @return array<TodoViewDto>
	 */
	public function list(?int $spaceId, ?bool $completed): array
	{
		return array_map(
			fn (Todo $todo): TodoViewDto => $this->viewDtoAssembler->assemble($todo),
			$this->todoBusiness->list($spaceId, $completed),
		);
	}

	public function get(string $key): TodoViewDto
	{
		return $this->viewDtoAssembler->assemble($this->todoBusiness->get($key));
	}

	public function updateOrCreateFromData(TodoDataDto $data): TodoViewDto
	{
		return $this->viewDtoAssembler->assemble($this->todoBusiness->updateOrCreateFromData($data));
	}

	public function setCompleted(string $key, bool $completed): TodoViewDto
	{
		return $this->viewDtoAssembler->assemble($this->todoBusiness->setCompleted($key, $completed));
	}

	public function delete(string $key): void
	{
		$this->todoBusiness->delete($key);
	}
}
