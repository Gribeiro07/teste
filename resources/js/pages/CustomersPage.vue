<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Clientes</h1>
      <button class="btn-primary">Novo Cliente</button>
    </div>
    <input v-model="search" @input="debounce" type="text" class="input-field" placeholder="Buscar clientes..." />
    <div class="table-container">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="px-4 py-3 text-left">Nome</th>
            <th class="px-4 py-3 text-left">CPF/CNPJ</th>
            <th class="px-4 py-3 text-left">Email</th>
            <th class="px-4 py-3 text-left">Telefone</th>
            <th class="px-4 py-3 text-right">Pontos Fidelidade</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in customers" :key="c.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-medium">{{ c.name }}</td>
            <td class="px-4 py-3 font-mono text-xs">{{ c.cpf_cnpj || '-' }}</td>
            <td class="px-4 py-3">{{ c.email || '-' }}</td>
            <td class="px-4 py-3">{{ c.phone || '-' }}</td>
            <td class="px-4 py-3 text-right font-bold text-primary-600">{{ c.loyalty_points }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const customers = ref([]);
const search = ref('');
let t = null;

function debounce() { clearTimeout(t); t = setTimeout(load, 300); }
async function load() { const { data } = await api.get('/customers', { params: { search: search.value } }); customers.value = data.data; }

onMounted(load);
</script>
