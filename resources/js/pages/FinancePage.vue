<template>
  <div class="space-y-6">
    <h1 class="text-2xl font-bold">Financeiro</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="card">
        <h2 class="font-bold text-red-600 mb-4">Contas a Pagar</h2>
        <div class="space-y-2">
          <div v-for="a in payable" :key="a.id" class="flex justify-between items-center text-sm border-b pb-2">
            <div>
              <p class="font-medium">{{ a.description }}</p>
              <p class="text-xs text-gray-500">Venc: {{ formatDate(a.due_date) }}</p>
            </div>
            <div class="text-right">
              <p class="font-medium">{{ currency(a.amount) }}</p>
              <span class="badge" :class="statusClass(a.status)">{{ a.status }}</span>
            </div>
          </div>
          <p v-if="!payable.length" class="text-sm text-gray-400">Nenhuma conta a pagar.</p>
        </div>
      </div>

      <div class="card">
        <h2 class="font-bold text-green-600 mb-4">Contas a Receber</h2>
        <div class="space-y-2">
          <div v-for="a in receivable" :key="a.id" class="flex justify-between items-center text-sm border-b pb-2">
            <div>
              <p class="font-medium">{{ a.description }}</p>
              <p class="text-xs text-gray-500">Venc: {{ formatDate(a.due_date) }}</p>
            </div>
            <div class="text-right">
              <p class="font-medium">{{ currency(a.amount) }}</p>
              <span class="badge" :class="statusClass(a.status)">{{ a.status }}</span>
            </div>
          </div>
          <p v-if="!receivable.length" class="text-sm text-gray-400">Nenhuma conta a receber.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/composables/useApi';

const payable = ref([]);
const receivable = ref([]);

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }
function formatDate(d) { return d ? new Date(d).toLocaleDateString('pt-BR') : '-'; }
function statusClass(s) { return { pendente: 'badge-yellow', pago: 'badge-green', recebido: 'badge-green', vencido: 'badge-red', cancelado: 'badge-gray' }[s] || 'badge-gray'; }

async function load() {
    const [p, r] = await Promise.all([api.get('/finance/payable'), api.get('/finance/receivable')]);
    payable.value = p.data.data;
    receivable.value = r.data.data;
}
onMounted(load);
</script>
