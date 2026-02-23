<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
      <div class="flex gap-2">
        <input v-model="startDate" type="date" class="input-field w-40" />
        <input v-model="endDate" type="date" class="input-field w-40" />
        <button @click="loadData" class="btn-primary">Atualizar</button>
      </div>
    </div>

    <KpiCards :data="store.kpis" />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <DreCard :data="store.dre" />
      <CashFlowChart :data="store.cashFlow" />
    </div>

    <!-- Alertas de Estoque Baixo -->
    <div v-if="store.lowStockAlerts.length" class="card">
      <h3 class="text-sm font-medium text-red-600 mb-3">Alertas de Estoque Baixo</h3>
      <div class="space-y-2">
        <div
          v-for="product in store.lowStockAlerts"
          :key="product.id"
          class="flex justify-between text-sm p-2 bg-red-50 rounded"
        >
          <span>{{ product.name }} ({{ product.sku }})</span>
          <span class="text-red-600 font-medium">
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
