<?php declare(strict_types=1);

namespace WSC\WSC_SWPlugin_RecentlyViewed;

use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\DeactivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;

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
            $cacheService = $this->container->get('cache_clearer');
            if ($cacheService) {
                $cacheService->clear('');
            }
        } catch (\Exception $e) {
            // Cache clearer not available
        }

        try {
            if ($this->container->has('WSC\WSC_SWPlugin_RecentlyViewed\Service\AssetCompilerService')) {
                $assetCompiler = $this->container->get('WSC\WSC_SWPlugin_RecentlyViewed\Service\AssetCompilerService');
                $assetCompiler->compileThemes($context);
            }
        } catch (\Exception $e) {
            // Asset compilation failed – not critical, will be done on next manual theme build
        }
    }
}
