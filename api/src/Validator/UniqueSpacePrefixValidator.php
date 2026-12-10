<?php

declare(strict_types=1);

namespace App\Validator;

use App\Business\Space\SpaceBusiness;
use App\Entity\Space\Space;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class UniqueSpacePrefixValidator extends ConstraintValidator
{
	public function __construct(
		private readonly SpaceBusiness $spaceBusiness,
	) {
	}

	public function validate(mixed $value, Constraint $constraint): void
	{
		if ($constraint instanceof UniqueSpacePrefix === false) {
			throw new UnexpectedTypeException($constraint, UniqueSpacePrefix::class);
		}

		if (is_string($value) === false || $value === '') {
			return;
		}

		if ($this->spaceBusiness->isPrefixAvailable($value) === false) {
			$this->context->buildViolation($constraint->message)
				->setParameter('{{ prefix }}', Space::normalizePrefix($value))
				->addViolation();
		}
	}
}
