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

namespace WSC\WSC_SWPlugin_RecentlyViewed\Tests\Unit\Service;

use PHPUnit\Framework\TestCase;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use WSC\WSC_SWPlugin_RecentlyViewed\Service\RecentlyViewedService;

class RecentlyViewedServiceTest extends TestCase
{
    private const ID_A = '01a096fc01dc70f1a612ae6b00ce3c1f';
    private const ID_B = '01a096fc01dd723b8400c0bf84f9ae94';

    private function service(): RecentlyViewedService
    {
        return new RecentlyViewedService($this->createStub(EntityRepository::class));
    }

    public function testKeepsValidIdsInOrder(): void
    {
        static::assertSame([self::ID_A, self::ID_B], $this->service()->parseProductIds(self::ID_A . ',' . self::ID_B));
    }

    public function testDropsInvalidAndDuplicateIds(): void
    {
        $raw = self::ID_A . ',<script>,abc,' . self::ID_A . ',' . strtoupper(self::ID_B) . ',';

        static::assertSame([self::ID_A, self::ID_B], $this->service()->parseProductIds($raw));
    }

    public function testLimitsTheListToTwentyIds(): void
    {
        $ids = [];
        for ($i = 0; $i < 30; ++$i) {
            $ids[] = sprintf('%032x', $i + 1);
        }

        static::assertCount(RecentlyViewedService::MAX_PRODUCTS, $this->service()->parseProductIds(implode(',', $ids)));
    }

    public function testEmptyInputGivesEmptyList(): void
    {
        static::assertSame([], $this->service()->parseProductIds(''));
    }
}
