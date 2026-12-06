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
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\RequestStack;

class RecentlyViewedService
{
    private const COOKIE_NAME = 'wsc-recently-viewed';
    private const SESSION_KEY = 'wsc-recently-viewed';
    private const MAX_PRODUCTS = 20;

    /**
     * @param EntityRepository<EntityCollection<Entity>> $productRepository
     */
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly EntityRepository $productRepository
    ) {
    }

    /**
     * Add a product ID to the recently viewed list
     */
    public function addProductId(string $productId, bool $useCookie = true, int $cookieLifetime = 30): void
    {
        $productIds = $this->getProductIds($useCookie);

        // Remove product if already in list (will be added to front)
        $productIds = array_filter($productIds, fn (string $id) => $id !== $productId);

        // Add new product to the beginning
        array_unshift($productIds, $productId);

        // Limit to max products (FIFO)
        $productIds = array_slice($productIds, 0, self::MAX_PRODUCTS);

        // Save back to storage
        if ($useCookie) {
            $this->saveProductIdsToCookie($productIds, $cookieLifetime);
        } else {
            $this->saveProductIdsToSession($productIds);
        }
    }

    /**
     * Get all product IDs from storage
     *
     * @return string[]
     */
    public function getProductIds(bool $useCookie = true): array
    {
        if ($useCookie) {
            return $this->getProductIdsFromCookie();
        }

        return $this->getProductIdsFromSession();
    }

    /**
     * Load product entities by IDs and filter inactive/unavailable products
     */
    /**
     * @param array<int, string> $productIds
     */
    public function loadProducts(array $productIds, SalesChannelContext $context, int $limit = 8): ProductCollection
    {
        if (empty($productIds)) {
            return new ProductCollection();
        }

        // Limit product IDs before loading
        $productIds = array_slice($productIds, 0, $limit);

        $criteria = new Criteria($productIds);
        $criteria->addAssociation('cover');
        $criteria->addAssociation('manufacturer');
        $criteria->addAssociation('options.group');

        // Filter only active and available products
        $criteria->addFilter(new ProductAvailableFilter($context->getSalesChannel()->getId()));

        /** @var ProductCollection $products */
        $products = $this->productRepository->search($criteria, $context->getContext())->getEntities();

        // Sort products by the order of IDs in the array
        $sortedProducts = new ProductCollection();
        foreach ($productIds as $productId) {
            $product = $products->get($productId);
            if ($product instanceof ProductEntity) {
                $sortedProducts->add($product);
            }
        }

        return $sortedProducts;
    }

    /**
     * Get product IDs from cookie
     *
     * @return string[]
     */
    private function getProductIdsFromCookie(): array
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null) {
            return [];
        }

        $cookieValue = $request->cookies->get(self::COOKIE_NAME);
        if ($cookieValue === null) {
            return [];
        }

        $decoded = json_decode($cookieValue, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get product IDs from session
     *
     * @return string[]
     */
    private function getProductIdsFromSession(): array
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null || !$request->hasSession()) {
            return [];
        }

        $session = $request->getSession();
        $sessionValue = $session->get(self::SESSION_KEY, []);

        return is_array($sessionValue) ? $sessionValue : [];
    }

    /**
     * Save product IDs to cookie
     *
     * @param string[] $productIds
     */
    private function saveProductIdsToCookie(array $productIds, int $cookieLifetime): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null) {
            return;
        }

        // Calculate expiration time
        $expirationDate = new \DateTime();
        $expirationDate->modify(sprintf('+%d days', $cookieLifetime));

        // HTTPS-only cookie (Shopware store rule); not HttpOnly because the frontend reads it
        $cookie = new Cookie(
            self::COOKIE_NAME,
            json_encode(array_values($productIds)) ?: '[]',
            $expirationDate,
            '/',
            null,
            true,
            false,
            false,
            Cookie::SAMESITE_LAX
        );

        // Store cookie for response (will be handled by ResponseListener or similar)
        $request->attributes->set('wsc_recently_viewed_cookie', $cookie);
    }

    /**
     * Save product IDs to session
     *
     * @param string[] $productIds
     */
    private function saveProductIdsToSession(array $productIds): void
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($request === null || !$request->hasSession()) {
            return;
        }

        $session = $request->getSession();
        $session->set(self::SESSION_KEY, array_values($productIds));
    }

    /**
     * Remove a specific product ID from the list
     */
    public function removeProductId(string $productId, bool $useCookie = true): void
    {
        $productIds = $this->getProductIds($useCookie);
        $productIds = array_filter($productIds, fn (string $id) => $id !== $productId);

        if ($useCookie) {
            $this->saveProductIdsToCookie($productIds, 30); // Default lifetime
        } else {
            $this->saveProductIdsToSession($productIds);
        }
    }
}
