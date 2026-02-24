<template>
  <header class="h-16 bg-white/80 backdrop-blur-sm border-b border-slate-100 flex items-center justify-between px-6 sticky top-0 z-20">
    <!-- Left: Toggle + Breadcrumb -->
    <div class="flex items-center gap-4">
      <button @click="$emit('toggle-sidebar')" class="p-2 -ml-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
      </button>
      <div class="hidden sm:block">
        <h2 class="text-sm font-semibold text-slate-800">{{ pageTitle }}</h2>
        <p class="text-xs text-slate-400">{{ currentDate }}</p>
      </div>
    </div>

    <!-- Right: User Info -->
    <div class="flex items-center gap-3">
      <!-- User -->
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold text-white shrink-0" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
          {{ userInitials }}
        </div>
        <div class="hidden sm:block">
          <p class="text-sm font-medium text-slate-700 leading-tight">{{ auth.user?.name }}</p>
          <p class="text-xs text-slate-400">{{ roleName }}</p>
        </div>
      </div>

      <!-- Logout -->
      <button @click="handleLogout" class="p-2 rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Sair do sistema">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
        </svg>
      </button>
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { useRouter, useRoute } from 'vue-router';

defineEmits(['toggle-sidebar']);

const auth = useAuthStore();
const router = useRouter();
const route = useRoute();

const roleNames = { admin: 'Administrador', gerente: 'Gerente', caixa: 'Caixa', estoquista: 'Estoquista' };
const roleName = computed(() => roleNames[auth.user?.role] || auth.user?.role || '');

const userInitials = computed(() => {
    const name = auth.user?.name || '';
    return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
});

const pageTitles = {
    dashboard: 'Dashboard',
    pdv: 'Ponto de Venda',
    products: 'Produtos',
    stock: 'Estoque',
    suppliers: 'Fornecedores',
    customers: 'Clientes',
    finance: 'Financeiro',
    reports: 'Relatorios',
    users: 'Usuarios',
};
const pageTitle = computed(() => pageTitles[route.name] || 'Dashboard');

const currentDate = computed(() => {
    return new Date().toLocaleDateString('pt-BR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
});

async function handleLogout() {
    await auth.logout();
    router.push({ name: 'login' });
}
</script>
