<?php

declare(strict_types=1);

/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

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
