<template>
  <div class="space-y-6">
    <!-- Page Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Visao geral do seu negocio</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 bg-white rounded-xl border border-slate-200 px-3 py-2">
          <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
          </svg>
          <input v-model="startDate" type="date" class="text-sm text-slate-700 bg-transparent border-0 focus:ring-0 p-0 w-32" />
          <span class="text-slate-300">-</span>
          <input v-model="endDate" type="date" class="text-sm text-slate-700 bg-transparent border-0 focus:ring-0 p-0 w-32" />
        </div>
        <button @click="loadData" class="btn-primary">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" />
          </svg>
          Atualizar
        </button>
      </div>
    </div>

    <!-- KPIs -->
    <KpiCards :data="store.kpis" />

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <DreCard :data="store.dre" />
      <CashFlowChart :data="store.cashFlow" />
    </div>

    <!-- Low Stock Alerts -->
    <div v-if="store.lowStockAlerts.length" class="card border-l-4 border-l-red-400">
      <div class="flex items-center gap-3 mb-4">
        <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center">
          <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
          </svg>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-slate-800">Alertas de Estoque Baixo</h3>
          <p class="text-xs text-slate-400">{{ store.lowStockAlerts.length }} produto(s) abaixo do minimo</p>
        </div>
      </div>
      <div class="space-y-2">
        <div
          v-for="product in store.lowStockAlerts"
          :key="product.id"
          class="flex items-center justify-between text-sm p-3 bg-red-50/50 rounded-xl border border-red-100"
        >
          <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center">
              <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
              </svg>
            </div>
            <div>
              <p class="font-medium text-slate-700">{{ product.name }}</p>
              <p class="text-xs text-slate-400">{{ product.sku }}</p>
            </div>
          </div>
          <span class="badge-red">
            {{ product.current_stock }} / {{ product.min_stock }} {{ product.unit }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useDashboardStore } from '@/stores/dashboard';
import KpiCards from '@/components/Dashboard/KpiCards.vue';
import DreCard from '@/components/Dashboard/DreCard.vue';
import CashFlowChart from '@/components/Dashboard/CashFlowChart.vue';

const store = useDashboardStore();

const today = new Date();
const startDate = ref(new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0]);
const endDate = ref(today.toISOString().split('T')[0]);

async function loadData() {
    await Promise.all([
        store.fetchDashboard(startDate.value, endDate.value),
        store.fetchDre(startDate.value, endDate.value),
        store.fetchCashFlow(startDate.value, endDate.value),
    ]);
}

onMounted(loadData);
</script>
