<template>
  <div class="card">
    <h3 class="text-sm font-medium text-gray-500 mb-4">Fluxo de Caixa - Ultimos 30 Dias</h3>
    <div v-if="chartData" style="height: 300px;">
      <Bar :data="chartData" :options="chartOptions" />
    </div>
    <p v-else class="text-sm text-gray-400">Sem dados para o periodo.</p>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Bar } from 'vue-chartjs';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
} from 'chart.js';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

const props = defineProps({ data: { type: Array, default: () => [] } });

const chartData = computed(() => {
    if (!props.data.length) return null;

    return {
        labels: props.data.map((d) => {
            const date = new Date(d.date);
            return `${date.getDate()}/${date.getMonth() + 1}`;
        }),
        datasets: [
            {
                label: 'Entradas',
                data: props.data.map((d) => d.entradas),
                backgroundColor: 'rgba(34, 197, 94, 0.7)',
            },
            {
                label: 'Saidas',
                data: props.data.map((d) => d.saidas),
                backgroundColor: 'rgba(239, 68, 68, 0.7)',
            },
        ],
    };
});

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'top' },
    },
    scales: {
        y: {
            ticks: {
                callback: (value) => `R$ ${value.toLocaleString('pt-BR')}`,
            },
        },
    },
};
</script>
