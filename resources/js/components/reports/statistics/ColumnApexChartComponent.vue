<template>
    <div ref="chartGraphic"></div>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import ApexCharts from 'apexcharts'

export default {
    name: "ColumnApexChartComponent",
    props: {
        dataLabels: Object,
        columnName: String,
        color: String,
        dataValues: Object,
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
				series: [
					{
						name: "Total",
						data: props.dataValues
					}
				],
				xaxis: {
					categories: props.dataLabels,
				},
				yaxis: {
					title: {
						text: props.columnName
					}
				},
				fill: {
					opacity: 1
				},
				dataLabels: {
					enabled: true,
					formatter: function(val) {
						return val; // Mostrar el valor de cada barra como etiqueta
					}
				},
				tooltip: {
					y: {
						formatter: function(val){
							console.log(props.columnName);
							return "" + val + " " + props.columnName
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