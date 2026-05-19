import template from './b2b-company-detail.html.twig';

const { Component } = Shopware;
const { Criteria } = Shopware.Data;

Component.register('b2b-company-detail', {
    template,

    inject: ['repositoryFactory', 'acl'],

    props: {
        companyId: {
            type: String,
            required: true,
        },
    },

    data() {
        return {
            isLoading: false,
            isSaveSuccessful: false,
            company: null,
        };
    },

    computed: {
        companyRepository() {
            return this.repositoryFactory.create('b2b_company');
        },

        pageTitle() {
            return this.company ? this.company.name : this.$tc('b2b-company-management.detail.textHeadline');
        },
    },

    created() {
        this.loadCompany();
    },

    methods: {
        async loadCompany() {
            this.isLoading = true;

            try {
                const criteria = new Criteria();
                criteria.addAssociation('employees');

                this.company = await this.companyRepository.get(this.companyId, Shopware.Context.api, criteria);
            } finally {
                this.isLoading = false;
            }
        },

        async onSave() {
            this.isLoading = true;
            this.isSaveSuccessful = false;

            try {
                await this.companyRepository.save(this.company, Shopware.Context.api);
                this.isSaveSuccessful = true;
            } finally {
                this.isLoading = false;
            }
        },

        onCancel() {
            this.$router.push({ name: 'b2b.company.management.list' });
        },
    },
});
