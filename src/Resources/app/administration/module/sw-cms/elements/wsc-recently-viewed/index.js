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
