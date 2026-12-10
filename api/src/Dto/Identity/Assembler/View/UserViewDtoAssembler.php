<?php

declare(strict_types=1);

namespace App\Dto\Identity\Assembler\View;

use App\Dto\Identity\View\UserViewDto;
use App\Entity\Identity\User;

readonly class UserViewDtoAssembler
{
	public function assemble(User $user): UserViewDto
	{
		return new UserViewDto($user->getId(), $user->getUsername(), $user->getDateCreated());
	}
}
