<template>
    <div>
        <canvas ref="chartCanvas"></canvas>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Chart from 'chart.js/auto';

const props = defineProps({
    data: {
        type: Array,
        default: () => []
    }
})

const chartCanvas = ref(null);

onMounted(() => {
    new Chart(chartCanvas.value, {
        type: 'bar',
        data: {
            labels: props.data.map(item => item.district),
            datasets: [{
                label: 'Painters',
                data: props.data.map(item => item.count),
                backgroundColor: '#4CAF50',
                borderColor: '#4CAF50',
                borderWidth: 1
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
