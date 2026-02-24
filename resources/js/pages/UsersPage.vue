<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Usuarios e RH</h1>
        <p class="page-subtitle">Gerenciamento de usuarios e permissoes</p>
      </div>
      <button @click="openModal()" class="btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
        </svg>
        Novo Usuario
      </button>
    </div>

    <!-- Table -->
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Usuario</th>
            <th>Email</th>
            <th class="text-center">Perfil</th>
            <th class="text-right">Comissao</th>
            <th class="text-center">Status</th>
            <th class="text-center">Acoes</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="u in users" :key="u.id">
            <td>
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center text-sm font-semibold text-white" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                  {{ (u.name || '').split(' ').map(n => n[0]).join('').substring(0,2).toUpperCase() }}
                </div>
                <span class="font-medium text-slate-800">{{ u.name }}</span>
              </div>
            </td>
            <td class="text-slate-500">{{ u.email }}</td>
            <td class="text-center">
              <span :class="roleClass(u.role)">{{ roleLabel(u.role) }}</span>
            </td>
            <td class="text-right font-medium text-slate-700">{{ u.commission_rate }}%</td>
            <td class="text-center">
              <span :class="u.active ? 'badge-green' : 'badge-red'">{{ u.active ? 'Ativo' : 'Inativo' }}</span>
            </td>
            <td class="text-center">
              <button @click="openModal(u)" class="p-1.5 rounded-lg text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="!users.length" class="py-12 text-center text-slate-400">
        <svg class="w-12 h-12 mx-auto mb-2 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
        </svg>
        <p class="text-sm">Nenhum usuario cadastrado</p>
      </div>
    </div>

    <!-- Modal -->
    <teleport to="body">
      <div v-if="showModal" class="modal-overlay" @click.self="showModal = false">
        <div class="modal-content max-w-lg p-6" @click.stop>
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-900">{{ editing ? 'Editar Usuario' : 'Novo Usuario' }}</h3>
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
            <div>
              <label class="input-label">Email</label>
              <input v-model="form.email" type="email" required class="input-field" placeholder="email@exemplo.com" />
            </div>
            <div v-if="!editing">
              <label class="input-label">Senha</label>
              <input v-model="form.password" type="password" required class="input-field" placeholder="Senha de acesso" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="input-label">Perfil</label>
                <select v-model="form.role" required class="input-field">
                  <option value="admin">Administrador</option>
                  <option value="gerente">Gerente</option>
                  <option value="caixa">Caixa</option>
                  <option value="estoquista">Estoquista</option>
                </select>
              </div>
              <div>
                <label class="input-label">Comissao (%)</label>
                <input v-model.number="form.commission_rate" type="number" step="0.01" min="0" max="100" class="input-field" />
              </div>
            </div>
            <div class="flex items-center gap-3">
              <label class="relative inline-flex items-center cursor-pointer">
                <input v-model="form.active" type="checkbox" class="sr-only peer" />
                <div class="w-10 h-5 bg-slate-200 peer-focus:ring-2 peer-focus:ring-primary-100 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary-600"></div>
              </label>
              <span class="text-sm text-slate-700">Usuario ativo</span>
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

const users = ref([]);
const showModal = ref(false);
const editing = ref(null);
const saving = ref(false);

const emptyForm = { name: '', email: '', password: '', role: 'caixa', commission_rate: 0, active: true };
const form = ref({ ...emptyForm });

const roleLabels = { admin: 'Admin', gerente: 'Gerente', caixa: 'Caixa', estoquista: 'Estoquista' };
function roleLabel(role) { return roleLabels[role] || role; }
function roleClass(role) {
    return { admin: 'badge-purple', gerente: 'badge-blue', caixa: 'badge-green', estoquista: 'badge-yellow' }[role] || 'badge-gray';
}

function openModal(user = null) {
    if (user) {
        editing.value = user.id;
        form.value = { name: user.name, email: user.email, password: '', role: user.role, commission_rate: user.commission_rate, active: user.active };
    } else {
        editing.value = null;
        form.value = { ...emptyForm };
    }
    showModal.value = true;
}

async function save() {
    saving.value = true;
    try {
        const payload = { ...form.value };
        if (editing.value && !payload.password) delete payload.password;
        if (editing.value) {
            await api.put(`/users/${editing.value}`, payload);
        } else {
            await api.post('/users', payload);
        }
        showModal.value = false;
        await load();
    } catch (err) {
        alert(err.response?.data?.message || 'Erro ao salvar usuario.');
    } finally {
        saving.value = false;
    }
}

async function load() {
    try {
        const { data } = await api.get('/users');
        users.value = data.data;
    } catch {
        users.value = [];
    }
}

onMounted(load);
</script>
