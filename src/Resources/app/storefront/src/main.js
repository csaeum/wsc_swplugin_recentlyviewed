/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

// Import JavaScript plugins
import WscRecentlyViewedSlider from './wsc-recently-viewed-slider/wsc-recently-viewed-slider.plugin';
import WscRecentlyViewedTracker from './wsc-recently-viewed-tracker/wsc-recently-viewed-tracker.plugin';
import WscRecentlyViewedLoader from './wsc-recently-viewed-loader/wsc-recently-viewed-loader.plugin';

// Register plugins (own selectors, so the Shopware core slider is not triggered)
const PluginManager = window.PluginManager;
PluginManager.register('WscRecentlyViewedSlider', WscRecentlyViewedSlider, '[data-wsc-recently-viewed-slider]');
PluginManager.register('WscRecentlyViewedTracker', WscRecentlyViewedTracker, '[data-wsc-recently-viewed-tracker]');
PluginManager.register('WscRecentlyViewedLoader', WscRecentlyViewedLoader, '[data-wsc-recently-viewed-loader]');
