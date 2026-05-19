import './page/b2b-pricing-rule-list';

const { Module } = Shopware;

Module.register('b2b-pricing-management', {
    type: 'plugin',
    name: 'b2b-pricing-management.general.name',
    title: 'b2b-pricing-management.general.mainMenuItemGeneral',
    description: 'b2b-pricing-management.general.descriptionTextModule',
    color: '#f19d12',
    icon: 'regular-tag',
    entity: 'b2b_pricing_rule',

    routes: {
        list: {
            component: 'b2b-pricing-rule-list',
            path: 'list',
        },
    },

    navigation: [{
        id: 'b2b-pricing-management',
        label: 'b2b-pricing-management.general.mainMenuItemGeneral',
        color: '#f19d12',
        icon: 'regular-tag',
        path: 'b2b.pricing.management.list',
        parent: 'sw-catalogue',
        position: 200,
    }],
});
