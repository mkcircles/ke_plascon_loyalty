<template>
    <div>
        <canvas ref="chartCanvas"></canvas>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeMount } from 'vue';
import Chart from 'chart.js/auto';

const props = defineProps({
    data: {
        type: Array,
        required: true
    }
})

var dates = [];
var valid = [];
var registrations = [];
var messages = [];
const chartCanvas = ref(null);

onBeforeMount(async () => {

    if (!props.data || props.data.length === 0) return;

    // Skip the header row and process data
    const rows = props.data.slice(1);

    rows.forEach(row => {
        dates.push(row['dates']);
        messages.push(row['inmessages']);
        valid.push(row['valid']);
        registrations.push(row['registrations']);
    });

    //console.log("Processed Data:", { dates, messages, valid, registrations });
});

onMounted(() => {

    new Chart(chartCanvas.value, {
        type: 'bar',
        data: {
            labels: dates,
            datasets: [{
                type: 'line',
                label: 'Messages',
                data: messages,
                backgroundColor: '#0EA5E9',
                borderColor: '#0EA5E9',
                borderWidth: 1,
                fill: false

            }, {
                label: 'Registrations',
                data: registrations,
                backgroundColor: '#22C55E',
                borderColor: '#22C55E',
                borderWidth: 1,

            }, {
                type: 'line',
                label: 'Valid',
                data: valid,
                backgroundColor: '#A855F7',
                borderColor: '#A855F7',
                borderWidth: 1,
                fill: false
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});

</script>