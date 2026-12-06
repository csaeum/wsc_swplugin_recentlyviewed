/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

// Import styles
import './scss/base.scss';

// Import JavaScript plugins
import WscRecentlyViewedSlider from './wsc-recently-viewed-slider/wsc-recently-viewed-slider.plugin';

// Register plugins
const PluginManager = window.PluginManager;
PluginManager.register('WscRecentlyViewedSlider', WscRecentlyViewedSlider, '[data-product-slider]');
