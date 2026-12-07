/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

import './component';
import './config';

Shopware.Service('cmsService').registerCmsElement({
    name: 'wsc-recently-viewed',
    label: 'wsc-recently-viewed.cms.element.label',
    category: 'commerce',
    icon: 'default-shopping-paper-bag-product',
    component: 'sw-cms-el-wsc-recently-viewed',
    configComponent: 'sw-cms-el-config-wsc-recently-viewed',
    previewComponent: 'sw-cms-el-wsc-recently-viewed',
    disabledConfigInfoTextKey: 'wsc-recently-viewed.cms.element.config.infoText',
    defaultConfig: {
        verticalAlign: {
            source: 'static',
            value: null
        },
        title: {
            source: 'static',
            value: ''
        },
        productLimit: {
            source: 'static',
            value: 8
        },
        displayMode: {
            source: 'static',
            value: 'slider'
        },
        fallbackBehavior: {
            source: 'static',
            value: 'hide'
        },
        fallbackMessage: {
            source: 'static',
            value: ''
        },
        cookieEnabled: {
            source: 'static',
            value: true
        },
        cookieLifetime: {
            source: 'static',
            value: 30
        }
    },
    collect: function collect(elem) {
        // No collection needed
    }
});
