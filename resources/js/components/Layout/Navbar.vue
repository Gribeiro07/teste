<template>
  <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
    <button @click="$emit('toggle-sidebar')" class="text-gray-500 hover:text-gray-700">
      &#9776;
    </button>

    <div class="flex items-center gap-4">
      <span class="text-sm text-gray-600">{{ auth.user?.name }}</span>
      <span class="badge-green text-xs">{{ auth.user?.role_label || auth.user?.role }}</span>
      <button @click="handleLogout" class="text-sm text-red-500 hover:text-red-700">
        Sair
      </button>
    </div>
  </header>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth';
import { useRouter } from 'vue-router';

defineEmits(['toggle-sidebar']);

const auth = useAuthStore();
const router = useRouter();

async function handleLogout() {
    await auth.logout();
    router.push({ name: 'login' });
}
</script>
