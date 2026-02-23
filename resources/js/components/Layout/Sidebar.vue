<template>
  <aside
    :class="[
      'bg-white border-r border-gray-200 flex flex-col transition-all duration-300',
      collapsed ? 'w-16' : 'w-64',
    ]"
  >
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-200 px-4">
      <span v-if="!collapsed" class="text-lg font-bold text-primary-600">ERP Gestao</span>
      <span v-else class="text-lg font-bold text-primary-600">E</span>
    </div>

    <!-- Menu -->
    <nav class="flex-1 py-4 space-y-1 overflow-y-auto">
      <router-link
        v-for="item in filteredMenu"
        :key="item.to"
        :to="item.to"
        class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors"
        active-class="bg-primary-50 text-primary-600 font-medium border-r-2 border-primary-600"
      >
        <span class="text-lg" v-html="item.icon"></span>
        <span v-if="!collapsed">{{ item.label }}</span>
      </router-link>
    </nav>
  </aside>
</template>

<script setup>
import { computed } from 'vue';
import { useAuthStore } from '@/stores/auth';

defineProps({ collapsed: Boolean });
defineEmits(['toggle']);

const auth = useAuthStore();

const menu = [
    { to: '/', icon: '&#9632;', label: 'Dashboard', roles: null },
    { to: '/pdv', icon: '&#9881;', label: 'PDV', roles: ['admin', 'gerente', 'caixa'] },
    { to: '/products', icon: '&#9733;', label: 'Produtos', roles: null },
    { to: '/stock', icon: '&#9783;', label: 'Estoque', roles: ['admin', 'gerente', 'estoquista'] },
    { to: '/suppliers', icon: '&#9992;', label: 'Fornecedores', roles: null },
    { to: '/customers', icon: '&#9823;', label: 'Clientes', roles: null },
    { to: '/finance', icon: '&#36;', label: 'Financeiro', roles: ['admin', 'gerente'] },
    { to: '/reports', icon: '&#9776;', label: 'Relatorios', roles: ['admin', 'gerente'] },
    { to: '/users', icon: '&#9998;', label: 'Usuarios', roles: ['admin'] },
];

const filteredMenu = computed(() =>
    menu.filter((item) => !item.roles || item.roles.includes(auth.userRole))
);
</script>
