import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: () => import('@/pages/LoginPage.vue'),
        meta: { guest: true },
    },
    {
        path: '/',
        component: () => import('@/components/Layout/AppLayout.vue'),
        meta: { requiresAuth: true },
        children: [
            {
                path: '',
                name: 'dashboard',
                component: () => import('@/pages/DashboardPage.vue'),
            },
            {
                path: 'pdv',
                name: 'pdv',
                component: () => import('@/pages/PdvPage.vue'),
                meta: { roles: ['admin', 'gerente', 'caixa'] },
            },
            {
                path: 'products',
                name: 'products',
                component: () => import('@/pages/ProductsPage.vue'),
            },
            {
                path: 'stock',
                name: 'stock',
                component: () => import('@/pages/StockPage.vue'),
                meta: { roles: ['admin', 'gerente', 'estoquista'] },
            },
            {
                path: 'suppliers',
                name: 'suppliers',
                component: () => import('@/pages/SuppliersPage.vue'),
            },
            {
                path: 'customers',
                name: 'customers',
                component: () => import('@/pages/CustomersPage.vue'),
            },
            {
                path: 'finance',
                name: 'finance',
                component: () => import('@/pages/FinancePage.vue'),
                meta: { roles: ['admin', 'gerente'] },
            },
            {
                path: 'reports',
                name: 'reports',
                component: () => import('@/pages/ReportsPage.vue'),
                meta: { roles: ['admin', 'gerente'] },
            },
            {
                path: 'users',
                name: 'users',
                component: () => import('@/pages/UsersPage.vue'),
                meta: { roles: ['admin'] },
            },
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach((to, from, next) => {
    const auth = useAuthStore();

    if (to.meta.requiresAuth && !auth.isAuthenticated) {
        return next({ name: 'login' });
    }

    if (to.meta.guest && auth.isAuthenticated) {
        return next({ name: 'dashboard' });
    }

    if (to.meta.roles && auth.user) {
        if (!to.meta.roles.includes(auth.user.role)) {
            return next({ name: 'dashboard' });
        }
    }

    next();
});

export default router;
