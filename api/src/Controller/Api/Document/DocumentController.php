<?php

declare(strict_types=1);

namespace App\Controller\Api\Document;

use App\Controller\Api\AbstractApiController;
use App\Service\Document\DocumentService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/** Developer documentation from the repository's _documents folder (public, read-only). */
#[Route(path: '/api/v1', name: 'api_document_')]
class DocumentController extends AbstractApiController
{
	public function __construct(
		private readonly DocumentService $documentService,
	) {
	}

	#[Route(path: '/documents', name: 'list', methods: ['GET'])]
	public function listAction(): JsonResponse
	{
		return $this->ok($this->documentService->list());
	}

	#[Route(path: '/documents/{slug}', name: 'detail', requirements: ['slug' => '[A-Za-z0-9][A-Za-z0-9_-]*'], methods: ['GET'])]
	public function detailAction(string $slug): JsonResponse
	{
		return $this->ok($this->documentService->get($slug));
	}
}
