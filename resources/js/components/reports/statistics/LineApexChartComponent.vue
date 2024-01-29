<template>
    <div ref="chartGraphic"></div>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import ApexCharts from 'apexcharts'

export default {
    name: "LineApexChartComponent",
    props: {
        dataLabels: Object,
        lineName: String,
        color: String,
        dataValues: Object,
    },
    setup(props) {

        const chartGraphic = ref(null);
        
        onMounted(() => {
            const chartOptions = {
                chart: {
					height: 350,
					type: "line",
					zoom: {
						enabled: false
					},
				},
				dataLabels: {
					enabled: true
				},
				stroke: {
					width: [5, 7, 5],
					curve: "straight",
					dashArray: [0, 8, 5]
				},
				series: [{
						name: 'Total: ',
						data: props.dataValues
					},
				],
				markers: {
					size: 0,
					style: "hollow", // full, hollow, inverted
				},
				xaxis: {
					categories: props.dataLabels,
				},
				yaxis: {
					title: {
						text: props.lineName
					}
				},
				tooltip: {
					y: {
						formatter: function(val) {
							return val + " " + props.lineName;
						}
					}
				},
				grid: {
					borderColor: "#f1f1f1",
				}
			}
			let chart = new ApexCharts(chartGraphic.value, chartOptions);
			chart.render();
            
        });
        
        return {
            chartGraphic
        };
    }
};
</script>