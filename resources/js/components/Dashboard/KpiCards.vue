<template>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
    <div
      v-for="(kpi, index) in kpis"
      :key="kpi.label"
      class="kpi-card"
      :style="{ animationDelay: `${index * 50}ms` }"
    >
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">{{ kpi.label }}</span>
        <div :class="['w-8 h-8 rounded-lg flex items-center justify-center shrink-0', kpi.bgClass]">
          <div class="w-4 h-4" :class="kpi.iconClass" v-html="kpi.icon"></div>
        </div>
      </div>
      <span class="text-xl font-bold tracking-tight" :class="kpi.colorClass">{{ kpi.formatted }}</span>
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
        {
            label: 'Faturamento',
            formatted: formatCurrency(props.data.faturamento),
            colorClass: 'text-slate-900',
            bgClass: 'bg-primary-50',
            iconClass: 'text-primary-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" /></svg>',
        },
        {
            label: 'Lucro Bruto',
            formatted: formatCurrency(props.data.lucro_bruto),
            colorClass: props.data.lucro_bruto >= 0 ? 'text-emerald-600' : 'text-red-600',
            bgClass: props.data.lucro_bruto >= 0 ? 'bg-emerald-50' : 'bg-red-50',
            iconClass: props.data.lucro_bruto >= 0 ? 'text-emerald-600' : 'text-red-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>',
        },
        {
            label: 'EBITDA',
            formatted: formatCurrency(props.data.ebitda),
            colorClass: props.data.ebitda >= 0 ? 'text-emerald-600' : 'text-red-600',
            bgClass: props.data.ebitda >= 0 ? 'bg-emerald-50' : 'bg-red-50',
            iconClass: props.data.ebitda >= 0 ? 'text-emerald-600' : 'text-red-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        },
        {
            label: 'Ticket Medio',
            formatted: formatCurrency(props.data.ticket_medio),
            colorClass: 'text-slate-900',
            bgClass: 'bg-blue-50',
            iconClass: 'text-blue-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" /></svg>',
        },
        {
            label: 'Margem Bruta',
            formatted: formatPercent(props.data.margem_bruta),
            colorClass: 'text-primary-600',
            bgClass: 'bg-purple-50',
            iconClass: 'text-purple-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" /></svg>',
        },
        {
            label: 'Margem EBITDA',
            formatted: formatPercent(props.data.margem_ebitda),
            colorClass: 'text-primary-600',
            bgClass: 'bg-indigo-50',
            iconClass: 'text-indigo-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" /></svg>',
        },
        {
            label: 'Resultado Liq.',
            formatted: formatCurrency(props.data.resultado_liquido),
            colorClass: props.data.resultado_liquido >= 0 ? 'text-emerald-600' : 'text-red-600',
            bgClass: props.data.resultado_liquido >= 0 ? 'bg-emerald-50' : 'bg-red-50',
            iconClass: props.data.resultado_liquido >= 0 ? 'text-emerald-600' : 'text-red-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>',
        },
        {
            label: 'Total Vendas',
            formatted: String(props.data.total_vendas || 0),
            colorClass: 'text-slate-900',
            bgClass: 'bg-amber-50',
            iconClass: 'text-amber-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" /></svg>',
        },
        {
            label: 'Inadimplencia',
            formatted: formatCurrency(props.data.inadimplencia),
            colorClass: props.data.inadimplencia > 0 ? 'text-red-600' : 'text-emerald-600',
            bgClass: props.data.inadimplencia > 0 ? 'bg-red-50' : 'bg-emerald-50',
            iconClass: props.data.inadimplencia > 0 ? 'text-red-600' : 'text-emerald-600',
            icon: '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>',
        },
    ];
});
</script>

<style scoped>
.kpi-card { animation: slideUp 0.4s ease-out both; }
@keyframes slideUp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
