<template>
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Modalidades de Admisión</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-primary" @click="showModal(0)" v-if="convocatory.state">
                            <i class="fas fa-circle-plus"></i>
                            AGREGAR
                        </button>
                    </div>

                    <div class="col-7 col-md-6">
                        <div class="input-group d-flex justify-content-end">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Buscar por nombre de proceso" v-model="searchData.name" @keyup.enter="search()">
                                <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive" ref="tableContainer">
                    <table class="table table-sm table-hover table-bordered">
                        <thead>
                            <tr class="text-center" style="vertical-align: middle;">
                                <th></th>
                                <th style="width: 500px;">Modalidad</th>
                                <th>Meta de inscripciones</th>
                                <th>Lugares de Inscripción</th>
                                <!-- <th>Fecha de Examen</th> -->
                                <th>Año de graduación</th>
                                <th>Tipo de evaluación</th>
                                <th>Configuración</th>
                                <!-- <th colspan="2">Fecha de regularización de documentos</th>
                                <th colspan="2">Fecha de entrega de constancia de ingreso</th> -->
                                <!-- <th>Estado</th> -->
                                <th colspan="3" v-if="convocatory.state">Acciones</th>
                                <th v-else></th>
                            </tr>
                            <!-- <tr class="text-center" style="vertical-align: middle;">
                                <th>Mínimo</th>
                                <th>Máximo</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                            </tr> -->
                        </thead>
                        <tbody class="text-center">
                            <tr v-for="(m, i) in data" :key="i" :class="{'bgGreenLight': (cmId == m.id) && stateConfig}">
                                <td class="table-action">
                                    <template v-for="s in m.state">
                                        <i class="fas fa-circle ms-1" v-if="s.value" :style="{color: stateColor[s.code]}" :key="s.code"></i>
                                    </template>
                                </td>
                                <td>{{ m.modality.name }}</td>
                                <td>{{ m.goal }}</td>
                                <td>
                                    <span v-for="(p, j) in m.places" :key="j" class="badge ms-1" :class="bgBadge[j]">{{ p.name }}</span>
                                </td>
                                <!-- <td>{{ dateFormat(m.exam_date, 'DD/MM/YYYY') }}</td> -->
                                <td>[{{ m.min_year_graduation }} , {{ m.max_year_graduation }}]</td>
                                <td>
                                    <span v-if="m.admission_type"> 
                                        <div class="badge bg-primary">PUNTAJE MÍNIMO</div>
                                    </span>
                                    <span v-else> 
                                        <div class="badge bg-secondary">ORDEN DE MÉRITO</div>
                                    </span>
                                </td>
                                <td class="table-action">
                                    <a @click.prevent="changeStateConfigFn(m)">
                                        <vue-feather
                                            type="settings"
                                        ></vue-feather>
                                    </a>
                                </td>
                                <td class="table-action">
                                    <a href="#" title="Editar" @click.prevent="showModal(2, m, i)">
                                        <vue-feather
                                            type="eye"
                                        ></vue-feather>
                                    </a>
                                </td>
                                <td class="table-action" v-if="convocatory.state">
                                    <a
                                        href="#"
                                        title="Editar"
                                        @click.prevent="
                                            showModal(1, m, i)
                                        "
                                    >
                                        <vue-feather
                                            type="edit-2"
                                        ></vue-feather>
                                    </a>
                                </td>
                                <td class="table-action" v-if="convocatory.state">
                                    <a
                                        href="#"
                                        title="Eliminar"
                                        @click.prevent="
                                            destroy(convocatory.id)
                                        "
                                    >
                                        <vue-feather
                                            type="trash"
                                        ></vue-feather>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <strong>Leyenda:</strong>
                <hr>
                <div class="d-flex justify-content-between">
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[1]}"></i> Inscripción
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[2]}"></i> Evaluación
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[3]}"></i> Regularización de Documentos
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[4]}"></i> Entrega de constancias
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[5]}"></i> Esperando fechas
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[0]}"></i> Culminado
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="modalityIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" aria-labelledby="modalityModalLabel" ref="modalityModal" >
            <div class="modal-dialog">
                <div class="modal-content">
                    <form
                        @submit.prevent="
                            condition
                                ? update()
                                : store()
                        "
                        ref="formContainer"
                    >
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalityModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} modalidad {{condition ? '('+modality.name+')' : ''}}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="modality_id" class="form-label">Modalidad de admisión:</label>
                                    <select class="form-select" v-model="dataModality.modality_id"  :class="{ 'is-invalid': errors.modality_id }">
                                        <option v-for="(r, i) in modalities" :value="r.id" :key="i">{{ r.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.modality_id">
                                        {{ errors.modality_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="exam_date" class="form-label">Fecha de Examen</label>
                                    <input type="date" v-model="dataModality.exam_date" class="form-control" id="exam_date" :class="{ 'is-invalid': errors.exam_date }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_date">
                                        {{ errors.exam_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="goal" class="form-label">Meta de inscripciones</label>
                                    <input type="text" v-model="dataModality.goal" class="form-control" id="goal" :class="{ 'is-invalid': errors.goal }"/>
                                    <div class="invalid-feedback" v-if="errors.goal">
                                        {{ errors.goal[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="min_year_graduation" class="form-label">Mínimo año de egreso</label>
                                    <input type="text" v-model="dataModality.min_year_graduation" class="form-control" id="min_year_graduation" :class="{ 'is-invalid': errors.min_year_graduation }"/>
                                    <div class="invalid-feedback" v-if="errors.min_year_graduation">
                                        {{ errors.min_year_graduation[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="max_year_graduation" class="form-label">Máximo año de egreso</label>
                                    <input type="text" v-model="dataModality.max_year_graduation" class="form-control" id="max_year_graduation" :class="{ 'is-invalid': errors.max_year_graduation }"/>
                                    <div class="invalid-feedback" v-if="errors.max_year_graduation">
                                        {{ errors.max_year_graduation[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="admission_type" class="form-label">Tipo de evaluación:</label>
                                    <select class="form-select" v-model="dataModality.admission_type"  :class="{ 'is-invalid': errors.admission_type }">
                                        <option value="1">PUNTAJE MÍNIMO</option>
                                        <option value="0">ORDEN DE MÉRITO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.admission_type">
                                        {{ errors.admission_type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="evaluation_formula_id" class="form-label">Formula de evaluación:</label>
                                    <select class="form-select" v-model="dataModality.evaluation_formula_id"  :class="{ 'is-invalid': errors.evaluation_formula_id }">
                                        <option v-for="(ef, i) in evaluationFormulas" :value="ef.id" :key="i">
                                            PTE = {{ ef.formula }} / (en caso de empate {{ ef.tie_variable ? ' utilizar ' + ef.tie_variable : 'ambos ingresan' }}).
                                        </option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.evaluation_formula_id">
                                        {{ errors.evaluation_formula_id[0] }}
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2" style="font-weight: bold;">
                                    <label for="document_regularization_date w-100" class="form-label">REGULARIZACIÓN DE DOCUMENTOS</label>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_date_documents" class="form-label">Fecha de Inicio</label>
                                    <input type="datetime-local" v-model="dataModality.start_date_documents" class="form-control" id="start_date_documents" :class="{ 'is-invalid': errors.start_date_documents }" :min="dataModality.exam_date+'T23:59:59'" :max="dataModality.end_date_documents" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.start_date_documents">
                                        {{ errors.start_date_documents[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_date_documents" class="form-label">Fecha de Finalización</label>
                                    <input type="datetime-local" v-model="dataModality.end_date_documents" class="form-control" id="end_date_documents" :class="{ 'is-invalid': errors.end_date_documents }" :min="dataModality.start_date_documents" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.end_date_documents">
                                        {{ errors.end_date_documents[0] }}
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2" style="font-weight: bold;">
                                    <label for="document_regularization_date" class="form-label">ENTREGA DE CONSTANCIAS DE INGRESO</label>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_date_constancies" class="form-label">Fecha de Inicio</label>
                                    <input type="datetime-local" v-model="dataModality.start_date_constancies" class="form-control" id="start_date_constancies" :class="{ 'is-invalid': errors.start_date_constancies }" :min="dataModality.exam_date" :max="dataModality.end_date_constancies" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.start_date_constancies">
                                        {{ errors.start_date_constancies[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_date_constancies" class="form-label">Fecha de Finalización</label>
                                    <input type="datetime-local" v-model="dataModality.end_date_constancies" class="form-control" id="end_date_constancies" :class="{ 'is-invalid': errors.end_date_constancies }" :min="dataModality.start_date_constancies" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.end_date_constancies">
                                        {{ errors.end_date_constancies[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                {{ condition ? "Modificar" : "Guardar" }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="cronogramIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" aria-labelledby="cronogramModalLabel" ref="cronogramModal" >
            <div class="modal-dialog">
                <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="cronogramModalLabel">Modalidad ({{ dataModality.name }})</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Fecha de examen</label>
                                    <div>{{ dataModality.exam_date }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Meta de inscripciones</label>
                                    <div>{{ dataModality.goal }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Mínimo año de egreso</label>
                                    <div>{{ dataModality.min_year_graduation }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Máximo año de egreso</label>
                                    <div>{{ dataModality.max_year_graduation }}</div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="" style="font-weight: bold;">Tipo de evaluación</label>
                                    <div>{{ dataModality.admission_type == 1 ? 'PUNTAJE MÍNIMO' : 'ORDEN DE MÉRITO' }}</div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="" style="font-weight: bold;">Formula de evaluación</label>
                                    <div v-if="dataModality.evaluation_formula">
                                        PTE = {{ dataModality.evaluation_formula.formula }} / (en caso de empate 
                                        {{ dataModality.evaluation_formula.tie_variable ? ' utilizar ' + dataModality.evaluation_formula.tie_variable : 'ambos ingresan' }}).
                                    </div>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for="" style="font-weight: bold;">REGULARIZACIÓN DE DOCUMENTOS</label>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Fecha de inicio</label>
                                    <div>{{ dataModality.start_date_documents }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Fecha de finalización</label>
                                    <div>{{ dataModality.end_date_documents }}</div>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for="" style="font-weight: bold;">ENTREGA DE CONSTANCIAS DE INGRESO</label>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Fecha de inicio</label>
                                    <div>{{ dataModality.start_date_constancies }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="" style="font-weight: bold;">Fecha de finalización</label>
                                    <div>{{ dataModality.end_date_constancies }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                        </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { ref, onMounted } from "vue";
    import { useLoading } from "vue-loading-overlay";
    import { Modal } from "bootstrap";
    import moment from 'moment';

    export default {
        name: "ConvocatoryModalityComponent",
        props: {
            convocatory: Object,
            stateConfig: Boolean,
            modality: Object,
        },
        emits: ["changeStateConfig"],
        setup(props, context) {
            const data = ref({});
            const bgBadge = ref(['badge-primary-light', 'badge-success-light', 'badge-info-light', 'badge-secondary-light', 'badge-warning-light', 'badge-dark-light']);
            const modalities = ref([]);
            const evaluationFormulas = ref([]);
            const places = ref([]);
            const searchData = ref({
                name: null,
            });
            const stateColor = ref(['#CB4335', '#1D8348', '#F1C40F', '#E67E22', '#2E86C1', '#283747']);
            const dataModality = ref({
                id: null,
                name: null,
                exam_date: null,
                goal: null,
                admission_type: null,
                start_date_documents: null,
                end_date_documents: null,
                start_date_constancies: null,
                end_date_constancies: null,
                order: null,
                convocatory_id: props.convocatory.id,
                modality_id: null,
                modality_name: null,
                min_year_graduation: null,
                max_year_graduation: null,
                evaluation_formula: null,
                evaluation_formula_id: null,
                places: null,
                state: null,
                created_at: null,
                updated_at: null,
                indice: null,
            });
            const pagination = ref({
                current_page: null,
                last_page: null,
                path: null,
                from: null,
                to: null,
                total: null,
            });
            const config = ref(false);
            const query = ref("");
            const errors = ref({});
            const condition = ref(null); /* 1: edit; 2: save; 3: search */
            const formContainer = ref(null);
            const tableContainer = ref(null);
            const $loading = useLoading();
            const modalityModal = ref(null);
            const cronogramModal = ref(null);
            const cmId = ref(props.modality.cm_id);

            let thisModal = null;
            let showCronogramModal = null;

            onMounted(() => {
                getData();
                getmodalities();
                getplaces();
                getEvaluationFormulas();
                thisModal = new Modal(modalityModal.value);
                showCronogramModal = new Modal(cronogramModal.value);
            });

            const changeStateConfigFn = (m) => {
                cmId.value = m.id;
                let data = {
                    cm_id: m.id, 
                    modality_id: m.modality_id, 
                    name: m.modality.name, 
                    type: m.modality.type,
                    culminated_evaluation: m.state[1].culminated,
                    is_reserve: m.modality.is_reserve
                };

                context.emit("changeStateConfig", data);
            }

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

            const showModal = (c, data = null, i = null) => {
                clear();
                condition.value = c;
                if(c == 1 || c == 2){
                    dataModality.value.id = data.id;
                    dataModality.value.name = data.modality.abbreviature;
                    dataModality.value.goal = data.goal;
                    dataModality.value.admission_type = data.admission_type;
                    dataModality.value.start_date_documents = data.start_date_documents;
                    dataModality.value.end_date_documents = data.end_date_documents;
                    dataModality.value.exam_date = data.exam_date;
                    dataModality.value.start_date_constancies = data.start_date_constancies;
                    dataModality.value.end_date_constancies = data.end_date_constancies;
                    dataModality.value.convocatory_id = data.convocatory_id;
                    dataModality.value.modality_id = data.modality_id;
                    dataModality.value.min_year_graduation = data.min_year_graduation;
                    dataModality.value.max_year_graduation = data.max_year_graduation;
                    dataModality.value.evaluation_formula_id = data.evaluation_formula_id;
                    dataModality.value.evaluation_formula = data.evaluation_formula;
                    dataModality.value.state = data.state;
                    dataModality.value.indice = i;
                    dataModality.value.places = data.places;

                    if(c == 1) thisModal.show();
                    else showCronogramModal.show();

                }else thisModal.show();
            };

            const clear = () => {
                condition.value = null;
                errors.value = {};
                dataModality.value.id = null;
                dataModality.value.name = null;
                dataModality.value.goal = null;
                dataModality.value.admission_type = null;
                dataModality.value.start_date_documents = null;
                dataModality.value.end_date_documents = null;
                dataModality.value.exam_date = null;
                dataModality.value.start_date_constancies = null;
                dataModality.value.end_date_constancies = null;
                dataModality.value.modality_id = null;
                dataModality.value.min_year_graduation = null;
                dataModality.value.max_year_graduation = null;
                dataModality.value.evaluation_formula_id = null;
                dataModality.value.state = null;
                dataModality.value.indice = null;
            };

            const dateFormat = (date, format) => {
                return moment(date).format(format);
            };

            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios
                    .get(
                        "/opening/convocatories/"+props.convocatory.id+"/modalities/alldata"
                    )
                    .then((response) => {
                        data.value = response.data;
                        loader.hide();
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loader.hide();
                    });
            };

            const getmodalities = () => {
                axios
                    .get("/opening/processes/"+props.convocatory.process.id+"/modalities")
                    .then((response) => {
                        modalities.value = response.data;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                    });
            }

            const getEvaluationFormulas = () => {
                axios
                    .get("/registers/evaluation-formulas/get-data-enable")
                    .then((response) => {
                        evaluationFormulas.value = response.data;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                    });
            }

            const getplaces = () => {
                axios
                    .get("/registers/places/get-data-enable")
                    .then((response) => {
                        places.value = response.data;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                    });
            }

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

            const store = () => {
                const loader = loading(false, formContainer.value);
                axios
                .post("/opening/convocatories/"+props.convocatory.id+"/modalities", dataModality.value)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getmodalities();
                    clear();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
            };

            const update = () => {
                const loader = loading(null, formContainer.value);
                axios
                    .put("/opening/convocatories/modalities/"+dataModality.value.id+"/", dataModality.value)
                    .then((response) => {
                        getData();
                        clear();
                        notyfSuccess(response.data.message);
                        loader.hide();
                        thisModal.hide();
                    })
                    .catch((error) => {
                        if (error.response.status === 422) errors.value = error.response.data.errors;
                        else notyfError();
                        loader.hide();
                    });
            };

            const search = () => {
                const loader = loading(false, tableContainer.value);
                axios.post("/registers/modalities/"+props.convocatory.id+"/payment-types/search", {name: searchData.value.name})
                    .then((response) => {
                        data.value = response.data.data;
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
                        axios({
                            method: 'DELETE',
                            url: "/opening/convocatories/"+props.convocatory.id+"/modalities/delete",
                            data: {
                                payment_type_id: id,
                            }
                        }).then(response => {
                            clear();
                            getData();
                            getmodalities();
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
                data,
                stateColor,
                places,
                modalities,
                dataModality,
                searchData,
                pagination,
                query,
                errors,
                modalityModal,
                cronogramModal,
                thisModal,
                showCronogramModal,
                condition,
                formContainer,
                tableContainer,
                config,
                cmId,
                bgBadge,
                evaluationFormulas,
                changeStateConfigFn,
                notyfError,
                showModal,
                clear,
                dateFormat,
                getData,
                store,
                update,
                search,
                destroy,
            };
        },
    };
</script>

<style scoped>
    .bgGreenLight{
        background: #FCF3CF;
    }
</style>

