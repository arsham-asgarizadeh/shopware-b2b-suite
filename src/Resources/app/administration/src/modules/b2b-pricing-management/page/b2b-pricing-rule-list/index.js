import template from './b2b-pricing-rule-list.html.twig';

const { Component, Mixin } = Shopware;
const { Criteria } = Shopware.Data;

Component.register('b2b-pricing-rule-list', {
    template,

    inject: ['repositoryFactory'],

    mixins: [Mixin.getByName('listing')],

    data() {
        return {
            isLoading: false,
            rules: null,
            sortBy: 'priority',
            sortDirection: 'ASC',
            total: 0,
        };
    },

    computed: {
        pricingRuleRepository() {
            return this.repositoryFactory.create('b2b_pricing_rule');
        },

        columns() {
            return [
                { property: 'ruleType', label: this.$tc('b2b-pricing-management.list.columns.ruleType'), primary: true },
                { property: 'value', label: this.$tc('b2b-pricing-management.list.columns.value') },
                { property: 'minQuantity', label: this.$tc('b2b-pricing-management.list.columns.minQuantity') },
                { property: 'maxQuantity', label: this.$tc('b2b-pricing-management.list.columns.maxQuantity') },
                { property: 'priority', label: this.$tc('b2b-pricing-management.list.columns.priority') },
                { property: 'validFrom', label: this.$tc('b2b-pricing-management.list.columns.validFrom') },
                { property: 'validTo', label: this.$tc('b2b-pricing-management.list.columns.validTo') },
            ];
        },
    },

    methods: {
        async getList() {
            this.isLoading = true;

            try {
                const criteria = new Criteria(this.page, this.limit);
                criteria.addSorting(Criteria.sort(this.sortBy, this.sortDirection));

                const result = await this.pricingRuleRepository.search(criteria, Shopware.Context.api);
                this.rules = result;
                this.total = result.total;
            } finally {
                this.isLoading = false;
            }
        },
    },
});
