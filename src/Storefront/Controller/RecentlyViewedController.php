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

namespace WSC\WSC_SWPlugin_RecentlyViewed\Storefront\Controller;

use Shopware\Core\PlatformRequest;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Controller\StorefrontController;
use Shopware\Storefront\Framework\Routing\StorefrontRouteScope;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use WSC\WSC_SWPlugin_RecentlyViewed\Service\RecentlyViewedService;

/**
 * Liefert die Produktliste für den Besucher als HTML-Ausschnitt.
 *
 * Die Route ist bewusst nicht im HTTP-Cache, weil die Antwort vom Besucher abhängt.
 */
#[Route(defaults: [PlatformRequest::ATTRIBUTE_ROUTE_SCOPE => [StorefrontRouteScope::ID]])]
class RecentlyViewedController extends StorefrontController
{
    private const DISPLAY_MODES = ['slider', 'grid', 'list'];

    public function __construct(
        private readonly RecentlyViewedService $recentlyViewedService
    ) {
    }

    #[Route(
        path: '/wsc/recently-viewed/list',
        name: 'frontend.wsc.recently-viewed.list',
        defaults: [
            'XmlHttpRequest' => true,
            PlatformRequest::ATTRIBUTE_HTTP_CACHE => false,
        ],
        methods: [Request::METHOD_GET]
    )]
    public function list(Request $request, SalesChannelContext $context): Response
    {
        $ids = $this->recentlyViewedService->parseProductIds((string) $request->query->get('ids', ''));

        $exclude = strtolower((string) $request->query->get('exclude', ''));
        if ($exclude !== '') {
            $ids = array_values(array_filter($ids, static fn (string $id): bool => $id !== $exclude));
        }

        $limit = max(1, min(RecentlyViewedService::MAX_PRODUCTS, (int) $request->query->get('limit', 8)));
        $mode = (string) $request->query->get('mode', 'slider');
        if (!in_array($mode, self::DISPLAY_MODES, true)) {
            $mode = 'slider';
        }

        $products = $this->recentlyViewedService->loadProducts($ids, $context, $limit);

        $response = $this->renderStorefront(
            '@Storefront/storefront/component/wsc-recently-viewed/products.html.twig',
            ['products' => $products, 'displayMode' => $mode]
        );
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
