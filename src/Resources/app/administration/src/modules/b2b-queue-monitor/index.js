import './page/b2b-queue-monitor';

const { Module } = Shopware;

Module.register('b2b-queue-monitor', {
    type: 'plugin',
    name: 'b2b-queue-monitor.general.name',
    title: 'b2b-queue-monitor.general.mainMenuItemGeneral',
    description: 'b2b-queue-monitor.general.descriptionTextModule',
    color: '#9b59b6',
    icon: 'regular-products',

    routes: {
        overview: {
            component: 'b2b-queue-monitor',
            path: 'overview',
        },
    },

    navigation: [{
        id: 'b2b-queue-monitor',
        label: 'b2b-queue-monitor.general.mainMenuItemGeneral',
        color: '#9b59b6',
        icon: 'regular-products',
        path: 'b2b.queue.monitor.overview',
        parent: 'sw-settings',
        position: 500,
    }],
});
