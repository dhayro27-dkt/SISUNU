<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header mb-0">
                <h5 class="card-title mb-0">Vacantes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-responsive text-center d-print-block d-print-table">
                        <thead>
                            <tr>
                                <th class="table-green" scope="col" rowspan="2">UNU</th>
                                <th class="table-green" scope="col" rowspan="2">CARRERA PROFESIONAL</th>
                                <th class="table-green" scope="col" colspan="4">VACANTES</th>
                                <th class="table-green" scope="col" colspan="2">VACANTES (%)</th>
                            </tr>
                            <tr>
                                <th class="table-green">TOTAL</th>
                                <th class="table-green">DISPONIBLES</th>
                                <th class="table-green">CUBIERTAS</th>
                                <th class="table-green">EMPATES</th>
                                <th class="table-green">DISPONIBLES</th>
                                <th class="table-green">CUBIERTAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(factor, i) in vacancies" :key="i">
                                <tr>
                                    <th :rowspan="factor.career_total">{{ factor.headquarter_name }}</th>
                                </tr>
                                <template v-for="(career, j) in factor.careers" :key="j">
                                <tr>
                                    <td>{{ career.career_name }}</td>
                                    <td>{{ career.total }}</td>
                                    <td :class="{'table-green-light': career.available > 0}">{{ career.available }}</td>
                                    <td :class="{'table-warning': career.cover == 0}">{{ career.cover }}</td>
                                    <td :class="{'table-blue': career.tie > 0}">{{ career.tie }}</td>
                                    <td :class="{'table-green-light': career.available > 0}">{{ career.available_percentage + "%" }}</td>
                                    <td :class="{'table-warning': career.cover == 0}">{{ career.cover_percentage + "%" }}</td>
                                </tr>
                                </template>
                            </template>
                            <tr>
                                <th class="table-green text-center" colspan="2">TOTAL</th>
                                <th class="table-green">{{ totals.total }}</th>
                                <th class="table-green">{{ totals.available }}</th>
                                <th class="table-green">{{ totals.cover }}</th>
                                <th class="table-green">{{ totals.tie }}</th>
                                <th class="table-green">{{ totals.percentage_available + "%" }}</th>
                                <th class="table-green">{{ totals.percentage_cover + "%" }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    import { ref, onMounted, computed } from "vue";
    import { useLoading } from "vue-loading-overlay";
    import { Modal } from "bootstrap";
    import moment from 'moment';

    export default {
        name: "ModalityVacancyComponent",
        props: {
            convocatory_modality_id: Number
        },
        setup(props) {
            const vacancies = ref([]);
            const totals = ref({});
            const errors = ref({});
            const formContainer = ref(null);
            const tableContainer = ref(null);
            const $loading = useLoading();

            onMounted(() => {
                getData();
            });

            const notyfSuccess = (text) => {
                notyf.success({
                    message: text,
                    position: {
                        x: "right",
                        y: "top",
                    },
                    type: "success",
                });
            }

            const notyfError = (text = "Sucedió un error...") => {
                notyf.error({
                    message: text,
                    position: {
                        x: "right",
                        y: "top",
                    },
                });
            };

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

            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios.get("/evaluations/modalities/" + props.convocatory_modality_id + "/getallvacancies")
                    .then((response) => {
                        vacancies.value = response.data.vacancies;
                        totals.value = response.data.totals;
                        loader.hide();
                    }).catch((error) => {
                        notyfError();
                        loader.hide();
                    });
            };

            return {
                vacancies,
                totals,
                errors,
                formContainer,
                tableContainer,
                notyfError,
                getData,
            };
        },
    };
</script>

<style scoped>

    .table{
        color: #000;
    }
    .table-green{
        background-color: #A2D9CE !important;
        border: 1px solid #45B39D !important;
        color: #000;
    }

    .table-blue{
        background-color: #AED6F1 !important;
        border: 1px solid #5DADE2 !important;
        color: #000;
    }

    .table-green-light{
        background-color: #D0ECE7 !important;
        border: 1px solid #A2D9CE !important;
        color: #000;
    }
    .table > tbody > tr > td,  .table > thead > tr > th, .table > tbody > tr > th{
    	vertical-align: middle;
  	}

    .form-control{
        padding: 0 1px;
    }

    .form-control-green{
  		background: #E8F8F5;
  		border-color: #45B39D;
  		padding: 0 1px;
  		text-align: center;
  		min-width: 30px;
  	}

  	.form-control-green:hover, .form-control-green:focus{
  		background: #fff;
  		border-color: #45B39D;
  	}

    .form-control-red{
  		background: #FDEDEC;
  		border-color: #F1948A;
  		padding: 0 1px;
  		text-align: center;
  		min-width: 30px;
  	}

    .form-control-red:hover, .form-control-red:focus{
  		background: #FADBD8;
  		border-color: #F1948A;
  	}
</style>
