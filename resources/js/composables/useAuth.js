import { computed } from 'vue';
import { useAuthStore } from '@/stores/auth';

/**
 * Composable para verificar permissões no frontend.
 */
export function useAuth() {
    const store = useAuthStore();

    const isAuthenticated = computed(() => store.isAuthenticated);
    const user = computed(() => store.user);
    const role = computed(() => store.userRole);

    function hasRole(...roles) {
        if (!store.user) return false;
        if (store.user.role === 'admin') return true;
        return roles.includes(store.user.role);
    }

    function canAccess(module) {
        const rolePermissions = {
            dashboard: ['admin', 'gerente', 'caixa', 'estoquista'],
            pdv: ['admin', 'gerente', 'caixa'],
            products: ['admin', 'gerente', 'caixa', 'estoquista'],
            stock: ['admin', 'gerente', 'estoquista'],
            finance: ['admin', 'gerente'],
            reports: ['admin', 'gerente'],
            users: ['admin'],
            customers: ['admin', 'gerente', 'caixa'],
            suppliers: ['admin', 'gerente', 'estoquista'],
        };

        const allowed = rolePermissions[module] || [];
        return hasRole(...allowed);
    }

    return {
        isAuthenticated,
        user,
        role,
        hasRole,
        canAccess,
    };
}
