import template from './b2b-company-employee-grid.html.twig';

const { Component } = Shopware;

Component.register('b2b-company-employee-grid', {
    template,

    props: {
        employees: {
            type: Array,
            required: true,
        },
        companyId: {
            type: String,
            required: true,
        },
    },

    computed: {
        columns() {
            return [
                {
                    property: 'customerId',
                    label: this.$tc('b2b-company-management.employees.columns.customer'),
                },
                {
                    property: 'isAdmin',
                    label: this.$tc('b2b-company-management.employees.columns.isAdmin'),
                },
                {
                    property: 'createdAt',
                    label: this.$tc('b2b-company-management.employees.columns.createdAt'),
                },
            ];
        },
    },
});
