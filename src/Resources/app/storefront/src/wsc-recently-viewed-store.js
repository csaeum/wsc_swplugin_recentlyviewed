/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

// The list of viewed product IDs lives only in the visitor's browser (cookie), never on the server.
export const COOKIE_NAME = 'wsc-recently-viewed';
export const MAX_PRODUCTS = 20;

export function readIds() {
    const entry = document.cookie.split('; ').find((row) => row.startsWith(`${COOKIE_NAME}=`));
    if (!entry) {
        return [];
    }

    return decodeURIComponent(entry.substring(COOKIE_NAME.length + 1))
        .split(',')
        .filter((id) => /^[0-9a-f]{32}$/.test(id));
}

export function writeIds(ids, lifetimeDays) {
    const expires = new Date(Date.now() + lifetimeDays * 24 * 60 * 60 * 1000).toUTCString();
    const secure = window.location.protocol === 'https:' ? '; Secure' : '';

    document.cookie = `${COOKIE_NAME}=${encodeURIComponent(ids.join(','))}; expires=${expires}; path=/; SameSite=Lax${secure}`;
}
