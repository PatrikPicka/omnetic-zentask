<?php

declare(strict_types=1);

namespace App\Controller\Api\Todo\Request;

use Symfony\Component\Validator\Constraints as Assert;

class TodoListRequest
{
	public function __construct(
		#[Assert\Positive]
		public ?int $spaceId = null,
		public ?bool $completed = null,
	) {
	}
}
