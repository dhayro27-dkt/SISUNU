<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Modalidades de Admisión / Evaluación Final</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <!-- <button class="btn btn-primary mb-3" @click="showModal(0)">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button> -->
            </div>

            <div class="col-7 col-md-6">
                <div class="input-group mb-3 d-flex justify-content-end">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por nombre de proceso" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body" ref="tableContainer">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered text-center table-sm">
                                <thead style="vertical-align: middle;">
                                    <tr>
                                        <th>Proceso de Admisión</th>
                                        <th>Modalidad de Admisión</th>
                                        <th>Lugares de Examen</th>
                                        <th>Fecha de Examen</th>
                                        <th>Fórmula de Evaluación</th>
                                        <th>Administrar</th>
                                    </tr>
                                </thead>
                                <tbody style="vertical-align: middle;">
                                    <tr v-for="(m, i) in modalities" :key="i">
                                        <td> {{ m.convocatory.process.name }} - {{ m.convocatory.name }} </td>
                                        <td> {{ m.modality.name }} </td>
                                        <td>
                                            <span v-for="(p, j) in m.exam_places" :key="j" class="badge ms-1" :class="bgBadge[j]">{{ p.name }}</span>
                                        </td>
                                        <td> {{ dateFormat(m.exam_date, 'DD/MM/YYYY') }} </td>
                                        <td class="table-action">
                                            <a href="#" @click.prevent="showEvaluationFormula(m.evaluation_formula.description)">
                                                <vue-feather
                                                    type="check-circle"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/evaluations/modalities/'+m.id+'/manage'">
                                                <vue-feather
                                                    type="settings"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="modalities.length == 0">
                                        <td colspan="11" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="examIdModal" tabindex="-1" aria-labelledby="evaluationFormulaModalLabel" aria-hidden="true" ref="evaluationFormulaModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="evaluationFormulaModalLabel">
                            <strong>Fórmula de evaluación</strong>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div v-html="descriptionEvaluationFormula"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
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
    name: "ExamComponent",
    setup() {
        const bgBadge = ref(['badge-primary-light', 'badge-success-light', 'badge-info-light', 'badge-secondary-light', 'badge-warning-light', 'badge-dark-light']);
        const modalities = ref([]);
        const pagination = ref({
            current_page: null,
            last_page: null,
            path: null,
            from: null,
            to: null,
            total: null,
        });
        const searchData = ref(null);
        const query = ref("");
        const errors = ref([]);
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const descriptionEvaluationFormula = ref(null);

        const evaluationFormulaModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(evaluationFormulaModal.value);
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

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        }

        const showEvaluationFormula = (description) => {
            descriptionEvaluationFormula.value = description;
            thisModal.show();
        }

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
            axios.get("/evaluations/modalities/getalldata?page=" + pagination.value.current_page)
                .then((response) => {
                    modalities.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const updatePagination = (res) => {
            let data = {
                current_page: res.current_page,
                last_page: res.last_page,
                path: res.path,
                from: res.from,
                to: res.to,
                total: res.total,
            };

            pagination.value = data;
        };

        const search = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/evaluation/exam-types/search", {name: searchData.value})
                .then((response) => {
                    modalities.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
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
                    axios
                        .delete("/evaluation/exam-types/" + id)
                        .then((response) => {
                            clear();
                            getData();
                            notyfSuccess(response.data.message);
                            loader.hide();
                        })
                        .catch((error) => {
                            notyfError();
                            loader.hide();
                        });
                }
            });
        };

        return {
            bgBadge,
            modalities,
            searchData,
            pagination,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            descriptionEvaluationFormula,
            evaluationFormulaModal,
            showEvaluationFormula,
            notyfError,
            dateFormat,
            getData,
            search,
            destroy,
        };
    },
};
</script>
