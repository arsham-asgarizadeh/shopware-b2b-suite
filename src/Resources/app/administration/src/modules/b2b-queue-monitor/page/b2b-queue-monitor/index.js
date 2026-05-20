import template from './b2b-queue-monitor.html.twig';

const { Component } = Shopware;

Component.register('b2b-queue-monitor', {
    template,

    inject: ['loginService'],

    mixins: [Shopware.Mixin.getByName('notification')],

    data() {
        return {
            isLoading: false,
            scheduledTasks: [],
        };
    },

    computed: {
        columns() {
            return [
                { property: 'name', label: this.$tc('b2b-queue-monitor.columns.name'), primary: true },
                { property: 'status', label: this.$tc('b2b-queue-monitor.columns.status') },
                { property: 'runInterval', label: this.$tc('b2b-queue-monitor.columns.runInterval') },
                { property: 'nextExecutionTime', label: this.$tc('b2b-queue-monitor.columns.nextExecutionTime') },
                { property: 'lastExecutionTime', label: this.$tc('b2b-queue-monitor.columns.lastExecutionTime') },
            ];
        },
    },

    created() {
        this.loadScheduledTasks();
    },

    methods: {
        async loadScheduledTasks() {
            this.isLoading = true;

            try {
                const response = await Shopware.Application.getContainer('init').httpClient.get(
                    '/api/_action/scheduled-task',
                    { headers: { Authorization: `Bearer ${this.loginService.getToken()}` } },
                );

                this.scheduledTasks = response.data.data ?? [];
            } catch {
                this.createNotificationError({ message: this.$tc('b2b-queue-monitor.notification.loadFailed') });
            } finally {
                this.isLoading = false;
            }
        },

        getStatusVariant(status) {
            const map = {
                scheduled: 'info',
                running: 'warning',
                failed: 'danger',
                inactive: 'neutral',
            };
            return map[status] ?? 'neutral';
        },

        formatInterval(seconds) {
            if (seconds < 60) return `${seconds}s`;
            if (seconds < 3600) return `${Math.floor(seconds / 60)}m`;
            return `${Math.floor(seconds / 3600)}h`;
        },
    },
});
