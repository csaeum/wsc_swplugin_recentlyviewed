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

namespace WSC\WSC_SWPlugin_RecentlyViewed\Core\Content\Cms\DataResolver\Struct;

use Shopware\Core\Content\Product\ProductCollection;
use Shopware\Core\Framework\Struct\Struct;

class RecentlyViewedStruct extends Struct
{
    protected ProductCollection $products;
    protected string $title = '';
    protected string $displayMode = 'slider';
    protected string $fallbackBehavior = 'hide';
    protected string $fallbackMessage = '';
    protected bool $cookieEnabled = true;
    protected int $cookieLifetime = 30;

    public function __construct()
    {
        $this->products = new ProductCollection();
    }

    public function getProducts(): ProductCollection
    {
        return $this->products;
    }

    public function setProducts(ProductCollection $products): void
    {
        $this->products = $products;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDisplayMode(): string
    {
        return $this->displayMode;
    }

    public function setDisplayMode(string $displayMode): void
    {
        $this->displayMode = $displayMode;
    }

    public function getFallbackBehavior(): string
    {
        return $this->fallbackBehavior;
    }

    public function setFallbackBehavior(string $fallbackBehavior): void
    {
        $this->fallbackBehavior = $fallbackBehavior;
    }

    public function getFallbackMessage(): string
    {
        return $this->fallbackMessage;
    }

    public function setFallbackMessage(string $fallbackMessage): void
    {
        $this->fallbackMessage = $fallbackMessage;
    }

    public function getCookieEnabled(): bool
    {
        return $this->cookieEnabled;
    }

    public function setCookieEnabled(bool $cookieEnabled): void
    {
        $this->cookieEnabled = $cookieEnabled;
    }

    public function getCookieLifetime(): int
    {
        return $this->cookieLifetime;
    }

    public function setCookieLifetime(int $cookieLifetime): void
    {
        $this->cookieLifetime = $cookieLifetime;
    }

    public function hasProducts(): bool
    {
        return $this->products->count() > 0;
    }
}
