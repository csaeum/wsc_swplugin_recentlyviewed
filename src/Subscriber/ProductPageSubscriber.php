<?php declare(strict_types=1);

namespace WSC\WSC_SWPlugin_RecentlyViewed\Subscriber;

use Shopware\Storefront\Page\Product\ProductPageLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use WSC\WSC_SWPlugin_RecentlyViewed\Service\RecentlyViewedService;

class ProductPageSubscriber implements EventSubscriberInterface
{
    // Default values - can be overridden by CMS element config
    private const DEFAULT_USE_COOKIE = true;
    private const DEFAULT_COOKIE_LIFETIME = 30;

    public function __construct(
        private readonly RecentlyViewedService $recentlyViewedService
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ProductPageLoadedEvent::class => 'onProductPageLoaded',
        ];
    }

    public function onProductPageLoaded(ProductPageLoadedEvent $event): void
    {
        $product = $event->getPage()->getProduct();

        // Add current product to recently viewed list
        // Using default settings - individual CMS elements might have different settings
        $this->recentlyViewedService->addProductId(
            $product->getId(),
            self::DEFAULT_USE_COOKIE,
            self::DEFAULT_COOKIE_LIFETIME
        );
    }
}
