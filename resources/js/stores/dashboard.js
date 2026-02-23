import { defineStore } from 'pinia';
import api from '@/composables/useApi';

export const useDashboardStore = defineStore('dashboard', {
    state: () => ({
        kpis: null,
        lowStockAlerts: [],
        dre: null,
        cashFlow: [],
        loading: false,
    }),

    actions: {
        async fetchDashboard(start, end) {
            this.loading = true;
            try {
                const params = {};
                if (start) params.start = start;
                if (end) params.end = end;

                const { data } = await api.get('/dashboard', { params });
                this.kpis = data.kpis;
                this.lowStockAlerts = data.low_stock_alerts;
            } finally {
                this.loading = false;
            }
        },

        async fetchDre(start, end) {
            const { data } = await api.get('/reports/dre', { params: { start, end } });
            this.dre = data;
            return data;
        },

        async fetchCashFlow(start, end) {
            const { data } = await api.get('/finance/cash-flow', { params: { start, end } });
            this.cashFlow = data.daily;
            return data;
        },
    },
});
