<?php

declare(strict_types=1);

namespace App\Controller\Api\System;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The OpenAPI schema (api/openapi/openapi.yaml, the single source of truth, kept in sync by OpenApiContractTest)
 * and a Swagger UI page to try it out.
 */
#[Route(path: '/api', name: 'api_openapi_')]
class OpenApiController extends AbstractController
{
	public const string SWAGGER_UI_VERSION = '5';

	public function __construct(
		private readonly string $projectDir,
	) {
	}

	#[Route(path: '/openapi.yaml', name: 'schema', methods: ['GET'])]
	public function schemaAction(): Response
	{
		$response = new BinaryFileResponse($this->projectDir . '/openapi/openapi.yaml');
		$response->headers->set('Content-Type', 'application/yaml; charset=utf-8');

		return $response;
	}

	#[Route(path: '/docs', name: 'ui', methods: ['GET'])]
	public function uiAction(): Response
	{
		$version = self::SWAGGER_UI_VERSION;
		$html = <<<HTML
			<!doctype html>
			<html lang="en">
			<head>
			  <meta charset="utf-8">
			  <meta name="viewport" content="width=device-width, initial-scale=1">
			  <title>Zentask API reference</title>
			  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@{$version}/swagger-ui.css">
			</head>
			<body>
			  <div id="swagger-ui"></div>
			  <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@{$version}/swagger-ui-bundle.js" crossorigin></script>
			  <script src="/api/docs.js"></script>
			</body>
			</html>
			HTML;

		return new Response($html, Response::HTTP_OK, ['Content-Type' => 'text/html; charset=utf-8']);
	}

	/**
	 * Swagger UI setup, served separately so the page needs no inline script (strict Content-Security-Policy).
	 * "Try it out" sends the CSRF header and the session cookie like the web app.
	 */
	#[Route(path: '/docs.js', name: 'ui_script', methods: ['GET'])]
	public function uiScriptAction(): Response
	{
		$script = <<<'JS'
			window.ui = SwaggerUIBundle({
			  url: '/api/openapi.yaml',
			  dom_id: '#swagger-ui',
			  withCredentials: true,
			  requestInterceptor: (request) => {
			    request.headers['X-Requested-With'] = 'zentask';
			    return request;
			  },
			});
			JS;

		return new Response($script, Response::HTTP_OK, ['Content-Type' => 'text/javascript; charset=utf-8']);
	}
}
