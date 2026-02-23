<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Estoque</h1>
      <div class="flex gap-2">
        <button @click="recalculateAbc" class="btn-secondary">Recalcular ABC</button>
      </div>
    </div>

    <div class="table-container">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="px-4 py-3 text-left">Produto</th>
            <th class="px-4 py-3 text-left">Tipo</th>
            <th class="px-4 py-3 text-right">Quantidade</th>
            <th class="px-4 py-3 text-right">Custo Unit.</th>
            <th class="px-4 py-3 text-left">Referencia</th>
            <th class="px-4 py-3 text-left">Usuario</th>
            <th class="px-4 py-3 text-left">Data</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="m in movements" :key="m.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ m.product?.name }}</td>
            <td class="px-4 py-3"><span class="badge" :class="{'badge-green': m.type==='entrada', 'badge-red': m.type==='saida', 'badge-yellow': m.type==='ajuste'}">{{ m.type }}</span></td>
            <td class="px-4 py-3 text-right">{{ m.quantity }}</td>
            <td class="px-4 py-3 text-right">{{ currency(m.unit_cost) }}</td>
            <td class="px-4 py-3 text-gray-500">{{ m.reference_type || '-' }}</td>
            <td class="px-4 py-3">{{ m.user?.name }}</td>
            <td class="px-4 py-3 text-gray-500">{{ formatDate(m.created_at) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const movements = ref([]);

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }
function formatDate(d) { return d ? new Date(d).toLocaleDateString('pt-BR') : '-'; }

async function load() { const { data } = await api.get('/stock/movements'); movements.value = data.data; }
async function recalculateAbc() { await api.post('/stock/recalculate-abc'); alert('Curva ABC recalculada!'); }

onMounted(load);
</script>
