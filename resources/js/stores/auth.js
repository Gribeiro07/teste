import { defineStore } from 'pinia';
import api from '@/composables/useApi';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('erp_user') || 'null'),
        token: localStorage.getItem('erp_token') || null,
    }),

    getters: {
        isAuthenticated: (state) => !!state.token,
        userRole: (state) => state.user?.role || null,
        isAdmin: (state) => state.user?.role === 'admin',
        isGerente: (state) => ['admin', 'gerente'].includes(state.user?.role),
    },

    actions: {
        async login(email, password) {
            const { data } = await api.post('/auth/login', { email, password });
            this.setToken(data.access_token);
            this.setUser(data.user);
            return data;
        },

        async fetchUser() {
            const { data } = await api.post('/auth/me');
            this.setUser(data.user);
        },

        setToken(token) {
            this.token = token;
            localStorage.setItem('erp_token', token);
        },

        setUser(user) {
            this.user = user;
            localStorage.setItem('erp_user', JSON.stringify(user));
        },

        async logout() {
            try {
                await api.post('/auth/logout');
            } catch {
                // Token pode já estar inválido
            }
            this.token = null;
            this.user = null;
            localStorage.removeItem('erp_token');
            localStorage.removeItem('erp_user');
        },
    },
});
