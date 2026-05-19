import './page/b2b-erp-sync-overview';

const { Module } = Shopware;

Module.register('b2b-erp-sync-overview', {
    type: 'plugin',
    name: 'b2b-erp-sync-overview.general.name',
    title: 'b2b-erp-sync-overview.general.mainMenuItemGeneral',
    description: 'b2b-erp-sync-overview.general.descriptionTextModule',
    color: '#e74c3c',
    icon: 'regular-sync',

    routes: {
        overview: {
            component: 'b2b-erp-sync-overview',
            path: 'overview',
        },
    },

    navigation: [{
        id: 'b2b-erp-sync-overview',
        label: 'b2b-erp-sync-overview.general.mainMenuItemGeneral',
        color: '#e74c3c',
        icon: 'regular-sync',
        path: 'b2b.erp.sync.overview.overview',
        parent: 'sw-order',
        position: 300,
    }],
});
