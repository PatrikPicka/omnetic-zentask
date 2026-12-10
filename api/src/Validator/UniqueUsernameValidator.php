<?php

declare(strict_types=1);

namespace App\Validator;

use App\Repository\Identity\UserRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class UniqueUsernameValidator extends ConstraintValidator
{
	public function __construct(
		private readonly UserRepository $userRepository,
	) {
	}

	public function validate(mixed $value, Constraint $constraint): void
	{
		if ($constraint instanceof UniqueUsername === false) {
			throw new UnexpectedTypeException($constraint, UniqueUsername::class);
		}

		if (is_string($value) === false || trim($value) === '') {
			return;
		}

		if ($this->userRepository->existsUsername($value)) {
			$this->context->buildViolation($constraint->message)->addViolation();
		}
	}
}
