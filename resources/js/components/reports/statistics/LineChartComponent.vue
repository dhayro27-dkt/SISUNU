<template>
    <canvas ref="chartCanvas"></canvas>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import Chart from 'chart.js/auto';
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
export default {
    name: "LineChartComponent",
    props: {
        dataLabels: Object,
        barName: String,
        color: String,
        dataValues: Object,
        valueLine: Object,
    },
    setup(props) {

        const chartCanvas = ref(null);
        
        onMounted(() => {
            const ctx = chartCanvas.value.getContext('2d');

            new Chart(ctx, {
                type: "line",
                data: {
                    labels: props.dataLabels,
                    datasets: [
                        {
                            label: props.barName,
                            backgroundColor: props.color,
                            borderColor: props.color,
                            hoverBackgroundColor: props.color,
                            hoverBorderColor: props.color,
                            data: props.dataValues,
                            barPercentage: .75,
                            categoryPercentage: .5
                        },
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                // title: function (context) {
                                //     const dataIndex = context[0].dataIndex;
                                //     const fullLabel = props.abbreviatures[dataIndex];
                                //     return fullLabel;
                                // },
                            },
                        },
                    },
                }
            });
        });
        
        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "dots",
                color: "#4965F1",
                container: fullpage ? null : container,
                height: 50,
                width: 50,
                canCancel: false,
            });
        };
        
        return {
            chartCanvas
        };
    }
};
</script>