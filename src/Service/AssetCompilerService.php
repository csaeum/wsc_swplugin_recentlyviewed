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

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Storefront\Theme\ThemeEntity;
use Shopware\Storefront\Theme\ThemeService;
use Symfony\Component\DependencyInjection\ContainerInterface;

class AssetCompilerService
{
    public function __construct(
        private readonly ContainerInterface $container
    ) {
    }

    /**
     * Compile theme assets for all active themes
     */
    public function compileThemes(Context $context): void
    {
        // Check if theme service is available (not in headless mode)
        if (!$this->container->has('Shopware\Storefront\Theme\ThemeService')) {
            return;
        }

        try {
            $themeService = $this->container->get('Shopware\Storefront\Theme\ThemeService');
            if (!$themeService instanceof ThemeService) {
                return;
            }

            // Get theme repository
            if (!$this->container->has('theme.repository')) {
                return;
            }

            $themeRepository = $this->container->get('theme.repository');
            if (!$themeRepository instanceof EntityRepository) {
                return;
            }

            // Get all active themes
            $criteria = new Criteria();
            $criteria->addAssociation('salesChannels');

            $themes = $themeRepository->search($criteria, $context);

            // Compile each theme that is assigned to a sales channel
            foreach ($themes as $theme) {
                if (!$theme instanceof ThemeEntity) {
                    continue;
                }
                $salesChannels = $theme->getSalesChannels();
                if ($salesChannels === null || $salesChannels->count() === 0) {
                    continue;
                }

                foreach ($salesChannels as $salesChannel) {
                    try {
                        $themeService->compileTheme(
                            $salesChannel->getId(),
                            $theme->getId(),
                            $context
                        );
                    } catch (\Exception $e) {
                        // Continue with next theme if one fails
                        continue;
                    }
                }
            }
        } catch (\Exception $e) {
            // Silently fail if theme compilation is not possible
            // This can happen in CLI context or headless mode
        }
    }
}
