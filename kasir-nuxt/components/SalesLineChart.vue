<script setup>
import {
  Chart as ChartJS,
  BarElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
} from "chart.js";
import { Bar } from "vue-chartjs";

ChartJS.register(BarElement, CategoryScale, LinearScale, Tooltip, Legend);

const props = defineProps({
  labels: { type: Array, required: true },
  values: { type: Array, required: true },
});

const chartData = computed(() => ({
  labels: props.labels,
  datasets: [
    {
      label: "Penjualan",
      data: props.values,
      backgroundColor: "#ec4899", // pink
      borderColor: "#ec4899",
      borderWidth: 1,
      borderRadius: 6,
      borderSkipped: false,
    },
  ],
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: {
      backgroundColor: "#020617",
      titleColor: "#e5e7eb",
      bodyColor: "#e5e7eb",
      padding: 10,
      displayColors: false,
      cornerRadius: 8,
      mode: "nearest",
      intersect: true,
      callbacks: {
        label: (ctx) => {
          const v = ctx.parsed.y;
          if (v == null) return "";
          return `Total: ${v}`;
        },
      },
    },
  },
  layout: {
    padding: { left: 6, right: 12, top: 8, bottom: 4 },
  },
  scales: {
    x: {
      grid: { display: false },
      border: { display: false },
      ticks: {
        color: "#9ca3af",
        font: { size: 10 },
        maxRotation: 0,
        autoSkip: true,
        maxTicksLimit: 7,
      },
    },
    y: {
      grid: { display: false, drawBorder: false },
      border: { display: false },
      ticks: {
        color: "#6b7280",
        font: { size: 10 },
        padding: 6,
        maxTicksLimit: 10,
        callback(value) {
          const vals = this.chart.data.datasets[0].data;
          return vals.includes(value) ? value.toLocaleString("id-ID") : "";
        },
      },
    },
  },
};
</script>

<template>
  <Bar :data="chartData" :options="chartOptions" />
</template>