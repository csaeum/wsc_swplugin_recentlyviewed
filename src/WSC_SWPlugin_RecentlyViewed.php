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

namespace WSC\WSC_SWPlugin_RecentlyViewed;

use Shopware\Core\Framework\Adapter\Cache\CacheClearer;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\DeactivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;
use Symfony\Component\DependencyInjection\ContainerInterface;
use WSC\WSC_SWPlugin_RecentlyViewed\Service\AssetCompilerService;

class WSC_SWPlugin_RecentlyViewed extends Plugin
{
    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);
    }

    public function postInstall(InstallContext $installContext): void
    {
        parent::postInstall($installContext);
        $this->clearCacheAndRecompileTheme($installContext->getContext());
    }

    public function update(UpdateContext $updateContext): void
    {
        parent::update($updateContext);
    }

    public function postUpdate(UpdateContext $updateContext): void
    {
        parent::postUpdate($updateContext);
        $this->clearCacheAndRecompileTheme($updateContext->getContext());
    }

    public function activate(ActivateContext $activateContext): void
    {
        parent::activate($activateContext);
        $this->clearCacheAndRecompileTheme($activateContext->getContext());
    }

    public function deactivate(DeactivateContext $deactivateContext): void
    {
        parent::deactivate($deactivateContext);
        $this->clearCacheAndRecompileTheme($deactivateContext->getContext());
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }
    }

    private function clearCacheAndRecompileTheme(Context $context): void
    {
        try {
            $cacheService = $this->requireContainer()->get('cache_clearer');
            if ($cacheService instanceof CacheClearer) {
                $cacheService->clear();
            }
        } catch (\Exception $e) {
            // Cache clearer not available
        }

        try {
            if ($this->requireContainer()->has('WSC\WSC_SWPlugin_RecentlyViewed\Service\AssetCompilerService')) {
                $assetCompiler = $this->requireContainer()->get('WSC\WSC_SWPlugin_RecentlyViewed\Service\AssetCompilerService');
                if ($assetCompiler instanceof AssetCompilerService) {
                    $assetCompiler->compileThemes($context);
                }
            }
        } catch (\Exception $e) {
            // Asset compilation failed – not critical, will be done on next manual theme build
        }
    }

    private function requireContainer(): ContainerInterface
    {
        if ($this->container === null) {
            throw new \RuntimeException('The service container is not available.');
        }

        return $this->container;
    }


}
