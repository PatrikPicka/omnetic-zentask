<?php

declare(strict_types=1);

namespace App\Entity\Trait;

use App\Entity\Trait\DateTrait\DateCreatedTrait;
use App\Entity\Trait\DateTrait\DateDeletedTrait;
use App\Entity\Trait\DateTrait\DateUpdatedTrait;

trait CUDTrait
{
	use DateCreatedTrait;
	use DateUpdatedTrait;
	use DateDeletedTrait;
}
