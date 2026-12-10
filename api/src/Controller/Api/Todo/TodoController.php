<?php

declare(strict_types=1);

namespace App\Controller\Api\Todo;

use App\Controller\Api\AbstractApiController;
use App\Controller\Api\Todo\Request\TodoCreateRequest;
use App\Controller\Api\Todo\Request\TodoListRequest;
use App\Controller\Api\Todo\Request\TodoUpdateRequest;
use App\Service\Todo\TodoService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Todos are addressed by their key (OMN-00001), unique per user.
 */
#[Route(path: '/api/v1', name: 'api_todo_')]
class TodoController extends AbstractApiController
{
	private const string KEY = '[A-Za-z][A-Za-z0-9]{1,9}-\d+';

	public function __construct(
		private readonly TodoService $todoService,
	) {
	}

	#[Route(path: '/todos', name: 'list', methods: ['GET'])]
	public function listAction(#[MapQueryString] ?TodoListRequest $request = null): JsonResponse
	{
		return $this->ok($this->todoService->list($request?->spaceId, $request?->completed));
	}

	#[Route(path: '/todos', name: 'create', methods: ['POST'])]
	public function createAction(#[MapRequestPayload] TodoCreateRequest $request): JsonResponse
	{
		return $this->created($this->todoService->updateOrCreateFromData($request->toDataDto()));
	}

	#[Route(path: '/todos/{key}', name: 'detail', requirements: ['key' => self::KEY], methods: ['GET'])]
	public function detailAction(string $key): JsonResponse
	{
		return $this->ok($this->todoService->get($key));
	}

	#[Route(path: '/todos/{key}', name: 'update', requirements: ['key' => self::KEY], methods: ['PATCH'])]
	public function updateAction(Request $httpRequest, string $key, #[MapRequestPayload] TodoUpdateRequest $request): JsonResponse
	{
		return $this->ok($this->todoService->updateOrCreateFromData($request->toDataDto($key, $httpRequest->toArray())));
	}

	#[Route(path: '/todos/{key}', name: 'delete', requirements: ['key' => self::KEY], methods: ['DELETE'])]
	public function deleteAction(string $key): JsonResponse
	{
		$this->todoService->delete($key);

		return $this->noContent();
	}

	#[Route(path: '/todos/{key}/complete', name: 'complete', requirements: ['key' => self::KEY], methods: ['POST'])]
	public function completeAction(string $key): JsonResponse
	{
		return $this->ok($this->todoService->setCompleted($key, true));
	}

	#[Route(path: '/todos/{key}/incomplete', name: 'incomplete', requirements: ['key' => self::KEY], methods: ['POST'])]
	public function incompleteAction(string $key): JsonResponse
	{
		return $this->ok($this->todoService->setCompleted($key, false));
	}
}
