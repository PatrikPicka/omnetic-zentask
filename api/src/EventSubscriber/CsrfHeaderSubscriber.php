<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * CSRF protection for the cookie session: every state-changing API request must carry the custom header
 * "X-Requested-With: zentask". A browser cannot send a custom header cross-origin without a CORS preflight, which
 * this API never allows — so a forged form post or fetch from another site never gets through. Together with the
 * SameSite=Lax session cookie this is the defence in depth recommended by OWASP for JSON APIs.
 */
class CsrfHeaderSubscriber implements EventSubscriberInterface
{
	public const string HEADER = 'X-Requested-With';
	public const string VALUE = 'zentask';

	public static function getSubscribedEvents(): array
	{
		// Before routing (32) and the security firewall (8), so even the login endpoint is protected.
		return [KernelEvents::REQUEST => ['onRequest', 64]];
	}

	public function onRequest(RequestEvent $event): void
	{
		$request = $event->getRequest();

		if ($event->isMainRequest() === false
			|| str_starts_with($request->getPathInfo(), '/api') === false
			|| in_array($request->getMethod(), ['GET', 'HEAD', 'OPTIONS'], true)
		) {
			return;
		}

		if ($request->headers->get(self::HEADER) !== self::VALUE) {
			$event->setResponse(new JsonResponse([
				'error' => ['code' => 'csrf', 'message' => 'The request was rejected for security reasons. Please reload the page.'],
			], Response::HTTP_FORBIDDEN));
		}
	}
}
