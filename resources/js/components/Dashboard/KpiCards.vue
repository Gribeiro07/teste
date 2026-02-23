<template>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
    <div v-for="kpi in kpis" :key="kpi.label" class="kpi-card">
      <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ kpi.label }}</span>
      <span class="text-xl font-bold" :class="kpi.colorClass">{{ kpi.formatted }}</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({ data: { type: Object, default: null } });

function formatCurrency(value) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value || 0);
}

function formatPercent(value) {
    return `${(value || 0).toFixed(1)}%`;
}

const kpis = computed(() => {
    if (!props.data) return [];
    return [
        { label: 'Faturamento', formatted: formatCurrency(props.data.faturamento), colorClass: 'text-gray-900' },
        { label: 'Lucro Bruto', formatted: formatCurrency(props.data.lucro_bruto), colorClass: props.data.lucro_bruto >= 0 ? 'text-green-600' : 'text-red-600' },
        { label: 'EBITDA', formatted: formatCurrency(props.data.ebitda), colorClass: props.data.ebitda >= 0 ? 'text-green-600' : 'text-red-600' },
        { label: 'Ticket Medio', formatted: formatCurrency(props.data.ticket_medio), colorClass: 'text-gray-900' },
        { label: 'Margem Bruta', formatted: formatPercent(props.data.margem_bruta), colorClass: 'text-primary-600' },
        { label: 'Margem EBITDA', formatted: formatPercent(props.data.margem_ebitda), colorClass: 'text-primary-600' },
        { label: 'Resultado Liq.', formatted: formatCurrency(props.data.resultado_liquido), colorClass: props.data.resultado_liquido >= 0 ? 'text-green-600' : 'text-red-600' },
        { label: 'Total Vendas', formatted: String(props.data.total_vendas || 0), colorClass: 'text-gray-900' },
        { label: 'Inadimplencia', formatted: formatCurrency(props.data.inadimplencia), colorClass: props.data.inadimplencia > 0 ? 'text-red-600' : 'text-green-600' },
    ];
});
</script>
