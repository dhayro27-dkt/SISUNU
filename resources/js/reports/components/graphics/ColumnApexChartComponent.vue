<template>
    <div ref="chartGraphic"></div>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import ApexCharts from 'apexcharts'

export default {
    name: "ColumnApexChartComponent",
    props: {
        categories: Object,
        yTitle: String,
        xTitle: String,
        color: String,
        series: Object,
		showData: Boolean
    },
    setup(props) {

        const chartGraphic = ref(null);
        
        onMounted(() => {
            const chartOptions = {
                chart: {
					height: 350,
					type: "bar",
				},
				plotOptions: {
					bar: {
						horizontal: false,
						endingShape: "rounded",
						columnWidth: "35%",
					},
				},
				dataLabels: {
					enabled: false
				},
				stroke: {
					show: true,
					width: 2,
					colors: ["transparent"]
				},
				series: props.series,
				xaxis: {
					categories: props.categories,
					title: {
						text: props.xTitle
					}
				},
				yaxis: {
					title: {
						text: props.yTitle
					}
				},
				fill: {
					opacity: 1
				},
				dataLabels: {
					enabled: props.showData,
					formatter: function(val) {
						return val; // Mostrar el valor de cada barra como etiqueta
					}
				},
				tooltip: {
					y: {
						formatter: function(val){
							console.log(props.yTitle);
							return "" + val
						}
					}
				}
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