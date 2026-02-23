<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Produtos</h1>
      <button class="btn-primary">Novo Produto</button>
    </div>

    <div class="flex gap-3">
      <input v-model="search" @input="debounceSearch" type="text" class="input-field flex-1" placeholder="Buscar produtos..." />
      <select v-model="abc" @change="load" class="input-field w-32">
        <option value="">Curva ABC</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
      </select>
    </div>

    <div class="table-container">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="px-4 py-3 text-left">SKU</th>
            <th class="px-4 py-3 text-left">Nome</th>
            <th class="px-4 py-3 text-left">Categoria</th>
            <th class="px-4 py-3 text-right">Custo</th>
            <th class="px-4 py-3 text-right">Venda</th>
            <th class="px-4 py-3 text-right">Margem</th>
            <th class="px-4 py-3 text-right">Estoque</th>
            <th class="px-4 py-3 text-center">ABC</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products" :key="p.id" class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-mono text-xs">{{ p.sku }}</td>
            <td class="px-4 py-3">{{ p.name }}</td>
            <td class="px-4 py-3 text-gray-500">{{ p.category?.name || '-' }}</td>
            <td class="px-4 py-3 text-right">{{ currency(p.cost_price) }}</td>
            <td class="px-4 py-3 text-right font-medium">{{ currency(p.sale_price) }}</td>
            <td class="px-4 py-3 text-right" :class="p.profit_margin >= 50 ? 'text-green-600' : 'text-red-600'">{{ p.profit_margin }}%</td>
            <td class="px-4 py-3 text-right" :class="p.current_stock <= p.min_stock ? 'text-red-600 font-bold' : ''">{{ p.current_stock }}</td>
            <td class="px-4 py-3 text-center"><span class="badge" :class="{'badge-green': p.abc_classification==='A', 'badge-yellow': p.abc_classification==='B', 'badge-gray': p.abc_classification==='C'}">{{ p.abc_classification }}</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const products = ref([]);
const search = ref('');
const abc = ref('');
let timeout = null;

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }
function debounceSearch() { clearTimeout(timeout); timeout = setTimeout(load, 300); }

async function load() {
    const { data } = await api.get('/products', { params: { search: search.value, abc: abc.value, per_page: 20 } });
    products.value = data.data;
}

onMounted(load);
</script>
