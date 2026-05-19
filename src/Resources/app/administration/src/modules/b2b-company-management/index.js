import './page/b2b-company-list';
import './page/b2b-company-detail';
import './component/b2b-company-employee-grid';

const { Module } = Shopware;

Module.register('b2b-company-management', {
    type: 'plugin',
    name: 'b2b-company-management.general.name',
    title: 'b2b-company-management.general.mainMenuItemGeneral',
    description: 'b2b-company-management.general.descriptionTextModule',
    color: '#189eff',
    icon: 'regular-building',
    entity: 'b2b_company',

    routes: {
        list: {
            component: 'b2b-company-list',
            path: 'list',
        },
        detail: {
            component: 'b2b-company-detail',
            path: 'detail/:id',
            meta: { parentPath: 'b2b.company.management.list' },
            props: {
                default: ({ params }) => ({ companyId: params.id }),
            },
        },
    },

    navigation: [{
        id: 'b2b-company-management',
        label: 'b2b-company-management.general.mainMenuItemGeneral',
        color: '#189eff',
        icon: 'regular-building',
        path: 'b2b.company.management.list',
        parent: 'sw-customer',
        position: 100,
    }],
});
