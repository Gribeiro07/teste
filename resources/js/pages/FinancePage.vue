<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Financeiro</h1>
        <p class="page-subtitle">Contas a pagar e receber</p>
      </div>
      <div class="flex gap-3">
        <button @click="openModal('payable')" class="btn-danger">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Conta a Pagar
        </button>
        <button @click="openModal('receivable')" class="btn-success">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Conta a Receber
        </button>
      </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Payable -->
      <div class="card border-t-4 border-t-red-400">
        <div class="flex items-center gap-3 mb-5">
          <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center">
            <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
            </svg>
          </div>
          <div>
            <h2 class="font-semibold text-slate-800">Contas a Pagar</h2>
            <p class="text-xs text-slate-400">{{ payable.length }} registro(s)</p>
          </div>
        </div>
        <div class="space-y-2">
          <div
            v-for="a in payable"
            :key="a.id"
            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-red-50/50 transition-colors"
          >
            <div class="flex-1 min-w-0">
              <p class="font-medium text-sm text-slate-800 truncate">{{ a.description }}</p>
              <p class="text-xs text-slate-400 mt-0.5">
                <svg class="w-3 h-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                Venc: {{ formatDate(a.due_date) }}
              </p>
            </div>
            <div class="text-right ml-3 shrink-0">
              <p class="font-semibold text-sm text-slate-800">{{ currency(a.amount) }}</p>
              <span :class="statusClass(a.status)" class="mt-1 inline-block">{{ statusLabel(a.status) }}</span>
            </div>
          </div>
          <div v-if="!payable.length" class="py-8 text-center text-slate-400">
            <svg class="w-10 h-10 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm">Nenhuma conta a pagar</p>
          </div>
        </div>
      </div>

      <!-- Receivable -->
      <div class="card border-t-4 border-t-emerald-400">
        <div class="flex items-center gap-3 mb-5">
          <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
            </svg>
          </div>
          <div>
            <h2 class="font-semibold text-slate-800">Contas a Receber</h2>
            <p class="text-xs text-slate-400">{{ receivable.length }} registro(s)</p>
          </div>
        </div>
        <div class="space-y-2">
          <div
            v-for="a in receivable"
            :key="a.id"
            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-emerald-50/50 transition-colors"
          >
            <div class="flex-1 min-w-0">
              <p class="font-medium text-sm text-slate-800 truncate">{{ a.description }}</p>
              <p class="text-xs text-slate-400 mt-0.5">
                <svg class="w-3 h-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                Venc: {{ formatDate(a.due_date) }}
              </p>
            </div>
            <div class="text-right ml-3 shrink-0">
              <p class="font-semibold text-sm text-slate-800">{{ currency(a.amount) }}</p>
              <span :class="statusClass(a.status)" class="mt-1 inline-block">{{ statusLabel(a.status) }}</span>
            </div>
          </div>
          <div v-if="!receivable.length" class="py-8 text-center text-slate-400">
            <svg class="w-10 h-10 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm">Nenhuma conta a receber</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal-content max-w-md p-6" @click.stop>
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-900">{{ modalType === 'payable' ? 'Nova Conta a Pagar' : 'Nova Conta a Receber' }}</h3>
            <button @click="showModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <form @submit.prevent="saveAccount" class="space-y-4">
            <div>
              <label class="input-label">Descricao</label>
              <input v-model="accountForm.description" type="text" required class="input-field" placeholder="Descricao da conta" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="input-label">Valor</label>
                <input v-model.number="accountForm.amount" type="number" step="0.01" min="0.01" required class="input-field" />
              </div>
              <div>
                <label class="input-label">Vencimento</label>
                <input v-model="accountForm.due_date" type="date" required class="input-field" />
              </div>
            </div>
            <div>
              <label class="input-label">Categoria</label>
              <input v-model="accountForm.category" type="text" class="input-field" placeholder="Ex: Aluguel, Fornecedor..." />
            </div>
            <div class="flex gap-3 pt-2">
              <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="saving" :class="modalType === 'payable' ? 'btn-danger' : 'btn-success'" class="flex-1">{{ saving ? 'Salvando...' : 'Salvar' }}</button>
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

const payable = ref([]);
const receivable = ref([]);
const showModal = ref(false);
const modalType = ref('payable');
const saving = ref(false);
const accountForm = ref({ description: '', amount: 0, due_date: '', category: '' });

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }
function formatDate(d) { return d ? new Date(d).toLocaleDateString('pt-BR') : '-'; }

const statusLabels = { pendente: 'Pendente', pago: 'Pago', recebido: 'Recebido', vencido: 'Vencido', cancelado: 'Cancelado' };
function statusLabel(s) { return statusLabels[s] || s; }
function statusClass(s) { return { pendente: 'badge-yellow', pago: 'badge-green', recebido: 'badge-green', vencido: 'badge-red', cancelado: 'badge-gray' }[s] || 'badge-gray'; }

function openModal(type) {
    modalType.value = type;
    accountForm.value = { description: '', amount: 0, due_date: '', category: '' };
    showModal.value = true;
}

async function saveAccount() {
    saving.value = true;
    try {
        const endpoint = modalType.value === 'payable' ? '/finance/payable' : '/finance/receivable';
        await api.post(endpoint, accountForm.value);
        showModal.value = false;
        await load();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao salvar conta.');
    } finally {
        saving.value = false;
    }
}

async function load() {
    try {
        const [p, r] = await Promise.all([api.get('/finance/payable'), api.get('/finance/receivable')]);
        payable.value = p.data.data;
        receivable.value = r.data.data;
    } catch {
        payable.value = [];
        receivable.value = [];
    }
}

onMounted(load);
</script>
