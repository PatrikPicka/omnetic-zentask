<?php

declare(strict_types=1);

namespace App\Controller\Api\System;

use App\Controller\Api\AbstractApiController;
use Doctrine\DBAL\Connection;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route(path: '/api/v1', name: 'api_system_')]
class HealthController extends AbstractApiController
{
	/** For load balancers and the deploy smoke test: the API answers and reaches the database. */
	#[Route(path: '/health', name: 'health', methods: ['GET'])]
	public function healthAction(Connection $connection): JsonResponse
	{
		try {
			$connection->executeQuery('SELECT 1');
		} catch (Throwable) {
			return new JsonResponse(['status' => 'error', 'database' => false], Response::HTTP_SERVICE_UNAVAILABLE);
		}

		return $this->ok(['status' => 'ok', 'database' => true]);
	}
}
