<template>
    <div ref="chartGraphic"></div>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import ApexCharts from 'apexcharts'

export default {
    name: "PieChartBasicIndicesComponent",
    props: {
        dataLabel: Object,
        dataSeries: Object,
        dataColors: Object,
    },
    setup(props) {

        const chartGraphic = ref(null);
        
        onMounted(() => {
            const chartOptions = {
				series: props.dataSeries,
                chart: {
					height: 250,
					type: 'pie',
				},
				labels: props.dataLabel,
                colors: ['#E74C3C', '#F1948A', '#FFD700', '#73C6B6', '#138D75'],
				responsive: [{
					breakpoint: 480,
					options: {
                        chart: {
                            width: 500
                        },
						legend: {
							position: 'bottom'
						}
					}
				}]
            };

            const chart = new ApexCharts(chartGraphic.value, chartOptions);
            chart.render();
            
        });
        
        return {
            chartGraphic
        };
    }
};
</script>