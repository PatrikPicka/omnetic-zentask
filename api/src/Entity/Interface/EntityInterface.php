<?php

declare(strict_types=1);

namespace App\Entity\Interface;

use DateTime;

interface EntityInterface
{
	public function getId(): int;

	public function getDateCreated(): DateTime;

	public function getDateUpdated(): DateTime;

	public function getDateDeleted(): ?DateTime;

	public function setDateDeleted(?DateTime $dateDeleted): self;
}
