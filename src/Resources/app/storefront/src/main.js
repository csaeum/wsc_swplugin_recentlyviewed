// Import styles
import './scss/base.scss';

// Import JavaScript plugins
import WscRecentlyViewedSlider from './wsc-recently-viewed-slider/wsc-recently-viewed-slider.plugin';

// Register plugins
const PluginManager = window.PluginManager;
PluginManager.register('WscRecentlyViewedSlider', WscRecentlyViewedSlider, '[data-product-slider]');
