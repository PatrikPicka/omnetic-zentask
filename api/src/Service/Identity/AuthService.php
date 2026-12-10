<?php

declare(strict_types=1);

namespace App\Service\Identity;

use App\Business\Identity\UserBusiness;
use App\Dto\Identity\Assembler\View\UserViewDtoAssembler;
use App\Dto\Identity\Data\RegistrationDataDto;
use App\Dto\Identity\View\UserViewDto;
use App\Security\Authenticator\ApiLoginAuthenticator;
use App\Security\CurrentUser;
use App\Security\Provider\UserProvider;
use Symfony\Bundle\SecurityBundle\Security;

readonly class AuthService
{
	public function __construct(
		private UserBusiness $userBusiness,
		private UserViewDtoAssembler $userViewDtoAssembler,
		private CurrentUser $currentUser,
		private Security $security,
	) {
	}

	/** Registers the account and signs it in right away (the session cookie comes with the 201 response). */
	public function register(RegistrationDataDto $data): UserViewDto
	{
		$user = $this->userBusiness->register($data);
		$this->security->login(UserProvider::createSecurityUser($user), ApiLoginAuthenticator::class, 'api');

		return $this->userViewDtoAssembler->assemble($user);
	}

	public function me(): ?UserViewDto
	{
		if ($this->currentUser->isAuthenticated() === false) {
			return null;
		}

		return $this->userViewDtoAssembler->assemble($this->currentUser->get());
	}
}
