<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Fornecedores</h1>
      <button class="btn-primary">Novo Fornecedor</button>
    </div>
    <input v-model="search" @input="debounce" type="text" class="input-field" placeholder="Buscar fornecedores..." />
    <div class="table-container">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="px-4 py-3 text-left">Nome</th>
            <th class="px-4 py-3 text-left">CNPJ</th>
            <th class="px-4 py-3 text-left">Email</th>
            <th class="px-4 py-3 text-left">Telefone</th>
            <th class="px-4 py-3 text-left">Cidade/UF</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="s in suppliers" :key="s.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-medium">{{ s.name }}</td>
            <td class="px-4 py-3 font-mono text-xs">{{ s.cnpj || '-' }}</td>
            <td class="px-4 py-3">{{ s.email || '-' }}</td>
            <td class="px-4 py-3">{{ s.phone || '-' }}</td>
            <td class="px-4 py-3">{{ s.city || '-' }}/{{ s.state || '-' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const suppliers = ref([]);
const search = ref('');
let t = null;

function debounce() { clearTimeout(t); t = setTimeout(load, 300); }
async function load() { const { data } = await api.get('/suppliers', { params: { search: search.value } }); suppliers.value = data.data; }

onMounted(load);
</script>
