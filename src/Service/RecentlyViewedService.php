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

namespace WSC\WSC_SWPlugin_RecentlyViewed\Service;

use Shopware\Core\Content\Product\ProductCollection;
use Shopware\Core\Content\Product\ProductEntity;
use Shopware\Core\Content\Product\SalesChannel\ProductAvailableFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\SalesChannel\SalesChannelContext;

/**
 * Lädt die zuletzt angesehenen Produkte.
 *
 * Die Liste der Produkt-IDs liegt ausschließlich im Browser des Besuchers. Der Server speichert
 * und liest keine besucherbezogenen Daten, damit die gecachten Seiten für alle Besucher gleich bleiben.
 */
class RecentlyViewedService
{
    public const MAX_PRODUCTS = 20;

    /**
     * @param EntityRepository<EntityCollection<Entity>> $productRepository
     */
    public function __construct(
        private readonly EntityRepository $productRepository
    ) {
    }

    /**
     * Reduziert eine kommagetrennte Liste auf gültige, eindeutige Produkt-IDs.
     *
     * @return list<string>
     */
    public function parseProductIds(string $raw): array
    {
        $ids = [];
        foreach (explode(',', $raw) as $id) {
            $id = strtolower(trim($id));
            if (Uuid::isValid($id) && !in_array($id, $ids, true)) {
                $ids[] = $id;
            }
            if (count($ids) >= self::MAX_PRODUCTS) {
                break;
            }
        }

        return $ids;
    }

    /**
     * Lädt aktive, verfügbare Produkte in der Reihenfolge der übergebenen IDs.
     *
     * @param list<string> $productIds
     */
    public function loadProducts(array $productIds, SalesChannelContext $context, int $limit = 8): ProductCollection
    {
        $sortedProducts = new ProductCollection();
        if ($productIds === []) {
            return $sortedProducts;
        }

        $criteria = new Criteria($productIds);
        $criteria->addAssociation('cover');
        $criteria->addAssociation('manufacturer');
        $criteria->addAssociation('options.group');
        $criteria->addFilter(new ProductAvailableFilter($context->getSalesChannel()->getId()));

        /** @var ProductCollection $products */
        $products = $this->productRepository->search($criteria, $context->getContext())->getEntities();

        foreach ($productIds as $productId) {
            $product = $products->get($productId);
            if ($product instanceof ProductEntity) {
                $sortedProducts->add($product);
            }
            if ($sortedProducts->count() >= $limit) {
                break;
            }
        }

        return $sortedProducts;
    }
}
