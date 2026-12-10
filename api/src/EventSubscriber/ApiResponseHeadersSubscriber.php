<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Security headers on every API response: private data is never cached, responses are never sniffed or framed.
 */
class ApiResponseHeadersSubscriber implements EventSubscriberInterface
{
	/** Swagger UI (OpenApiController) loads its script and styles from jsDelivr. */
	private const string DOCS_CSP = "default-src 'none'; script-src 'self' https://cdn.jsdelivr.net; style-src https://cdn.jsdelivr.net; img-src 'self' data: https://cdn.jsdelivr.net; connect-src 'self'; frame-ancestors 'none'";

	public static function getSubscribedEvents(): array
	{
		// After the session listener (-1000), which would otherwise rewrite Cache-Control to "private, must-revalidate".
		return [KernelEvents::RESPONSE => ['onResponse', -1100]];
	}

	public function onResponse(ResponseEvent $event): void
	{
		$path = $event->getRequest()->getPathInfo();

		if (str_starts_with($path, '/api') === false) {
			return;
		}

		$headers = $event->getResponse()->headers;
		$headers->set('Cache-Control', 'no-store, private');
		$headers->set('X-Content-Type-Options', 'nosniff');
		$headers->set('X-Frame-Options', 'DENY');
		$headers->set('Referrer-Policy', 'no-referrer');
		$headers->set('Content-Security-Policy', $path === '/api/docs' ? self::DOCS_CSP : "default-src 'none'; frame-ancestors 'none'");
	}
}
