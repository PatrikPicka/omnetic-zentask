<?php

declare(strict_types=1);

namespace App\Controller\Api\Space;

use App\Controller\Api\AbstractApiController;
use App\Controller\Api\Space\Request\SpaceCreateRequest;
use App\Controller\Api\Space\Request\SpaceUpdateRequest;
use App\Service\Space\SpaceService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/api/v1', name: 'api_space_')]
class SpaceController extends AbstractApiController
{
	public function __construct(
		private readonly SpaceService $spaceService,
	) {
	}

	#[Route(path: '/spaces', name: 'list', methods: ['GET'])]
	public function listAction(): JsonResponse
	{
		return $this->ok($this->spaceService->list());
	}

	/** Live check for the "new space" form; the create endpoint validates the same rule. */
	#[Route(path: '/spaces/prefix-availability', name: 'prefix_availability', methods: ['GET'])]
	public function prefixAvailabilityAction(Request $request): JsonResponse
	{
		return $this->ok($this->spaceService->prefixAvailability($request->query->getString('prefix')));
	}

	#[Route(path: '/spaces', name: 'create', methods: ['POST'])]
	public function createAction(#[MapRequestPayload] SpaceCreateRequest $request): JsonResponse
	{
		return $this->created($this->spaceService->updateOrCreateFromData($request->toDataDto()));
	}

	#[Route(path: '/spaces/{id}', name: 'detail', requirements: ['id' => '\d+'], methods: ['GET'])]
	public function detailAction(int $id): JsonResponse
	{
		return $this->ok($this->spaceService->get($id));
	}

	#[Route(path: '/spaces/{id}', name: 'update', requirements: ['id' => '\d+'], methods: ['PATCH'])]
	public function updateAction(int $id, #[MapRequestPayload] SpaceUpdateRequest $request): JsonResponse
	{
		return $this->ok($this->spaceService->updateOrCreateFromData($request->toDataDto($id)));
	}

	#[Route(path: '/spaces/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
	public function deleteAction(int $id): JsonResponse
	{
		$this->spaceService->delete($id);

		return $this->noContent();
	}
}
