<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Fornecedores</h1>
        <p class="page-subtitle">{{ suppliers.length }} fornecedor(es)</p>
      </div>
      <button @click="openModal()" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Novo Fornecedor
      </button>
    </div>

    <!-- Search -->
    <div class="relative">
      <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
      </div>
      <input v-model="search" @input="debounce" type="text" class="input-field pl-11" placeholder="Buscar fornecedores..." />
    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>CNPJ</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Cidade/UF</th>
            <th class="text-center">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="s in suppliers" :key="s.id">
            <td>
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center text-xs font-semibold text-amber-600">
                  {{ (s.name || '').substring(0,2).toUpperCase() }}
                </div>
                <span class="font-medium text-slate-800">{{ s.name }}</span>
              </div>
            </td>
            <td class="font-mono text-xs text-slate-500">{{ s.cnpj || '-' }}</td>
            <td class="text-slate-500">{{ s.email || '-' }}</td>
            <td class="text-slate-500">{{ s.phone || '-' }}</td>
            <td class="text-slate-500">{{ s.city || '-' }}/{{ s.state || '-' }}</td>
            <td class="text-center">
              <button @click="openModal(s)" class="p-1.5 rounded-lg text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="!suppliers.length" class="py-12 text-center text-slate-400">
        <svg class="w-12 h-12 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
        </svg>
        <p class="text-sm">Nenhum fornecedor encontrado</p>
      </div>
    </div>

    <!-- Modal -->
    <teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal-content max-w-lg p-6" @click.stop>
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-900">{{ editing ? 'Editar Fornecedor' : 'Novo Fornecedor' }}</h3>
            <button @click="showModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <form @submit.prevent="save" class="space-y-4">
            <div>
              <label class="input-label">Nome / Razao Social</label>
              <input v-model="form.name" type="text" required class="input-field" placeholder="Nome do fornecedor" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="input-label">CNPJ</label>
                <input v-model="form.cnpj" type="text" class="input-field" placeholder="00.000.000/0001-00" />
              </div>
              <div>
                <label class="input-label">Telefone</label>
                <input v-model="form.phone" type="text" class="input-field" placeholder="(00) 0000-0000" />
              </div>
            </div>
            <div>
              <label class="input-label">Email</label>
              <input v-model="form.email" type="email" class="input-field" placeholder="contato@fornecedor.com" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="input-label">Cidade</label>
                <input v-model="form.city" type="text" class="input-field" placeholder="Cidade" />
              </div>
              <div>
                <label class="input-label">UF</label>
                <input v-model="form.state" type="text" maxlength="2" class="input-field" placeholder="SP" />
              </div>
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

const suppliers = ref([]);
const search = ref('');
const showModal = ref(false);
const editing = ref(null);
const saving = ref(false);
let t = null;

const emptyForm = { name: '', cnpj: '', email: '', phone: '', city: '', state: '' };
const form = ref({ ...emptyForm });

function debounce() { clearTimeout(t); t = setTimeout(load, 300); }

function openModal(supplier = null) {
    if (supplier) {
        editing.value = supplier.id;
        form.value = { name: supplier.name, cnpj: supplier.cnpj || '', email: supplier.email || '', phone: supplier.phone || '', city: supplier.city || '', state: supplier.state || '' };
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
            await api.put(`/suppliers/${editing.value}`, form.value);
        } else {
            await api.post('/suppliers', form.value);
        }
        showModal.value = false;
        await load();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao salvar fornecedor.');
    } finally {
        saving.value = false;
    }
}

async function load() {
    try {
        const { data } = await api.get('/suppliers', { params: { search: search.value } });
        suppliers.value = data.data;
    } catch {
        suppliers.value = [];
    }
}

onMounted(load);
</script>
