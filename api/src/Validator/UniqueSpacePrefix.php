<?php

declare(strict_types=1);

namespace App\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

/** The signed-in user has no space (deleted ones included) with this prefix yet. */
#[Attribute(Attribute::TARGET_PROPERTY)]
class UniqueSpacePrefix extends Constraint
{
	public string $message = 'You already have a space with the prefix {{ prefix }}. Keys are never reused, so pick another one.';
}
