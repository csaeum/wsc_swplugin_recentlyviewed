/*
 * This file is part of wsc_swplugin_recentlyviewed.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

import template from './sw-cms-el-config-wsc-recently-viewed.html.twig';

const { Component } = Shopware;

Component.register('sw-cms-el-config-wsc-recently-viewed', {
    template,

    mixins: [
        'cms-element'
    ],

    computed: {
        displayModeOptions() {
            return [
                {
                    value: 'slider',
                    label: this.$tc('wsc-recently-viewed.cms.element.config.displayMode.options.slider')
                },
                {
                    value: 'grid',
                    label: this.$tc('wsc-recently-viewed.cms.element.config.displayMode.options.grid')
                },
                {
                    value: 'list',
                    label: this.$tc('wsc-recently-viewed.cms.element.config.displayMode.options.list')
                }
            ];
        },

        fallbackBehaviorOptions() {
            return [
                {
                    value: 'hide',
                    label: this.$tc('wsc-recently-viewed.cms.element.config.fallbackBehavior.options.hide')
                },
                {
                    value: 'showMessage',
                    label: this.$tc('wsc-recently-viewed.cms.element.config.fallbackBehavior.options.showMessage')
                }
            ];
        },

        cookieLifetimeOptions() {
            return [
                {
                    value: 30,
                    label: this.$tc('wsc-recently-viewed.cms.element.config.cookieLifetime.options.30')
                },
                {
                    value: 90,
                    label: this.$tc('wsc-recently-viewed.cms.element.config.cookieLifetime.options.90')
                },
                {
                    value: 180,
                    label: this.$tc('wsc-recently-viewed.cms.element.config.cookieLifetime.options.180')
                },
                {
                    value: 365,
                    label: this.$tc('wsc-recently-viewed.cms.element.config.cookieLifetime.options.365')
                }
            ];
        },

        showFallbackMessage() {
            return this.element.config.fallbackBehavior.value === 'showMessage';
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
