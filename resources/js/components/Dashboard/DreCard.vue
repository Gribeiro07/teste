<template>
  <div class="card">
    <div class="flex items-center gap-3 mb-5">
      <div class="w-9 h-9 rounded-lg bg-primary-50 flex items-center justify-center">
        <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z" />
        </svg>
      </div>
      <div>
        <h3 class="text-sm font-semibold text-slate-800">DRE Resumido</h3>
        <p class="text-xs text-slate-400">Demonstracao do Resultado</p>
      </div>
    </div>

    <div v-if="data" class="space-y-1.5 text-sm">
      <div class="flex justify-between py-1.5">
        <span class="text-slate-600">(+) Receita Bruta</span>
        <span class="font-medium text-slate-800">{{ currency(data.receita_bruta) }}</span>
      </div>
      <div class="flex justify-between py-1.5">
        <span class="text-red-500">(-) Deducoes</span>
        <span class="text-red-500">{{ currency(-data.deducoes.total) }}</span>
      </div>
      <div class="flex justify-between py-2 border-t border-slate-100 font-semibold">
        <span class="text-slate-800">(=) Receita Liquida</span>
        <span class="text-slate-800">{{ currency(data.receita_liquida) }}</span>
      </div>
      <div class="flex justify-between py-1.5">
        <span class="text-red-500">(-) CMV</span>
        <span class="text-red-500">{{ currency(-data.cmv) }}</span>
      </div>
      <div class="flex justify-between py-2 rounded-lg px-3 -mx-3" :class="data.lucro_bruto >= 0 ? 'bg-emerald-50' : 'bg-red-50'">
        <span class="font-semibold" :class="data.lucro_bruto >= 0 ? 'text-emerald-700' : 'text-red-700'">(=) Lucro Bruto</span>
        <span class="font-bold" :class="data.lucro_bruto >= 0 ? 'text-emerald-700' : 'text-red-700'">{{ currency(data.lucro_bruto) }}</span>
      </div>

      <div class="pt-2 space-y-1.5">
        <div class="flex justify-between py-1.5">
          <span class="text-red-500 pl-3">(-) Desp. Administrativas</span>
          <span class="text-red-500">{{ currency(-data.despesas_operacionais.administrativas) }}</span>
        </div>
        <div class="flex justify-between py-1.5">
          <span class="text-red-500 pl-3">(-) Desp. Vendas</span>
          <span class="text-red-500">{{ currency(-data.despesas_operacionais.vendas) }}</span>
        </div>
        <div class="flex justify-between py-1.5">
          <span class="text-red-500 pl-3">(-) Outras Despesas</span>
          <span class="text-red-500">{{ currency(-data.despesas_operacionais.outras) }}</span>
        </div>
      </div>

      <div class="flex justify-between py-2 border-t border-slate-100 font-semibold">
        <span class="text-slate-800">(=) EBIT</span>
        <span class="text-slate-800">{{ currency(data.ebit) }}</span>
      </div>
      <div class="flex justify-between py-1.5">
        <span class="text-slate-600">(+/-) Resultado Financeiro</span>
        <span class="font-medium">{{ currency(data.resultado_financeiro.saldo) }}</span>
      </div>
      <div class="flex justify-between py-1.5">
        <span class="text-red-500">(-) IR/CSLL</span>
        <span class="text-red-500">{{ currency(-data.ir_csll) }}</span>
      </div>

      <div class="border-t-2 border-slate-200 pt-3 mt-2 space-y-2">
        <div class="flex justify-between py-2 rounded-lg px-3 -mx-3" :class="data.resultado_liquido >= 0 ? 'bg-emerald-50' : 'bg-red-50'">
          <span class="font-bold" :class="data.resultado_liquido >= 0 ? 'text-emerald-700' : 'text-red-700'">(=) Resultado Liquido</span>
          <span class="font-bold text-lg" :class="data.resultado_liquido >= 0 ? 'text-emerald-700' : 'text-red-700'">{{ currency(data.resultado_liquido) }}</span>
        </div>
        <div class="flex justify-between py-1.5 font-semibold">
          <span class="text-slate-800">EBITDA</span>
          <span class="text-slate-800">{{ currency(data.ebitda) }}</span>
        </div>
        <div class="flex justify-between py-1.5">
          <span class="text-slate-600">Margem EBITDA</span>
          <span class="font-semibold text-primary-600">{{ (data.margem_ebitda || 0).toFixed(1) }}%</span>
        </div>
      </div>
    </div>

    <div v-else class="space-y-3 py-4">
      <div v-for="i in 6" :key="i" class="skeleton h-5 rounded"></div>
    </div>
  </div>
</template>

<script setup>
defineProps({ data: { type: Object, default: null } });

function currency(v) {
    return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(v || 0);
}
</script>
