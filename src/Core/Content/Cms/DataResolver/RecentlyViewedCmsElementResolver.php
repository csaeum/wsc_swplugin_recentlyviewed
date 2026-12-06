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

namespace WSC\WSC_SWPlugin_RecentlyViewed\Core\Content\Cms\DataResolver;

use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\AbstractCmsElementResolver;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\Content\Product\ProductCollection;
use Symfony\Component\HttpFoundation\Request;
use WSC\WSC_SWPlugin_RecentlyViewed\Core\Content\Cms\DataResolver\Struct\RecentlyViewedStruct;
use WSC\WSC_SWPlugin_RecentlyViewed\Service\RecentlyViewedService;

class RecentlyViewedCmsElementResolver extends AbstractCmsElementResolver
{
    public function __construct(
        private readonly RecentlyViewedService $recentlyViewedService
    ) {
    }

    public function getType(): string
    {
        return 'wsc-recently-viewed';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        // No criteria needed as we load products in enrich method
        return null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $struct = new RecentlyViewedStruct();

        // Get configuration values
        $productLimit = $config->get('productLimit')?->getValue() ?? 8;
        $cookieEnabled = $config->get('cookieEnabled')?->getValue() ?? true;
        $cookieLifetime = $config->get('cookieLifetime')?->getValue() ?? 30;
        $displayMode = $config->get('displayMode')?->getValue() ?? 'slider';
        $fallbackBehavior = $config->get('fallbackBehavior')?->getValue() ?? 'hide';
        $fallbackMessage = $config->get('fallbackMessage')?->getValue() ?? '';
        $title = $config->get('title')?->getValue() ?? '';

        // Get current product ID to exclude it from the list
        $currentProductId = $this->getCurrentProductId($resolverContext->getRequest());
        // Get product IDs from storage
        $productIds = $this->recentlyViewedService->getProductIds((bool) $cookieEnabled);
        // Remove current product from list
        if ($currentProductId) {
            $productIds = array_filter($productIds, fn (string $id) => $id !== $currentProductId);
        }

        // Load products
        $products = new ProductCollection();
        if (!empty($productIds)) {
            $products = $this->recentlyViewedService->loadProducts(
                $productIds,
                $resolverContext->getSalesChannelContext(),
                (int) $productLimit
            );
        }
        // Set data on struct
        $struct->setProducts($products);
        $struct->setTitle(is_scalar($title) ? (string) $title : '');
        $struct->setDisplayMode(is_scalar($displayMode) ? (string) $displayMode : '');
        $struct->setFallbackBehavior(is_scalar($fallbackBehavior) ? (string) $fallbackBehavior : '');
        $struct->setFallbackMessage(is_scalar($fallbackMessage) ? (string) $fallbackMessage : '');
        $struct->setCookieEnabled((bool) $cookieEnabled);
        $struct->setCookieLifetime((int) $cookieLifetime);

        $slot->setData($struct);
    }

    /**
     * Get current product ID from request (if on product page)
     */
    private function getCurrentProductId(?Request $request): ?string
    {
        if ($request === null) {
            return null;
        }

        // Try to get product ID from route parameters
        $productId = $request->attributes->get('productId');
        if ($productId) {
            return $productId;
        }

        // Try to get from navigationId (Shopware uses this for product pages)
        $navigationId = $request->attributes->get('navigationId');
        if ($navigationId) {
            return $navigationId;
        }

        return null;
    }
}
