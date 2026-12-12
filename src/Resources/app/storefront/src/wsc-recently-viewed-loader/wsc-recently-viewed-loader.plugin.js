/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

import { readIds } from '../wsc-recently-viewed-store';

const Plugin = window.PluginBaseClass;

export default class WscRecentlyViewedLoader extends Plugin {
    static options = {
        url: '',
        limit: 8,
        mode: 'slider',
        exclude: '',
        fallbackBehavior: 'hide'
    };

    init() {
        this._products = this.el.querySelector('[data-wsc-recently-viewed-products]');
        this._fallback = this.el.querySelector('[data-wsc-recently-viewed-fallback]');

        const ids = readIds().filter((id) => id !== this.options.exclude);
        if (ids.length === 0) {
            this._showFallback();
            return;
        }

        const query = new URLSearchParams({
            ids: ids.join(','),
            limit: String(this.options.limit),
            mode: this.options.mode,
            exclude: this.options.exclude
        });

        fetch(`${this.options.url}?${query.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        })
            .then((response) => (response.ok ? response.text() : ''))
            .then((html) => this._render(html))
            .catch(() => this._showFallback());
    }

    _render(html) {
        if (!html.trim()) {
            this._showFallback();
            return;
        }

        // The HTML comes from our own storefront route and is rendered by Twig, which escapes all values.
        this._products.innerHTML = html;
        this.el.hidden = false;
        window.PluginManager.initializePlugins();
    }

    _showFallback() {
        if (this.options.fallbackBehavior === 'showMessage' && this._fallback) {
            this._fallback.hidden = false;
            this.el.hidden = false;
        }
    }
}
