/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

import template from './sw-cms-el-wsc-recently-viewed.html.twig';
import './sw-cms-el-wsc-recently-viewed.scss';

const { Component, Mixin } = Shopware;

Component.register('sw-cms-el-wsc-recently-viewed', {
    template,

    mixins: [
        Mixin.getByName('cms-element')
    ],

    computed: {
        displayModeClass() {
            return `wsc-recently-viewed--${this.element.config.displayMode.value}`;
        },

        hasProducts() {
            // In preview mode, we show placeholder
            return true;
        }
    },

    created() {
        this.createdComponent();
    },

    methods: {
        createdComponent() {
            this.initElementConfig('wsc-recently-viewed');
        }
    }
});
