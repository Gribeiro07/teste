import axios from 'axios';
import { useAuthStore } from '@/stores/auth';
import router from '@/router';

const api = axios.create({
    baseURL: '/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Interceptor: adiciona JWT em toda request
api.interceptors.request.use((config) => {
    const auth = useAuthStore();
    if (auth.token) {
        config.headers.Authorization = `Bearer ${auth.token}`;
    }
    return config;
});

// Interceptor: trata 401 (token expirado)
api.interceptors.response.use(
    (response) => response,
    async (error) => {
        const auth = useAuthStore();

        if (error.response?.status === 401 && !error.config._retry) {
            error.config._retry = true;

            try {
                const { data } = await api.post('/auth/refresh');
                auth.setToken(data.access_token);
                error.config.headers.Authorization = `Bearer ${data.access_token}`;
                return api(error.config);
            } catch {
                auth.logout();
                router.push({ name: 'login' });
            }
        }

        return Promise.reject(error);
    }
);

export function useApi() {
    return api;
}

export default api;
