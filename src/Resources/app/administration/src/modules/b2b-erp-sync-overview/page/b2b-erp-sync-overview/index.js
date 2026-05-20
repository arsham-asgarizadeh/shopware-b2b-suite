import template from './b2b-erp-sync-overview.html.twig';

const { Component } = Shopware;

Component.register('b2b-erp-sync-overview', {
    template,

    inject: ['repositoryFactory', 'loginService'],

    mixins: [Shopware.Mixin.getByName('notification')],

    data() {
        return {
            isLoading: false,
            isErpHealthy: null,
            healthCheckInterval: null,
            syncLogs: [],
            total: 0,
        };
    },

    computed: {
        syncLogRepository() {
            return this.repositoryFactory.create('b2b_erp_sync_log');
        },

        healthStatusColor() {
            if (this.isErpHealthy === null) return '#999';
            return this.isErpHealthy ? '#37d046' : '#de294c';
        },

        healthStatusLabel() {
            if (this.isErpHealthy === null) return this.$tc('b2b-erp-sync-overview.health.unknown');
            return this.isErpHealthy
                ? this.$tc('b2b-erp-sync-overview.health.healthy')
                : this.$tc('b2b-erp-sync-overview.health.unhealthy');
        },

        columns() {
            return [
                { property: 'entityType', label: this.$tc('b2b-erp-sync-overview.log.columns.entityType') },
                { property: 'status', label: this.$tc('b2b-erp-sync-overview.log.columns.status') },
                { property: 'attemptCount', label: this.$tc('b2b-erp-sync-overview.log.columns.attemptCount') },
                { property: 'syncedAt', label: this.$tc('b2b-erp-sync-overview.log.columns.syncedAt') },
                { property: 'createdAt', label: this.$tc('b2b-erp-sync-overview.log.columns.createdAt') },
            ];
        },
    },

    created() {
        this.checkErpHealth();
        this.loadSyncLogs();
        this.healthCheckInterval = setInterval(this.checkErpHealth, 30000);
    },

    beforeDestroy() {
        clearInterval(this.healthCheckInterval);
    },

    methods: {
        authHeaders() {
            return { Authorization: `Bearer ${this.loginService.getToken()}` };
        },

        async checkErpHealth() {
            try {
                const response = await Shopware.Application.getContainer('init').httpClient.get(
                    '/api/b2b/erp/health',
                    { headers: this.authHeaders() },
                );
                this.isErpHealthy = response.data.healthy === true;
            } catch {
                this.isErpHealthy = false;
            }
        },

        async loadSyncLogs() {
            const { Criteria } = Shopware.Data;
            const criteria = new Criteria(1, 25);
            criteria.addSorting(Criteria.sort('createdAt', 'DESC'));

            const result = await this.syncLogRepository.search(criteria, Shopware.Context.api);
            this.syncLogs = result;
            this.total = result.total;
        },

        async triggerInventorySync() {
            this.isLoading = true;
            try {
                await Shopware.Application.getContainer('init').httpClient.post(
                    '/api/b2b/erp/sync/inventory',
                    {},
                    { headers: this.authHeaders() },
                );
                this.createNotificationSuccess({ message: this.$tc('b2b-erp-sync-overview.notification.syncDispatched') });
            } catch {
                this.createNotificationError({ message: this.$tc('b2b-erp-sync-overview.notification.syncFailed') });
            } finally {
                this.isLoading = false;
            }
        },
    },
});
