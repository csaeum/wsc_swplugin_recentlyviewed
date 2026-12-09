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

use Shopware\Core\Framework\Struct\Struct;

class RecentlyViewedStruct extends Struct
{
    protected string $title = '';
    protected string $displayMode = 'slider';
    protected string $fallbackBehavior = 'hide';
    protected string $fallbackMessage = '';
    protected int $productLimit = 8;
    protected string $excludeProductId = '';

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

    public function getProductLimit(): int
    {
        return $this->productLimit;
    }

    public function setProductLimit(int $productLimit): void
    {
        $this->productLimit = $productLimit;
    }

    public function getExcludeProductId(): string
    {
        return $this->excludeProductId;
    }

    public function setExcludeProductId(string $excludeProductId): void
    {
        $this->excludeProductId = $excludeProductId;
    }
}
