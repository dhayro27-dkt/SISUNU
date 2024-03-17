<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header mb-0">
                <h5 class="card-title mb-0">Factor de Dificultad del Examen</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="d-flex justify-content-between" v-if="factors.length">
                        <!-- <button class="btn btn-primary" @click="storeEvaluationWithFactor()">
                            <i class="fas fa-save"></i>
                            Evaluar con factor
                        </button> -->
                        <button class="btn btn-danger" @click="destroy()" v-if="!state">
                            <i class="fas fa-trash"></i>
                            Eliminar evaluación con factor
                        </button>
                    </div>
                    <div class="d-flex justify-content-end" v-else-if="!state">
                        <button class="btn btn-success" @click="store()">
                            <i class="fas fa-circle-plus"></i>
                            Obtener y Evaluar con factor
                        </button>
                    </div>
                </div>
                <div class="table-responsive" v-if="factors.length">
                    <table class="table table-bordered table-responsive text-center d-print-block d-print-table">
                        <thead>
                            <tr>
                                <th class="table-green" scope="col" rowspan="2">UNU</th>
                                <th class="table-green" scope="col" rowspan="2">CARRERA PROFESIONAL</th>
                                <th class="table-green" scope="col" colspan="4">VACANTES</th>
                                <th class="table-green" scope="col" colspan="2">VACANTES (%)</th>
                                <th class="table-green" scope="col" rowspan="2">PUNTAJE MÁXIMO</th>
                                <th class="table-green" scope="col" rowspan="2">FACTOR</th>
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
                            <template v-for="(factor, i) in factors" :key="i">
                                <tr>
                                    <th :rowspan="factor.career_total">{{ factor.headquarter_name }}</th>
                                </tr>
                                <template v-for="(career, j) in factor.careers" :key="j">
                                <tr>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.career_name }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.total }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.available }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.cover }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.tie }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.available_percentage + "%" }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.cover_percentage + "%" }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.max_score }}</td>
                                    <td :class="{'table-warning': !career.apply_factor}">{{ career.factor_value }}</td>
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
                                <th class="table-green" colspan="2"></th>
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
        name: "ConvocatoryModalityVacancyComponent",
        props: {
            convocatory_modality_id: Number,
            state: Boolean,
        },
        setup(props) {
            const factors = ref([]);
            const totals = ref({});
            const pagination = ref({
                current_page: null,
                last_page: null,
                path: null,
                from: null,
                to: null,
                total: null,
            });
            const query = ref("");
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
                axios.post("/evaluations/modalities/factor/getallfactor",  {'cm_id': props.convocatory_modality_id})
                    .then((response) => {
                        factors.value = response.data.factors;
                        totals.value = response.data.totals;
                        loader.hide();
                    }).catch((error) => {
                        notyfError();
                        loader.hide();
                    });
            };

            const store = () => {
                const loader = loading(false, formContainer.value);
                axios
                .post("/evaluations/modalities/factor", {'cm_id': props.convocatory_modality_id})
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
            };

            const storeEvaluationWithFactor = () => {
                const loader = loading(false, formContainer.value);
                axios
                .post("/evaluations/modalities/withfactor", {'convocatory_modality_id': props.convocatory_modality_id})
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
            };

            const destroy = (id) => {
                Swal.fire({
                    title: "Seguro que desea eliminar?",
                    text: "No podrás revertir esto!",
                    icon: "warning",
                    showCancelButton: true,
                    showConfirmButton: true,
                    cancelButtonColor: "#909497",
                    cancelButtonText: "Cancelar",
                    confirmButtonColor: "#E74C3C",
                    confirmButtonText: "Confirmar",
                    reverseButtons: true,
                }).then((result) => {
                    if (result.value) {
                        const loader = loading(false, tableContainer.value);
                        axios.delete("/evaluations/modalities/"+props.convocatory_modality_id+"/factor")
                        .then(response => {
                            getData();
                            notyfSuccess(response.data.message);
                            loader.hide();
                        }).catch(e => {
                            notyfError();
                            loader.hide();
                        })
                    }
                });
            };

            return {
                factors,
                totals,
                pagination,
                query,
                errors,
                formContainer,
                tableContainer,
                notyfError,
                getData,
                store,
                storeEvaluationWithFactor,
                destroy,
            };
        },
    };
</script>

<style scoped>
    .table-green{
        background-color: #A2D9CE !important;
        border: 1px solid #45B39D !important;
        color: #000;
    }

    .table-blue{
        background-color: #AED6F1 !important;
        border: 1px solid #5DADE2 !important;
    }

    .table-green-light{
        background-color: #D0ECE7 !important;
        border: 1px solid #A2D9CE !important;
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
