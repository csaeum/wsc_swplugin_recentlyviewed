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
