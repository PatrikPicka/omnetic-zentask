<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Event\LogoutEvent;

/** API logout answers 204 instead of the default redirect; the firewall has already invalidated the session. */
class LogoutSubscriber implements EventSubscriberInterface
{
	public static function getSubscribedEvents(): array
	{
		return [LogoutEvent::class => ['onLogout', -64]];
	}

	public function onLogout(LogoutEvent $event): void
	{
		$event->setResponse(new JsonResponse(null, JsonResponse::HTTP_NO_CONTENT));
	}
}
