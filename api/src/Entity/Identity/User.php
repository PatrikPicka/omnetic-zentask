<?php

declare(strict_types=1);

namespace App\Entity\Identity;

use App\Entity\Interface\EntityInterface;
use App\Entity\Trait\CUDTrait;
use App\Entity\Trait\IdTrait;
use App\Repository\Identity\UserRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'user_username_unique', columns: ['username'])]
#[ORM\HasLifecycleCallbacks]
class User implements EntityInterface
{
	use IdTrait;
	use CUDTrait;

	/** Always lower case (see User::normalizeUsername), so "Anette" and "anette" are one account. */
	#[ORM\Column(type: 'string', length: 32)]
	protected string $username;

	#[ORM\Column(type: 'string', length: 255)]
	protected string $password;

	public function __construct(string $username, string $password)
	{
		$this
			->setUsername($username)
			->setPassword($password);
	}

	public static function normalizeUsername(string $username): string
	{
		return mb_strtolower(trim($username));
	}

	public function getUsername(): string
	{
		return $this->username;
	}

	public function setUsername(string $username): self
	{
		$this->username = self::normalizeUsername($username);

		return $this;
	}

	public function getPassword(): string
	{
		return $this->password;
	}

	public function setPassword(string $password): self
	{
		$this->password = $password;

		return $this;
	}
}
