<?php

declare(strict_types=1);

namespace App\Business\Space;

use App\Business\Trait\DefaultEntityHandlingTrait;
use App\Dto\Space\Data\SpaceDataDto;
use App\Entity\Identity\User;
use App\Entity\Space\Space;
use App\Exception\ConflictException;
use App\Exception\EntityNotFoundException;
use App\Exception\LogicException;
use App\Repository\Space\SpaceRepository;
use App\Repository\Todo\TodoRepository;
use App\Security\CurrentUser;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;

readonly class SpaceBusiness
{
	use DefaultEntityHandlingTrait;

	public const string DEFAULT_SPACE_NAME = 'Zentask';

	public function __construct(
		private SpaceRepository $spaceRepository,
		private TodoRepository $todoRepository,
		private CurrentUser $currentUser,
		private EntityManagerInterface $em,
		private string $defaultPrefix = 'ZEN',
	) {
	}

	/** Spaces of other users are "not found" — their existence never leaks. */
	public function get(int $id): Space
	{
		/** @var Space $space */
		$space = $this->getEntity($this->spaceRepository, $id);

		if ($space->isOwnedBy($this->currentUser->get()) === false) {
			throw new EntityNotFoundException('The space was not found.');
		}

		return $space;
	}

	/**
	 * @return array<Space>
	 */
	public function listOwn(): array
	{
		return $this->spaceRepository->listByCriteria([
			'owner' => ['eq' => $this->currentUser->get()],
			'dateDeleted' => ['null' => true],
		]);
	}

	/** The space new todos go to when the client does not name one. */
	public function getFirstOwn(): Space
	{
		return $this->listOwn()[0] ?? throw new LogicException('Create a space first.');
	}

	public function isPrefixAvailable(string $prefix): bool
	{
		return $this->spaceRepository->existsPrefixForOwner($this->currentUser->get(), $prefix) === false;
	}

	public function updateOrCreateFromData(SpaceDataDto $data): Space
	{
		if ($data->id === null) {
			return $this->create($this->currentUser->get(), (string) $data->name, (string) $data->prefix);
		}

		$space = $this->get($data->id);

		if ($data->name !== null) {
			$space->setName($data->name);
		}

		/** @var Space */
		return $this->storeEntity($this->spaceRepository, $space);
	}

	/** Every new account starts with one space using the configured default prefix (TODO_KEY_DEFAULT_PREFIX). */
	public function createDefault(User $owner): Space
	{
		return $this->create($owner, self::DEFAULT_SPACE_NAME, $this->defaultPrefix);
	}

	/**
	 * Soft-deletes the space with its todos. The prefix stays reserved (see Space).
	 */
	public function delete(int $id): void
	{
		$space = $this->get($id);

		if (count($this->listOwn()) <= 1) {
			throw new LogicException('You cannot delete your only space.');
		}

		$this->em->wrapInTransaction(function () use ($space): void {
			$this->todoRepository->removeAllInSpace($space);
			$this->spaceRepository->remove($space);
		});
	}

	private function create(User $owner, string $name, string $prefix): Space
	{
		// The request validator reports a taken prefix nicely; this check and the unique index guard every other caller
		// and two concurrent requests.
		if ($this->spaceRepository->existsPrefixForOwner($owner, $prefix)) {
			throw new ConflictException(sprintf('You already have a space with the prefix %s.', Space::normalizePrefix($prefix)));
		}

		try {
			/** @var Space */
			return $this->storeEntity($this->spaceRepository, new Space($owner, $name, $prefix));
		} catch (UniqueConstraintViolationException) {
			throw new ConflictException(sprintf('You already have a space with the prefix %s.', Space::normalizePrefix($prefix)));
		}
	}
}
