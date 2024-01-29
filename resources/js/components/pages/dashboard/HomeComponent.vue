<template>

        <h1 class="h3 mb-4" v-if="convocatory">
            <strong>
                PROCESO DE ADMISIÓN {{ convocatory.process.name }} - {{ convocatory.name }}
            </strong>
            Estadistica
        </h1>

        <div class="row">
            <div class="col-12 col-xl-4">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title">Postulantes</h5>
                        <h6 class="card-subtitle text-muted">
                            Inscripciones por modalidad
                        </h6>
                    </div>
                    <div class="card-body w-100">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingModalities">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <ColumnApexChartComponent
                                :dataLabels="labelModalities"
                                :columnName="'Postulantes'"
                                :color="color"
                                :dataValues="valueModalities"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title">Postulantes</h5>
                        <h6 class="card-subtitle text-muted">
                            Inscripciones mensuales
                        </h6>
                    </div>
                    <div class="card-body w-100">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingMonth">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <LineApexChartComponent
                                :dataLabels="labelMonth"
                                :lineName="'Postulantes'"
                                :color="color"
                                :dataValues="valueMonth"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title">Postulantes</h5>
                        <h6 class="card-subtitle text-muted">
                            Depositos de inscripciones por tipos de pagos
                        </h6>
                    </div>
                    <div class="card-body w-100">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingPaymentTypes">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <ColumnApexChartComponent
                                :dataLabels="labelPaymentTypes"
                                :columnName="'Soles (Depositos)'"
                                :color="color"
                                :dataValues="valuePaymentTypes"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Metas de inscripciones</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingModalities">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="table-responsive" v-else>
                            <table class="table table-bordered text-center">
                                <thead>
                                    <tr style="vertical-align: middle;">
                                        <th>#</th>
                                        <th>Modalidad de Admisión</th>
                                        <th>Total de inscripciones</th>
                                        <th>Meta de inscripciones</th>
                                        <!-- <th>Estado</th> -->
                                        <th>Progreso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(m, i) in postulantsByModalities" :key="i">
                                        <td>{{ i + 1 }}</td>
                                        <td style="text-align: justify;">{{ m.modality }}</td>
                                        <td>{{ m.total }}</td>
                                        <td>{{ m.goal_total }}</td>
                                        <!-- <td>{{ m.state }}</td> -->
                                        <td>
                                            <div class="d-flex flex-column w-100">
                                                <span class="me-2 mb-1 text-muted">{{ m.percentage + "%" }}</span>
                                                <div class="progress progress-sm w-100" :class="m.progressbar">
                                                    <div class="progress-bar" :class="m.color"
                                                            role="progressbar"
                                                            :style="'width: ' + m.percentage + '%'"
                                                    ></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h1 class="h3 mb-4" v-if="boolSimulacrum">
            <strong>
                SIMULACRO DEL EXAMEN DE ADMISIÓN {{ convocatory.process.name }} - {{ convocatory.name }}
            </strong>
            Estadistica
        </h1>

        <div class="row" v-if="boolSimulacrum">
            <div class="col-md-6 col-xl-4">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title">Participantes</h5>
                        <h6 class="card-subtitle text-muted">
                            Inscripciones por lugar de examen
                        </h6>
                    </div>
                    <div class="card-body w-100">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingSimulacrum">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <ColumnApexChartComponent
                                :dataLabels="labelSimulacrum"
                                :columnName="'Participantes'"
                                :color="color"
                                :dataValues="valueSimulacrum"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title">Participantes</h5>
                        <h6 class="card-subtitle text-muted">
                            Inscripciones mensuales
                        </h6>
                    </div>
                    <div class="card-body w-100">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingSimulacrumMonth">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <LineApexChartComponent
                                :dataLabels="labelSimulacrumMonth"
                                :lineName="'Participantes'"
                                :color="color"
                                :dataValues="valueSimulacrumMonth"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title">Participantes</h5>
                        <h6 class="card-subtitle text-muted">
                            Depositos de inscripciones por lugar de examen
                        </h6>
                    </div>
                    <div class="card-body w-100">
                        <div class="d-flex justify-content-center align-items-center" v-if="loadingSimulacrumDeposits">
                            <div class="spinner-border text-primary me-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div class="chart chart-lg" v-else>
                            <ColumnApexChartComponent
                                :dataLabels="labelSimulacrumDeposits"
                                :columnName="'Soles (Depositos)'"
                                :color="color"
                                :dataValues="valueSimulacrumDeposits"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
</template>

