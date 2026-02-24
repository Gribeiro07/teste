<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Produtos</h1>
        <p class="page-subtitle">{{ products.length }} produto(s) encontrado(s)</p>
      </div>
      <button @click="openModal()" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Novo Produto
      </button>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3">
      <div class="relative flex-1">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
          <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
          </svg>
        </div>
        <input v-model="search" @input="debounceSearch" type="text" class="input-field pl-11" placeholder="Buscar produtos..." />
      </div>
      <select v-model="abc" @change="load" class="input-field w-auto sm:w-36">
        <option value="">Curva ABC</option>
        <option value="A">Curva A</option>
        <option value="B">Curva B</option>
        <option value="C">Curva C</option>
      </select>
    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>SKU</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th class="text-right">Custo</th>
            <th class="text-right">Venda</th>
            <th class="text-right">Margem</th>
            <th class="text-right">Estoque</th>
            <th class="text-center">ABC</th>
            <th class="text-center">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products" :key="p.id">
            <td class="font-mono text-xs text-slate-500">{{ p.sku }}</td>
            <td class="font-medium text-slate-800">{{ p.name }}</td>
            <td class="text-slate-500">{{ p.category?.name || '-' }}</td>
            <td class="text-right text-slate-500">{{ currency(p.cost_price) }}</td>
            <td class="text-right font-semibold text-slate-800">{{ currency(p.sale_price) }}</td>
            <td class="text-right">
              <span :class="p.profit_margin >= 50 ? 'text-emerald-600' : p.profit_margin >= 20 ? 'text-amber-600' : 'text-red-600'" class="font-medium">{{ p.profit_margin }}%</span>
            </td>
            <td class="text-right">
              <span :class="p.current_stock <= p.min_stock ? 'text-red-600 font-bold' : 'text-slate-700'">{{ p.current_stock }}</span>
            </td>
            <td class="text-center">
              <span :class="{'badge-green': p.abc_classification==='A', 'badge-yellow': p.abc_classification==='B', 'badge-gray': p.abc_classification==='C'}">{{ p.abc_classification }}</span>
            </td>
            <td class="text-center">
              <button @click="openModal(p)" class="p-1.5 rounded-lg text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="!products.length" class="py-12 text-center text-slate-400">
        <svg class="w-12 h-12 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
        </svg>
        <p class="text-sm">Nenhum produto encontrado</p>
      </div>
    </div>

    <!-- Modal -->
    <teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal-content max-w-lg p-6" @click.stop>
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-900">{{ editing ? 'Editar Produto' : 'Novo Produto' }}</h3>
            <button @click="showModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <form @submit.prevent="save" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div class="col-span-2">
                <label class="input-label">Nome</label>
                <input v-model="form.name" type="text" required class="input-field" placeholder="Nome do produto" />
              </div>
              <div>
                <label class="input-label">SKU</label>
                <input v-model="form.sku" type="text" required class="input-field" placeholder="SKU-001" />
              </div>
              <div>
                <label class="input-label">Unidade</label>
                <select v-model="form.unit" class="input-field">
                  <option value="un">Unidade</option>
                  <option value="kg">Quilograma</option>
                  <option value="lt">Litro</option>
                  <option value="m">Metro</option>
                </select>
              </div>
              <div>
                <label class="input-label">Preco de Custo</label>
                <input v-model.number="form.cost_price" type="number" step="0.01" min="0" required class="input-field" />
              </div>
              <div>
                <label class="input-label">Preco de Venda</label>
                <input v-model.number="form.sale_price" type="number" step="0.01" min="0" required class="input-field" />
              </div>
              <div>
                <label class="input-label">Estoque Atual</label>
                <input v-model.number="form.current_stock" type="number" step="0.001" min="0" class="input-field" />
              </div>
              <div>
                <label class="input-label">Estoque Minimo</label>
                <input v-model.number="form.min_stock" type="number" step="0.001" min="0" class="input-field" />
              </div>
            </div>
            <div class="flex gap-3 pt-2">
              <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="saving" class="btn-primary flex-1">
                {{ saving ? 'Salvando...' : 'Salvar' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </teleport>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const products = ref([]);
const search = ref('');
const abc = ref('');
const showModal = ref(false);
const editing = ref(null);
const saving = ref(false);
let timeout = null;

const emptyForm = { name: '', sku: '', unit: 'un', cost_price: 0, sale_price: 0, current_stock: 0, min_stock: 0 };
const form = ref({ ...emptyForm });

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }
function debounceSearch() { clearTimeout(timeout); timeout = setTimeout(load, 300); }

function openModal(product = null) {
    if (product) {
        editing.value = product.id;
        form.value = { name: product.name, sku: product.sku, unit: product.unit || 'un', cost_price: product.cost_price, sale_price: product.sale_price, current_stock: product.current_stock, min_stock: product.min_stock };
    } else {
        editing.value = null;
        form.value = { ...emptyForm };
    }
    showModal.value = true;
}

async function save() {
    saving.value = true;
    try {
        if (editing.value) {
            await api.put(`/products/${editing.value}`, form.value);
        } else {
            await api.post('/products', form.value);
        }
        showModal.value = false;
        await load();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao salvar produto.');
    } finally {
        saving.value = false;
    }
}

async function load() {
    try {
        const { data } = await api.get('/products', { params: { search: search.value, abc: abc.value, per_page: 50 } });
        products.value = data.data;
    } catch {
        products.value = [];
    }
}

onMounted(load);
</script>
