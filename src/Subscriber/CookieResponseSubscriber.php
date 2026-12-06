<?php declare(strict_types=1);

namespace WSC\WSC_SWPlugin_RecentlyViewed\Subscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

class CookieResponseSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::RESPONSE => 'onKernelResponse',
        ];
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $cookie = $request->attributes->get('wsc_recently_viewed_cookie');

        if (!$cookie instanceof Cookie) {
            return;
        }

        $response = $event->getResponse();
        $response->headers->setCookie($cookie);
    }
}
