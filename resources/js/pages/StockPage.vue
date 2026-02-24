<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Estoque</h1>
        <p class="page-subtitle">Movimentacoes e controle de inventario</p>
      </div>
      <div class="flex gap-3">
        <button @click="openEntryModal" class="btn-success">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Nova Entrada
        </button>
        <button @click="recalculateAbc" :disabled="recalculating" class="btn-secondary">
          <svg :class="['w-4 h-4', recalculating ? 'animate-spin' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" />
          </svg>
          Recalcular ABC
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Produto</th>
            <th>Tipo</th>
            <th class="text-right">Quantidade</th>
            <th class="text-right">Custo Unit.</th>
            <th>Referencia</th>
            <th>Usuario</th>
            <th>Data</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="m in movements" :key="m.id">
            <td class="font-medium text-slate-800">{{ m.product?.name }}</td>
            <td>
              <span :class="typeClass(m.type)">
                <svg v-if="m.type === 'entrada'" class="w-3 h-3 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18" /></svg>
                <svg v-else-if="m.type === 'saida'" class="w-3 h-3 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" /></svg>
                {{ m.type }}
              </span>
            </td>
            <td class="text-right font-medium">{{ m.quantity }}</td>
            <td class="text-right text-slate-500">{{ currency(m.unit_cost) }}</td>
            <td class="text-slate-400 text-xs">{{ m.reference_type || '-' }}</td>
            <td class="text-slate-500">{{ m.user?.name || '-' }}</td>
            <td class="text-slate-400">{{ formatDate(m.created_at) }}</td>
          </tr>
        </tbody>
      </table>
      <div v-if="!movements.length" class="py-12 text-center text-slate-400">
        <svg class="w-12 h-12 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0L12 17.25 6.429 14.25m11.142 0l4.179 2.25L12 21.75l-9.75-5.25 4.179-2.25" />
        </svg>
        <p class="text-sm">Nenhuma movimentacao encontrada</p>
      </div>
    </div>

    <!-- Entry Modal -->
    <teleport to="body">
      <div v-if="showEntry" class="modal-overlay" @click.self="showEntry = false">
        <div class="modal-content max-w-md p-6" @click.stop>
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-900">Nova Entrada de Estoque</h3>
            <button @click="showEntry = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <form @submit.prevent="saveEntry" class="space-y-4">
            <div>
              <label class="input-label">Produto (ID)</label>
              <input v-model.number="entryForm.product_id" type="number" required class="input-field" placeholder="ID do produto" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="input-label">Quantidade</label>
                <input v-model.number="entryForm.quantity" type="number" step="0.001" min="0.001" required class="input-field" />
              </div>
              <div>
                <label class="input-label">Custo Unitario</label>
                <input v-model.number="entryForm.unit_cost" type="number" step="0.01" min="0" required class="input-field" />
              </div>
            </div>
            <div>
              <label class="input-label">Observacao</label>
              <input v-model="entryForm.notes" type="text" class="input-field" placeholder="Nota fiscal, pedido, etc." />
            </div>
            <div class="flex gap-3 pt-2">
              <button type="button" @click="showEntry = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="savingEntry" class="btn-success flex-1">{{ savingEntry ? 'Salvando...' : 'Registrar Entrada' }}</button>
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

const movements = ref([]);
const recalculating = ref(false);
const showEntry = ref(false);
const savingEntry = ref(false);
const entryForm = ref({ product_id: null, quantity: 1, unit_cost: 0, notes: '' });

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }
function formatDate(d) { return d ? new Date(d).toLocaleDateString('pt-BR') : '-'; }
function typeClass(type) {
    return { entrada: 'badge-green', saida: 'badge-red', ajuste: 'badge-yellow' }[type] || 'badge-gray';
}

function openEntryModal() {
    entryForm.value = { product_id: null, quantity: 1, unit_cost: 0, notes: '' };
    showEntry.value = true;
}

async function saveEntry() {
    savingEntry.value = true;
    try {
        await api.post('/stock/entry', entryForm.value);
        showEntry.value = false;
        await load();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao registrar entrada.');
    } finally {
        savingEntry.value = false;
    }
}

async function load() {
    try {
        const { data } = await api.get('/stock/movements');
        movements.value = data.data;
    } catch {
        movements.value = [];
    }
}

async function recalculateAbc() {
    recalculating.value = true;
    try {
        await api.post('/stock/recalculate-abc');
    } catch {
        // silent
    } finally {
        recalculating.value = false;
    }
}

onMounted(load);
</script>
