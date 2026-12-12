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
use Symfony\Component\HttpFoundation\Request;
use WSC\WSC_SWPlugin_RecentlyViewed\Core\Content\Cms\DataResolver\Struct\RecentlyViewedStruct;

class RecentlyViewedCmsElementResolver extends AbstractCmsElementResolver
{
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

        // Only the element settings are read here. The visitor's list is loaded in the browser,
        // so this cached page stays identical for every visitor.
        $productLimit = $config->get('productLimit')?->getValue() ?? 8;
        $displayMode = $config->get('displayMode')?->getValue() ?? 'slider';
        $fallbackBehavior = $config->get('fallbackBehavior')?->getValue() ?? 'hide';
        $fallbackMessage = $config->get('fallbackMessage')?->getValue() ?? '';
        $title = $config->get('title')?->getValue() ?? '';

        $struct->setProductLimit(is_numeric($productLimit) ? (int) $productLimit : 8);
        $struct->setTitle(is_scalar($title) ? (string) $title : '');
        $struct->setDisplayMode(is_scalar($displayMode) ? (string) $displayMode : 'slider');
        $struct->setFallbackBehavior(is_scalar($fallbackBehavior) ? (string) $fallbackBehavior : 'hide');
        $struct->setFallbackMessage(is_scalar($fallbackMessage) ? (string) $fallbackMessage : '');
        $struct->setExcludeProductId($this->getCurrentProductId($resolverContext->getRequest()) ?? '');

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
        if (is_string($productId) && $productId !== '') {
            return $productId;
        }

        // Try to get from navigationId (Shopware uses this for product pages)
        $navigationId = $request->attributes->get('navigationId');
        if (is_string($navigationId) && $navigationId !== '') {
            return $navigationId;
        }

        return null;
    }
}
