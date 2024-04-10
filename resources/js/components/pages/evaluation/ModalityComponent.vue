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
                                        <th colspan="2">Constancias</th>
                                        <th style="width: 100px;">Evaluación ingresantes por cursos</th>
                                        <th>Fórmula de Evaluación</th>
                                        <th>Administrar</th>
                                    </tr>
                                </thead>
                                <tbody style="vertical-align: middle;">
                                    <tr v-for="(m, i) in modalities" :key="i">
                                        <td> {{ m.convocatory.process.name }} - {{ m.convocatory.name }} </td>
                                        <td class="text-start"> {{ m.modality.name }} </td>
                                        <td>
                                            <span v-for="(p, j) in m.exam_places" :key="j" class="badge ms-1" :class="bgBadge[j]">{{ p.name }}</span>
                                        </td>
                                        <td> {{ dateFormat(m.exam_date, 'DD/MM/YYYY') }} </td>
                                        <template v-if="m.final_scores_count">
                                            <td class="table-action" v-if="m.certificate_modality">
                                                <a href="#" @click.prevent="showReportConstancyModal(m)">
                                                    <i class="fa fa-file-pdf" style="color: red; font-size: 25px;"></i>
                                                </a>
                                            </td>
                                            <!-- <td class="table-action" v-if="m.certificate_modality">
                                                <a :href="'/'" v-if="m.certificate_modality" target="_blank">
                                                    <i class="fa fa-file-pdf" style="color: red; font-size: 25px;"></i>
                                                </a>
                                            </td> -->
                                            <td class="table-action" :colspan="m.certificate_modality ? 1 : 2">
                                                <a href="#" @click.prevent="showConstancyModal(m)">
                                                    <vue-feather type="edit"></vue-feather>
                                                </a>
                                            </td>
                                        </template>
                                        <template v-else>
                                           <td colspan="2"></td>
                                        </template>
                                        <td class="table-action">
                                            <a :href="'/reports/statistics/' + m.id + '/enrollments-evaluation-for-courses'">
                                                <i class="fa fa-file-excel" style="color: #17A589; font-size: 25px;"></i>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" @click.prevent="showEvaluationFormula(m.evaluation_formula.description)">
                                                <vue-feather type="check-circle"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/evaluations/modalities/'+m.id+'/manage'">
                                                <vue-feather type="settings"></vue-feather>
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
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="constancyModalLabel" aria-hidden="true" ref="constancyModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="constancy.edit ? update() : store()">
                        <div class="modal-header">
                            <h5 class="modal-title" id="constancyModalLabel">
                                <strong>{{constancy.description }}</strong>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <label for="date_expiry" class="form-label mb-4" v-if="constancy.is_reserve">
                                    <strong>Fecha de caducidad de la constancia de reserva de vacante</strong>
                                </label>
                                <div class="mb-2 col-md-12" v-if="constancy.is_reserve">
                                    <label for="date_expiry_first" class="form-label">Para los que terminan su secundaria en el año <strong>{{ constancy.graduation_year_first }}</strong></label>
                                    <input type="date" v-model="constancy.date_expiry_first" class="form-control" id="date_expiry_first" :class="{ 'is-invalid': errors.date_expiry_first }" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.date_expiry_first">
                                        {{ errors.date_expiry_first[0] }}
                                    </div>
                                </div>
                                <div class="mb-2 col-md-12" v-if="constancy.is_reserve && constancy.exist_second_expiry">
                                    <label for="date_expiry_second" class="form-label">Para los que terminan su secundaria en el año <strong>{{ constancy.graduation_year_second }}</strong></label>
                                    <input type="date" v-model="constancy.date_expiry_second" class="form-control" id="date_expiry_second" :class="{ 'is-invalid': errors.date_expiry_second }" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.date_expiry_second">
                                        {{ errors.date_expiry_second[0] }}
                                    </div>
                                </div>

                                <label for="models" class="form-label" :class="{'my-4': constancy.is_reserve, 'mb-4': !constancy.is_reserve}">
                                    <strong>Modelos de constancias</strong>
                                </label>

                                <div class="mb-2 col-md-12" v-if="constancy.is_reserve">
                                    <label for="reservation_certificate_id" class="form-label">Modelo de constancia de reserva de vacante</label>
                                    <select class="form-select" v-model="constancy.reservation_certificate_id"  :class="{ 'is-invalid': errors.reservation_certificate_id }">
                                        <option v-for="(ec, i) in constancies" :value="ec.id" :key="i">{{ ec.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.reservation_certificate_id">
                                        {{ errors.reservation_certificate_id[0] }}
                                    </div>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <label for="entrance_certificate_id" class="form-label">Modelo de constancia de ingreso</label>
                                    <select class="form-select" v-model="constancy.entrance_certificate_id"  :class="{ 'is-invalid': errors.entrance_certificate_id }">
                                        <option v-for="(ec, i) in constancies" :value="ec.id" :key="i">{{ ec.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.entrance_certificate_id">
                                        {{ errors.entrance_certificate_id[0] }}
                                    </div>
                                </div>

                                <label for="date_expiry" class="form-label my-4">
                                    <strong>Firmas en las constancias</strong>
                                </label>

                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="signature_president" value="1" v-model="constancy.signature_president">
                                        <label class="form-check-label" for="signature_president">Firma del presidente de la CCA.</label>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="signature_member_one" value="1" v-model="constancy.signature_member_one">
                                        <label class="form-check-label" for="signature_member_one">Firma del primer miembro de la CCA.</label>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="signature_member_two" value="1" v-model="constancy.signature_member_two">
                                        <label class="form-check-label" for="signature_member_two">Firma del segundo miembro de la CCA.</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="reportIddModal" tabindex="-1" aria-labelledby="reportConstancyModalLabel" aria-hidden="true" ref="reportConstancyModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="reportConstancyModalLabel">
                            <strong>{{constancy.description }}</strong>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="constancy_order_careers" value="1" v-model="constancy.order_for_careers">
                                    <label class="form-check-label" for="constancy_order_careers">Ordenar por carrera profesional</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <a :href="'/constancies/'+constancy.convocatory_modality_id+ '/' + (constancy.order_for_careers ? 1 : 0) +'/entrance'" target="_blank">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-light rounded-2">
                                                <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <strong></strong>
                                            <div class="text-muted">
                                                Constancia de ingreso
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="row mt-3" v-if="constancy.is_reserve">
                            <div class="col-md-12">
                                <a :href="'/constancies/'+constancy.convocatory_modality_id+ '/' + (constancy.order_for_careers ? 1 : 0) +'/reservation'" target="_blank">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-light rounded-2">
                                                <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <strong></strong>
                                            <div class="text-muted">
                                                Constancia de reserva de vacante
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="row mt-3" v-if="constancy.is_reserve">
                            <div class="col-md-12">
                                <a :href="'/constancies/'+constancy.convocatory_modality_id+ '/' + (constancy.order_for_careers ? 1 : 0) +'/assistance-reservation'" target="_blank">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-light rounded-2">
                                                <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <strong></strong>
                                            <div class="text-muted">
                                                Control de asistencia de constancia de reserva de vacante
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <a :href="'/constancies/'+constancy.convocatory_modality_id+ '/' + (constancy.order_for_careers ? 1 : 0) +'/assistance-entrance'" target="_blank">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-light rounded-2">
                                                <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <strong></strong>
                                            <div class="text-muted">
                                                Control de asistencia de constancia ingreso
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
    name: "EvaluationModalityComponent",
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

        const constancy = ref({
            id: null,
            description: null,
            signature_president: true,
            signature_member_one: true,
            signature_member_two: true,
            entrance_certificate_id: null,
            reservation_certificate_id: null,
            convocatory_modality_id: null,
            graduation_year_first: null,
            date_expiry_first: null,
            graduation_year_second: null,
            date_expiry_second: null,
            is_reserve: false,
            exist_second_expiry: false,
            order_for_careers: false,
            edit: false,
        });

        const constancies = ref([]);

        const searchData = ref(null);
        const query = ref("");
        const errors = ref([]);
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const descriptionEvaluationFormula = ref(null);

        const reportConstancyModal = ref(null);
        const evaluationFormulaModal = ref(null);
        const constancyModal = ref(null);

        let thisModal = null;
        let mConstancy = null;
        let rConstancy = null;

        onMounted(() => {
            getModelConstancies();
            getData();
            thisModal = new Modal(evaluationFormulaModal.value);
            mConstancy = new Modal(constancyModal.value);
            rConstancy = new Modal(reportConstancyModal.value);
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

        const showReportConstancyModal = (c) => {
            clearConstancy();
            constancy.value.is_reserve = c.modality.is_reserve ? true : false;
            constancy.value.convocatory_modality_id = c.id;
            constancy.value.description = c.convocatory.process.name + " - " + c.convocatory.name + " / " + c.modality.name;
            rConstancy.show();
        }

        const showConstancyModal = (c) => {
            clearConstancy();
            constancy.value.convocatory_modality_id = c.id;
            constancy.value.description = c.convocatory.process.name + " - " + c.convocatory.name + " / " + c.modality.name;
            
            if(c.certificate_modality)
            {
                let president = c.certificate_modality.signature_president;
                let member_one = c.certificate_modality.signature_member_one;
                let member_two = c.certificate_modality.signature_member_two;

                constancy.value.id = c.certificate_modality.id;
                constancy.value.signature_president = president ? true : false;
                constancy.value.signature_member_one = member_one ? true : false;
                constancy.value.signature_member_two = member_two ? true : false;
                constancy.value.entrance_certificate_id = c.certificate_modality.entrance_certificate_id;
                constancy.value.reservation_certificate_id = c.certificate_modality.reservation_certificate_id;
                constancy.value.graduation_year_first = c.certificate_modality.graduation_year_first;
                constancy.value.date_expiry_first = c.certificate_modality.date_expiry_first;
                constancy.value.graduation_year_second = c.certificate_modality.graduation_year_second;
                constancy.value.date_expiry_second = c.certificate_modality.date_expiry_second;
                constancy.value.edit = true;
            }
            else if(c.modality.is_reserve)
            {
                constancy.value.graduation_year_first = c.min_year_graduation;
                constancy.value.graduation_year_second = c.max_year_graduation;
                constancy.value.exist_second_expiry = c.min_year_graduation < c.max_year_graduation;
            }

            constancy.value.is_reserve = c.modality.is_reserve ? true : false;
            mConstancy.show();
        }

        const clearConstancy = () => {
            constancy.value.id = null;
            constancy.value.description = null;
            constancy.value.signature_president = true;
            constancy.value.signature_member_one = true;
            constancy.value.signature_member_two = true;
            constancy.value.entrance_certificate_id = null;
            constancy.value.reservation_certificate_id = null;
            constancy.value.graduation_year_first = null;
            constancy.value.date_expiry_first = null;
            constancy.value.graduation_year_second = null;
            constancy.value.date_expiry_second = null;
            constancy.value.is_reserve = true;
            constancy.value.exist_second_expiry = true;
            constancy.value.order_for_careers = false;
            constancy.value.edit = false;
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

        const getModelConstancies = () => {
            axios.get("/registers/entrance-certificates/getDataEnable")
                .then((response) => {
                    constancies.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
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

        const store = () => {
            let data = constancy.value;
            const loader = loading(false, tableContainer.value);
            axios.post("/evaluations/constancies", data)
                .then((response) => {
                    getData();
                    clearConstancy();
                    mConstancy.hide();
                    notyfSuccess(response.data.message);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const update = () => {
            let data = constancy.value;
            const loader = loading(false, tableContainer.value);
            axios.put("/evaluations/constancies/" + constancy.value.id, data)
                .then((response) => {
                    getData();
                    clearConstancy();
                    mConstancy.hide();
                    notyfSuccess(response.data.message);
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
            mConstancy,
            rConstancy,
            constancies,
            constancy,
            constancyModal,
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
            reportConstancyModal,
            showEvaluationFormula,
            showConstancyModal,
            showReportConstancyModal,
            notyfError,
            dateFormat,
            store,
            update,
            getData,
            search,
            destroy,
        };
    },
};
</script>
