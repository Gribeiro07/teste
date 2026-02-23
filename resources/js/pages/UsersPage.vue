<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Usuarios e RH</h1>
      <button class="btn-primary">Novo Usuario</button>
    </div>
    <div class="table-container">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="px-4 py-3 text-left">Nome</th>
            <th class="px-4 py-3 text-left">Email</th>
            <th class="px-4 py-3 text-center">Perfil</th>
            <th class="px-4 py-3 text-right">Comissao %</th>
            <th class="px-4 py-3 text-center">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in users" :key="u.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-medium">{{ u.name }}</td>
            <td class="px-4 py-3">{{ u.email }}</td>
            <td class="px-4 py-3 text-center"><span class="badge-green">{{ u.role }}</span></td>
            <td class="px-4 py-3 text-right">{{ u.commission_rate }}%</td>
            <td class="px-4 py-3 text-center"><span :class="u.active ? 'badge-green' : 'badge-red'">{{ u.active ? 'Ativo' : 'Inativo' }}</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const users = ref([]);
async function load() { const { data } = await api.get('/users'); users.value = data.data; }
onMounted(load);
</script>
