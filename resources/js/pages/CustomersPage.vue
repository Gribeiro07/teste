<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Clientes</h1>
        <p class="page-subtitle">{{ customers.length }} cliente(s)</p>
      </div>
      <button @click="openModal()" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Novo Cliente
      </button>
    </div>

    <!-- Search -->
    <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
      <input v-model="search" @input="debounce" type="text" class="input-field pl-11" placeholder="Buscar clientes por nome, CPF/CNPJ ou email..." />
    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>CPF/CNPJ</th>
            <th>Email</th>
            <th>Telefone</th>
            <th class="text-right">Pontos Fidelidade</th>
            <th class="text-center">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in customers" :key="c.id">
            <td>
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center text-xs font-semibold text-primary-600">
                  {{ (c.name || '').substring(0,2).toUpperCase() }}
                </div>
                <span class="font-medium text-slate-800">{{ c.name }}</span>
              </div>
            </td>
            <td class="font-mono text-xs text-slate-500">{{ c.cpf_cnpj || '-' }}</td>
            <td class="text-slate-500">{{ c.email || '-' }}</td>
            <td class="text-slate-500">{{ c.phone || '-' }}</td>
            <td class="text-right">
              <span class="badge-purple">{{ c.loyalty_points }} pts</span>
            </td>
            <td class="text-center">
              <button @click="openModal(c)" class="p-1.5 rounded-lg text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="!customers.length" class="py-12 text-center text-slate-400">
        <svg class="w-12 h-12 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
        </svg>
        <p class="text-sm">Nenhum cliente encontrado</p>
      </div>
    </div>

    <!-- Modal -->
    <teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal-content max-w-lg p-6" @click.stop>
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-900">{{ editing ? 'Editar Cliente' : 'Novo Cliente' }}</h3>
            <button @click="showModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <form @submit.prevent="save" class="space-y-4">
            <div>
              <label class="input-label">Nome</label>
              <input v-model="form.name" type="text" required class="input-field" placeholder="Nome completo" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="input-label">CPF/CNPJ</label>
                <input v-model="form.cpf_cnpj" type="text" class="input-field" placeholder="000.000.000-00" />
              </div>
              <div>
                <label class="input-label">Telefone</label>
                <input v-model="form.phone" type="text" class="input-field" placeholder="(00) 00000-0000" />
              </div>
            </div>
            <div>
              <label class="input-label">Email</label>
              <input v-model="form.email" type="email" class="input-field" placeholder="email@exemplo.com" />
            </div>
            <div>
              <label class="input-label">Endereco</label>
              <input v-model="form.address" type="text" class="input-field" placeholder="Rua, numero, bairro" />
            </div>
            <div class="flex gap-3 pt-2">
              <button type="button" @click="showModal = false" class="btn-secondary flex-1">Cancelar</button>
              <button type="submit" :disabled="saving" class="btn-primary flex-1">{{ saving ? 'Salvando...' : 'Salvar' }}</button>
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

const customers = ref([]);
const search = ref('');
const showModal = ref(false);
const editing = ref(null);
const saving = ref(false);
let t = null;

const emptyForm = { name: '', cpf_cnpj: '', email: '', phone: '', address: '' };
const form = ref({ ...emptyForm });

function debounce() { clearTimeout(t); t = setTimeout(load, 300); }

function openModal(customer = null) {
    if (customer) {
        editing.value = customer.id;
        form.value = { name: customer.name, cpf_cnpj: customer.cpf_cnpj || '', email: customer.email || '', phone: customer.phone || '', address: customer.address || '' };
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
            await api.put(`/customers/${editing.value}`, form.value);
        } else {
            await api.post('/customers', form.value);
        }
        showModal.value = false;
        await load();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao salvar cliente.');
    } finally {
        saving.value = false;
    }
}

async function load() {
    try {
        const { data } = await api.get('/customers', { params: { search: search.value } });
        customers.value = data.data;
    } catch {
        customers.value = [];
    }
}

onMounted(load);
</script>
