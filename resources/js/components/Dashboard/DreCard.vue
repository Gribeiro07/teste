<template>
  <div class="card">
    <h3 class="text-sm font-medium text-gray-500 mb-4">DRE Resumido</h3>

    <div v-if="data" class="space-y-2 text-sm">
      <DreRow label="(+) Receita Bruta" :value="data.receita_bruta" />
      <DreRow label="(-) Deducoes" :value="-data.deducoes.total" negative />
      <DreRow label="(=) Receita Liquida" :value="data.receita_liquida" bold />
      <DreRow label="(-) CMV" :value="-data.cmv" negative />
      <DreRow label="(=) Lucro Bruto" :value="data.lucro_bruto" bold highlight />
      <div class="border-t border-gray-100 pt-2 mt-2">
        <DreRow label="(-) Desp. Administrativas" :value="-data.despesas_operacionais.administrativas" negative />
        <DreRow label="(-) Desp. Vendas (Comissoes)" :value="-data.despesas_operacionais.vendas" negative />
        <DreRow label="(-) Outras Despesas" :value="-data.despesas_operacionais.outras" negative />
      </div>
      <DreRow label="(=) EBIT" :value="data.ebit" bold />
      <DreRow label="(+/-) Resultado Financeiro" :value="data.resultado_financeiro.saldo" />
      <DreRow label="(-) IR/CSLL" :value="-data.ir_csll" negative />
      <div class="border-t-2 border-gray-300 pt-2 mt-2">
        <DreRow label="(=) Resultado Liquido" :value="data.resultado_liquido" bold highlight />
        <DreRow label="EBITDA" :value="data.ebitda" bold />
        <DreRow label="Margem EBITDA" :value="data.margem_ebitda" percent />
      </div>
    </div>

    <p v-else class="text-sm text-gray-400">Carregando DRE...</p>
  </div>
</template>

<script setup>
defineProps({ data: { type: Object, default: null } });

function DreRow(props, { slots }) {
    return null; // placeholder — see below
}
</script>

<script>
// DreRow inline component
const DreRow = {
    props: {
        label: String,
        value: Number,
        bold: Boolean,
        negative: Boolean,
        highlight: Boolean,
        percent: Boolean,
    },
    template: `
    <div class="flex justify-between" :class="{ 'font-semibold': bold }">
      <span>{{ label }}</span>
      <span :class="colorClass">{{ formatted }}</span>
    </div>
  `,
    computed: {
        formatted() {
            if (this.percent) return (this.value || 0).toFixed(1) + '%';
            return new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(this.value || 0);
        },
        colorClass() {
            if (this.highlight) {
                return this.value >= 0 ? 'text-green-600' : 'text-red-600';
            }
            if (this.negative) return 'text-red-500';
            return '';
        },
    },
};

export default { components: { DreRow } };
</script>