<script>
    import ColumnApexChartComponent from '../../reports/statistics/ColumnApexChartComponent.vue';
    import LineApexChartComponent from '../../reports/statistics/LineApexChartComponent.vue';
    import { ref, onMounted } from 'vue';
    export default {
        name: "HomeComponent",
        components: {
            LineApexChartComponent,
            ColumnApexChartComponent,
        },
        props: {
            convocatory: Object,
        },
        setup(props) {

            const boolSimulacrum = ref(false);
            const postulantsByModalities = ref([]);
            const color = ref(window.theme.primary);

            const labelModalities = ref([]);
            const valueModalities = ref([]);
            const loadingModalities = ref(true);

            const labelPaymentTypes = ref([]);
            const valuePaymentTypes = ref([]);
            const loadingPaymentTypes = ref(true);

            const labelMonth = ref([]);
            const valueMonth = ref([]);
            const loadingMonth = ref(true);

            const labelSimulacrum = ref([]);
            const valueSimulacrum = ref([]);
            const loadingSimulacrum = ref(true);

            const labelSimulacrumDeposits = ref([]);
            const valueSimulacrumDeposits = ref([]);
            const loadingSimulacrumDeposits = ref(true);

            const labelSimulacrumMonth = ref([]);
            const valueSimulacrumMonth = ref([]);
            const loadingSimulacrumMonth = ref(true);

            onMounted(() => {
                getPostulantsByModalities();
                getPostulantsByMonth();
                getPostulantsByPaymentTypes();

                boolSimulacrum.value = props.convocatory.simulacrums_exists;
                
                if(boolSimulacrum.value){
                    getParticipantsOfSimulacrumByExamPlaces();
                    getParticipantsByMonth();
                    getDepositsOfParticipantsByExamPlaces();
                }
            });

            const getPostulantsByModalities = () => {
                loadingModalities.value = true;
                axios
                    .get("/reports/estatistics/"+props.convocatory.id+"/total-postulants-by-modalities")
                    .then((response) => {
                        let data = response.data;
                        postulantsByModalities.value = data;
                        labelModalities.value = data.map(item => item.abbreviature);
                        valueModalities.value = data.map(item => item.total);
                        loadingModalities.value = false;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loadingModalities.value = false;
                    });
            }

            const getPostulantsByMonth = () => {
                loadingMonth.value = true;
                axios
                    .get("/reports/estatistics/"+props.convocatory.id+"/total-postulants-by-month")
                    .then((response) => {
                        let data = response.data;
                        labelMonth.value = data.map(item => item.month);
                        valueMonth.value = data.map(item => item.total);
                        loadingMonth.value = false;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loadingMonth.value = false;
                    });
            }

            const getPostulantsByPaymentTypes = () => {
                loadingPaymentTypes.value = true;
                const type = 1; //sólo inscripciones
                axios
                    .get("/reports/estatistics/" + props.convocatory.id + "/" + type +"/total-postulants-by-payment-types")
                    .then((response) => {
                        let data = response.data;
                        labelPaymentTypes.value = data.map(item => item.payment_type);
                        valuePaymentTypes.value = data.map(item => item.total_deposits);
                        loadingPaymentTypes.value = false;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loadingPaymentTypes.value = false;
                    });
            }

            const getParticipantsOfSimulacrumByExamPlaces = () => {
                loadingSimulacrum.value = true;
                axios
                    .get("/reports/estatistics/" + props.convocatory.id + "/total-participants-by-exam-places")
                    .then((response) => {
                        let data = response.data;
                        labelSimulacrum.value = data.map(item => item.place);
                        valueSimulacrum.value = data.map(item => item.enrollmentTotal);
                        loadingSimulacrum.value = false;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loadingSimulacrum.value = false;
                    });
            }

            const getParticipantsByMonth = () => {
                loadingSimulacrumMonth.value = true;
                axios
                    .get("/reports/estatistics/" + props.convocatory.id + "/total-participants-by-month")
                    .then((response) => {
                        let data = response.data;
                        labelSimulacrumMonth.value = data.map(item => item.month);
                        valueSimulacrumMonth.value = data.map(item => item.total);
                        loadingSimulacrumMonth.value = false;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loadingSimulacrumMonth.value = false;
                    });
            }

            const getDepositsOfParticipantsByExamPlaces = () => {
                loadingSimulacrumDeposits.value = true;
                const type = 2; //sólo inscripciones de simulacro
                axios
                    .get("/reports/estatistics/" + props.convocatory.id + "/" + type +"/total-participants-deposits-by-exam-places")
                    .then((response) => {
                        let data = response.data;
                        labelSimulacrumDeposits.value = data.map(item => item.place);
                        valueSimulacrumDeposits.value = data.map(item => item.deposit_total);
                        loadingSimulacrumDeposits.value = false;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loadingSimulacrumDeposits.value = false;
                    });
            }

            const notyfError = () => {
                notyf.error({
                    message: "Sucedió un error...",
                    position: {
                        x: "right",
                        y: "top",
                    },
                });
            };
            
            return {
                boolSimulacrum,
                postulantsByModalities,
                labelModalities,
                valueModalities,
                loadingModalities,
                color,
                labelMonth,
                valueMonth,
                loadingMonth,
                labelPaymentTypes,
                valuePaymentTypes,
                loadingPaymentTypes,
                labelSimulacrum,
                valueSimulacrum,
                loadingSimulacrum,
                labelSimulacrumMonth,
                valueSimulacrumMonth,
                loadingSimulacrumMonth,
                labelSimulacrumDeposits,
                valueSimulacrumDeposits,
                loadingSimulacrumDeposits
            };
        },
    };
</script>