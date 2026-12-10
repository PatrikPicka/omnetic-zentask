<?php

declare(strict_types=1);

namespace App\Business\Todo;

use App\Business\Space\SpaceBusiness;
use App\Business\Trait\DefaultEntityHandlingTrait;
use App\Dto\Todo\Data\TodoDataDto;
use App\Entity\Todo\Todo;
use App\Exception\EntityNotFoundException;
use App\Repository\Space\SpaceRepository;
use App\Repository\Todo\TodoRepository;
use App\Security\CurrentUser;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Todos are reachable only through their owner's spaces: every read goes through `owner` criteria, so a todo of
 * another user is simply not found (404), never forbidden (403).
 */
readonly class TodoBusiness
{
	use DefaultEntityHandlingTrait;

	public function __construct(
		private TodoRepository $todoRepository,
		private SpaceRepository $spaceRepository,
		private SpaceBusiness $spaceBusiness,
		private TodoKeyFormatter $keyFormatter,
		private CurrentUser $currentUser,
		private EntityManagerInterface $em,
	) {
	}

	public function get(string $key): Todo
	{
		return $this->todoRepository->findOneByOwnerAndKey($this->currentUser->get(), $key)
			?? throw new EntityNotFoundException(sprintf('Todo %s was not found.', strtoupper($key)));
	}

	/**
	 * @return array<Todo>
	 */
	public function list(?int $spaceId = null, ?bool $completed = null): array
	{
		$criteria = [
			'owner' => $this->currentUser->get(),
			'dateDeleted' => ['null' => true],
		];

		if ($spaceId !== null) {
			$criteria['space'] = ['eq' => $this->spaceBusiness->get($spaceId)];
		}

		if ($completed !== null) {
			$criteria['completedAt'] = ['null' => $completed === false];
		}

		return $this->todoRepository->listByCriteria($criteria);
	}

	public function updateOrCreateFromData(TodoDataDto $data): Todo
	{
		if ($data->key === null) {
			return $this->create($data);
		}

		$todo = $this->get($data->key);

		if ($data->title !== null) {
			$todo->setTitle($data->title);
		}

		if ($data->descriptionSent) {
			$todo->setDescription($data->description);
		}

		if ($data->completed !== null) {
			$data->completed ? $todo->complete() : $todo->reopen();
		}

		/** @var Todo */
		return $this->storeEntity($this->todoRepository, $todo);
	}

	public function setCompleted(string $key, bool $completed): Todo
	{
		return $this->updateOrCreateFromData(new TodoDataDto(key: $key, completed: $completed));
	}

	public function delete(string $key): void
	{
		$this->todoRepository->remove($this->get($key));
	}

	/**
	 * The number is reserved and the todo inserted in one transaction (see SpaceRepository::allocateTodoNumber):
	 * keys are sequential per space, unique, and — because deleting only marks the todo deleted and the counter
	 * never goes back — never reused.
	 */
	private function create(TodoDataDto $data): Todo
	{
		$space = $data->spaceId !== null ? $this->spaceBusiness->get($data->spaceId) : $this->spaceBusiness->getFirstOwn();

		return $this->em->wrapInTransaction(function () use ($space, $data): Todo {
			$number = $this->spaceRepository->allocateTodoNumber($space);

			$todo = new Todo($space, $number, $this->keyFormatter->format($space->getPrefix(), $number), (string) $data->title);
			$todo->setDescription($data->description);

			if ($data->completed === true) {
				$todo->complete();
			}

			$this->todoRepository->persist($todo);
			$this->todoRepository->flush();

			return $todo;
		});
	}
}
