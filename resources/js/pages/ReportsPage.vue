<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Relatorios</h1>
        <p class="page-subtitle">Analise detalhada do periodo</p>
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
        <button @click="loadDre" :disabled="loading" class="btn-primary">
          <svg :class="['w-4 h-4', loading ? 'animate-spin' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
          </svg>
          Gerar DRE
        </button>
      </div>
    </div>

    <!-- DRE Report -->
    <div v-if="dre" class="card max-w-3xl animate-fade-in">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center">
          <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z" />
          </svg>
        </div>
        <div>
          <h2 class="text-lg font-bold text-slate-900">DRE - Demonstracao do Resultado</h2>
          <p class="text-sm text-slate-400">Periodo: {{ dre.periodo.inicio }} a {{ dre.periodo.fim }}</p>
        </div>
      </div>

      <div class="overflow-hidden rounded-xl border border-slate-100">
        <table class="w-full text-sm">
          <tbody>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-slate-600">(+) Receita Bruta</td>
              <td class="px-5 py-3 text-right font-medium text-slate-800">{{ currency(dre.receita_bruta) }}</td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-red-500">(-) Deducoes</td>
              <td class="px-5 py-3 text-right text-red-500">{{ currency(dre.deducoes.total) }}</td>
            </tr>
            <tr class="border-b border-slate-100 bg-slate-50">
              <td class="px-5 py-3 font-semibold text-slate-800">(=) Receita Liquida</td>
              <td class="px-5 py-3 text-right font-bold text-slate-800">{{ currency(dre.receita_liquida) }}</td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-red-500">(-) CMV</td>
              <td class="px-5 py-3 text-right text-red-500">{{ currency(dre.cmv) }}</td>
            </tr>
            <tr class="border-b border-slate-100" :class="dre.lucro_bruto >= 0 ? 'bg-emerald-50' : 'bg-red-50'">
              <td class="px-5 py-3 font-semibold" :class="dre.lucro_bruto >= 0 ? 'text-emerald-700' : 'text-red-700'">(=) Lucro Bruto</td>
              <td class="px-5 py-3 text-right font-bold" :class="dre.lucro_bruto >= 0 ? 'text-emerald-700' : 'text-red-700'">{{ currency(dre.lucro_bruto) }} <span class="text-xs font-normal">({{ dre.margem_bruta }}%)</span></td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-red-500 pl-8">Desp. Administrativas</td>
              <td class="px-5 py-3 text-right text-red-500">{{ currency(dre.despesas_operacionais.administrativas) }}</td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-red-500 pl-8">Desp. Vendas (Comissoes)</td>
              <td class="px-5 py-3 text-right text-red-500">{{ currency(dre.despesas_operacionais.vendas) }}</td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-red-500 pl-8">Outras Despesas</td>
              <td class="px-5 py-3 text-right text-red-500">{{ currency(dre.despesas_operacionais.outras) }}</td>
            </tr>
            <tr class="border-b border-slate-100 bg-slate-50">
              <td class="px-5 py-3 font-semibold text-slate-800">(=) EBIT</td>
              <td class="px-5 py-3 text-right font-bold text-slate-800">{{ currency(dre.ebit) }}</td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-slate-600">(+/-) Resultado Financeiro</td>
              <td class="px-5 py-3 text-right font-medium">{{ currency(dre.resultado_financeiro.saldo) }}</td>
            </tr>
            <tr class="border-b border-slate-50">
              <td class="px-5 py-3 text-red-500">(-) IR/CSLL</td>
              <td class="px-5 py-3 text-right text-red-500">{{ currency(dre.ir_csll) }}</td>
            </tr>
            <tr :class="dre.resultado_liquido >= 0 ? 'bg-emerald-50' : 'bg-red-50'">
              <td class="px-5 py-4 font-bold text-base" :class="dre.resultado_liquido >= 0 ? 'text-emerald-700' : 'text-red-700'">(=) Resultado Liquido</td>
              <td class="px-5 py-4 text-right font-bold text-lg" :class="dre.resultado_liquido >= 0 ? 'text-emerald-700' : 'text-red-700'">{{ currency(dre.resultado_liquido) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- EBITDA Summary -->
      <div class="mt-4 grid grid-cols-2 gap-4">
        <div class="bg-primary-50 rounded-xl p-4 text-center">
          <p class="text-xs text-primary-500 font-medium uppercase tracking-wide mb-1">EBITDA</p>
          <p class="text-xl font-bold text-primary-700">{{ currency(dre.ebitda) }}</p>
        </div>
        <div class="bg-primary-50 rounded-xl p-4 text-center">
          <p class="text-xs text-primary-500 font-medium uppercase tracking-wide mb-1">Margem EBITDA</p>
          <p class="text-xl font-bold text-primary-700">{{ dre.margem_ebitda }}%</p>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="card max-w-3xl">
      <div class="py-16 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
        </svg>
        <h3 class="text-lg font-semibold text-slate-700 mb-1">Nenhum relatorio gerado</h3>
        <p class="text-sm text-slate-400">Selecione o periodo e clique em "Gerar DRE" para visualizar o demonstrativo.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import api from '@/composables/useApi';

const today = new Date();
const startDate = ref(new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0]);
const endDate = ref(today.toISOString().split('T')[0]);
const dre = ref(null);
const loading = ref(false);

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }

async function loadDre() {
    loading.value = true;
    try {
        const { data } = await api.get('/reports/dre', { params: { start: startDate.value, end: endDate.value } });
        dre.value = data;
    } catch {
        dre.value = null;
    } finally {
        loading.value = false;
    }
}
</script>
