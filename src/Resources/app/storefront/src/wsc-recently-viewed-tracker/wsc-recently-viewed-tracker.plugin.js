/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

import { readIds, writeIds, MAX_PRODUCTS } from '../wsc-recently-viewed-store';

const Plugin = window.PluginBaseClass;

export default class WscRecentlyViewedTracker extends Plugin {
    static options = {
        productId: '',
        cookieLifetime: 30
    };

    init() {
        const productId = String(this.options.productId || '');
        if (!/^[0-9a-f]{32}$/.test(productId)) {
            return;
        }

        const ids = [productId, ...readIds().filter((id) => id !== productId)].slice(0, MAX_PRODUCTS);
        writeIds(ids, Math.max(1, parseInt(this.options.cookieLifetime, 10) || 30));
    }
}
