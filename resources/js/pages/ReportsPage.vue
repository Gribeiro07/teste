<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Relatorios</h1>
      <div class="flex gap-2">
        <input v-model="startDate" type="date" class="input-field w-40" />
        <input v-model="endDate" type="date" class="input-field w-40" />
        <button @click="loadDre" class="btn-primary">Gerar DRE</button>
      </div>
    </div>

    <div v-if="dre" class="card max-w-2xl">
      <h2 class="font-bold text-lg mb-4">DRE - Demonstracao do Resultado do Exercicio</h2>
      <p class="text-sm text-gray-500 mb-4">Periodo: {{ dre.periodo.inicio }} a {{ dre.periodo.fim }}</p>

      <table class="w-full text-sm">
        <tbody>
          <tr class="border-b"><td class="py-2">(+) Receita Bruta</td><td class="text-right py-2 font-medium">{{ currency(dre.receita_bruta) }}</td></tr>
          <tr class="border-b text-red-500"><td class="py-2">(-) Deducoes</td><td class="text-right py-2">{{ currency(dre.deducoes.total) }}</td></tr>
          <tr class="border-b font-bold"><td class="py-2">(=) Receita Liquida</td><td class="text-right py-2">{{ currency(dre.receita_liquida) }}</td></tr>
          <tr class="border-b text-red-500"><td class="py-2">(-) CMV</td><td class="text-right py-2">{{ currency(dre.cmv) }}</td></tr>
          <tr class="border-b font-bold bg-gray-50"><td class="py-2">(=) Lucro Bruto</td><td class="text-right py-2" :class="dre.lucro_bruto >= 0 ? 'text-green-600' : 'text-red-600'">{{ currency(dre.lucro_bruto) }} ({{ dre.margem_bruta }}%)</td></tr>
          <tr class="border-b text-red-500"><td class="py-2 pl-4">Desp. Administrativas</td><td class="text-right py-2">{{ currency(dre.despesas_operacionais.administrativas) }}</td></tr>
          <tr class="border-b text-red-500"><td class="py-2 pl-4">Desp. Vendas</td><td class="text-right py-2">{{ currency(dre.despesas_operacionais.vendas) }}</td></tr>
          <tr class="border-b text-red-500"><td class="py-2 pl-4">Outras Despesas</td><td class="text-right py-2">{{ currency(dre.despesas_operacionais.outras) }}</td></tr>
          <tr class="border-b font-bold"><td class="py-2">(=) EBIT</td><td class="text-right py-2">{{ currency(dre.ebit) }}</td></tr>
          <tr class="border-b"><td class="py-2">Resultado Financeiro</td><td class="text-right py-2">{{ currency(dre.resultado_financeiro.saldo) }}</td></tr>
          <tr class="border-b text-red-500"><td class="py-2">(-) IR/CSLL</td><td class="text-right py-2">{{ currency(dre.ir_csll) }}</td></tr>
          <tr class="border-t-2 font-bold text-lg"><td class="py-3">(=) Resultado Liquido</td><td class="text-right py-3" :class="dre.resultado_liquido >= 0 ? 'text-green-600' : 'text-red-600'">{{ currency(dre.resultado_liquido) }}</td></tr>
          <tr class="font-bold"><td class="py-2">EBITDA</td><td class="text-right py-2">{{ currency(dre.ebitda) }} ({{ dre.margem_ebitda }}%)</td></tr>
        </tbody>
      </table>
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

function currency(v) { return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0); }

async function loadDre() {
    const { data } = await api.get('/reports/dre', { params: { start: startDate.value, end: endDate.value } });
    dre.value = data;
}
</script>
