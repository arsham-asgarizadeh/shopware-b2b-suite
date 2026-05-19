import template from './b2b-company-list.html.twig';

const { Component, Mixin } = Shopware;
const { Criteria } = Shopware.Data;

Component.register('b2b-company-list', {
    template,

    inject: ['repositoryFactory'],

    mixins: [Mixin.getByName('listing')],

    data() {
        return {
            isLoading: false,
            companies: null,
            sortBy: 'name',
            sortDirection: 'ASC',
            total: 0,
        };
    },

    computed: {
        companyRepository() {
            return this.repositoryFactory.create('b2b_company');
        },

        columns() {
            return [
                {
                    property: 'name',
                    label: this.$tc('b2b-company-management.list.columns.name'),
                    routerLink: 'b2b.company.management.detail',
                    allowResize: true,
                    primary: true,
                },
                {
                    property: 'status',
                    label: this.$tc('b2b-company-management.list.columns.status'),
                    allowResize: true,
                },
                {
                    property: 'registrationNumber',
                    label: this.$tc('b2b-company-management.list.columns.registrationNumber'),
                    allowResize: true,
                },
                {
                    property: 'vatId',
                    label: this.$tc('b2b-company-management.list.columns.vatId'),
                    allowResize: true,
                },
                {
                    property: 'createdAt',
                    label: this.$tc('b2b-company-management.list.columns.createdAt'),
                    allowResize: true,
                },
            ];
        },
    },

    methods: {
        async getList() {
            this.isLoading = true;

            try {
                const criteria = new Criteria(this.page, this.limit);
                criteria.addSorting(Criteria.sort(this.sortBy, this.sortDirection));

                const result = await this.companyRepository.search(criteria, Shopware.Context.api);
                this.companies = result;
                this.total = result.total;
            } finally {
                this.isLoading = false;
            }
        },
    },
});
