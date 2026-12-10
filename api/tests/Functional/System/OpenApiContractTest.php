<?php

declare(strict_types=1);

namespace App\Tests\Functional\System;

use App\Tests\Support\ApiTestCase;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Yaml\Yaml;

/**
 * Keeps api/openapi/openapi.yaml honest: every /api/v1 route is documented and every documented operation exists.
 */
class OpenApiContractTest extends ApiTestCase
{
	public function test_every_route_is_documented_and_vice_versa(): void
	{
		$schema = Yaml::parseFile(static::getContainer()->getParameter('kernel.project_dir') . '/openapi/openapi.yaml');

		$documented = [];
		foreach ($schema['paths'] as $path => $item) {
			foreach (array_keys($item) as $method) {
				if (in_array($method, ['get', 'post', 'patch', 'put', 'delete'], true)) {
					$documented[] = strtoupper($method) . ' ' . $path;
				}
			}
		}

		$routed = [];
		foreach (static::getContainer()->get(RouterInterface::class)->getRouteCollection() as $route) {
			if (str_starts_with($route->getPath(), '/api/v1') === false) {
				continue;
			}
			foreach ($route->getMethods() as $method) {
				$routed[] = $method . ' ' . $route->getPath();
			}
		}

		sort($documented);
		sort($routed);
		self::assertSame($routed, $documented);
	}

	public function test_schema_and_swagger_ui_are_served(): void
	{
		$this->client->request('GET', '/api/openapi.yaml');
		self::assertResponseIsSuccessful();
		$response = $this->client->getResponse();
		self::assertInstanceOf(BinaryFileResponse::class, $response);
		self::assertStringStartsWith('openapi: 3.1.0', (string) file_get_contents($response->getFile()->getPathname()));

		$this->client->request('GET', '/api/docs');
		self::assertResponseIsSuccessful();
		self::assertSelectorExists('#swagger-ui');
	}

	public function test_health(): void
	{
		self::assertSame(['status' => 'ok', 'database' => true], $this->getJson('/api/v1/health'));
	}
}
