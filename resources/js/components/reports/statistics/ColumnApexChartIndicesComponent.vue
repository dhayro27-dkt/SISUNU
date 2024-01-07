<template>
    <div ref="chartGraphic"></div>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue';
import ApexCharts from 'apexcharts'

export default {
    name: "ColumnApexChartComponent",
    props: {
        dataLabels: Array,
        columnName: String,
        dataValues: Array,
    },
    setup(props) {

        const chartGraphic = ref(null);
        
        onMounted(() => {
            const chartOptions = {
                chart: {
					height: 470,
					type: "bar",
					toolbar: {
						show: false
					}
				},
				zIndex: 0,
				plotOptions: {
					bar: {
						horizontal: false,
						endingShape: "rounded",
						columnWidth: "55%",
					},
				},
				dataLabels: {
					enabled: false
				},
				series: [
					{
						name: "Índice de dificultad",
						data: props.dataValues,
					},
				],
				xaxis: {
					categories: props.dataLabels,
					labels: {
						rotate: -90,
						style: {
							fontSize: '11px' // Puedes ajustar el tamaño aquí
						},
					},
					title: {
						text: 'Números de preguntas del examen',
						offsetY: -25,
						style: {
							fontSize: '11px'
						}
					}
				},
				yaxis: {
					title: {
						text: props.columnName
					},
					max: 1,
				},
				fill: {
					opacity: 1,
					colors: ['#3498DB'] // Define los colores aquí
				},
				labels: {
					style: {
						fontSize: '7px'
					}
				},
				legend: {
					show: true
				},
				annotations: {
					yaxis: [
						// {
						// 	y: 0,
						// 	y2: 0.25,
						// 	fillColor: '#E74C3C',
						// 	opacity: 0.1,
						// 	position: 'back',
						// },
						// {
						// 	y: 0.25,
						// 	y2: 0.45,
						// 	fillColor: '#F1948A',
						// 	opacity: 0.1,
						// 	position: 'back',
						// },
						// {
						// 	y: 0.45,
						// 	y2: 0.55,
						// 	fillColor: '#FFD700',
						// 	opacity: 0.1,
						// 	position: 'back',
						// },
						// {
						// 	y: 0.55,
						// 	y2: 0.75,
						// 	fillColor: '#73C6B6',
						// 	opacity: 0.1,
						// 	position: 'back',
						// },
						// {
						// 	y: 0.75,
						// 	y2: 1,
						// 	fillColor: '#138D75',
						// 	opacity: 0.1,
						// 	position: 'back',
						// },
						{
							y: 0.25,
							borderColor: '#E74C3C',
							borderWidth: 2,
							strokeDashArray: 0
						},
						{
							y: 0.45,
							borderColor: '#F1948A',
							borderWidth: 2,
							strokeDashArray: 0
						},
						{
							y: 0.55,
							borderColor: '#FFD700',
							borderWidth: 2,
							strokeDashArray: 0
						},
						{
							y: 0.75,
							borderColor: '#73C6B6',
							borderWidth: 2,
							strokeDashArray: 0
						},
						{
							y: 1,
							borderColor: '#138D75',
							borderWidth: 2,
							strokeDashArray: 0
						},
					],
				},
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