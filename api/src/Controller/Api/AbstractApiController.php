<?php

declare(strict_types=1);

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

abstract class AbstractApiController extends AbstractController
{
	protected function ok(mixed $data): JsonResponse
	{
		return new JsonResponse($data, Response::HTTP_OK);
	}

	protected function created(mixed $data): JsonResponse
	{
		return new JsonResponse($data, Response::HTTP_CREATED);
	}

	protected function noContent(): JsonResponse
	{
		return new JsonResponse(null, Response::HTTP_NO_CONTENT);
	}
}
