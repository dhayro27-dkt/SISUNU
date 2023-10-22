<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Exámenes</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <button class="btn btn-primary mb-3" @click="showModal(0)">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button>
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
                            <table class="table table-hover table-bordered text-center">
                                <thead style="vertical-align: middle;">
                                    <tr>
                                        <th rowspan="2">Proceso de admisión</th>
                                        <th rowspan="2">Lugar de examen</th>
                                        <th rowspan="2">Tipo de examen</th>
                                        <th colspan="3">Fecha y hora de examen</th>
                                        <th colspan="2">Horario de ingreso</th>
                                        <th colspan="3">Puntaje de preguntas</th>
                                        <th rowspan="2">Estado</th>
                                        <th rowspan="2">Control de Asistencia</th>
                                        <th rowspan="2">Gestionar</th>
                                        <th rowspan="2">Acciones</th>
                                    </tr>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Hora inicio</th>
                                        <th>Hora finalización</th>
                                        <th>Hora inicio</th>
                                        <th>Hora finalización</th>
                                        <th>Correctas</th>
                                        <th>Incorrectas</th>
                                        <th>En blanco</th>
                                    </tr>
                                </thead>
                                <tbody style="vertical-align: middle;">
                                    <tr
                                        v-for="(exam, i) in exams"
                                        :key="i"
                                    >
                                        <td> {{ exam.convocatory.process.name }} - {{ exam.convocatory.name }} </td>
                                        <td> {{ exam.exam_place.name }} </td>
                                        <td> {{ exam.exam_type }} </td>
                                        <td> {{ dateFormat(exam.exam_date, 'DD/MM/YYYY') }} </td>
                                        <td> {{ exam.exam_start_time }} </td>
                                        <td> {{ exam.exam_end_time }} </td>
                                        <td> {{ exam.entry_start_time }} </td>
                                        <td> {{ exam.entry_end_time }} </td>
                                        <td> {{ exam.correct_score }} </td>
                                        <td> {{ exam.incorrect_score }} </td>
                                        <td> {{ exam.blank_score }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="exam.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/asistencia/examen/' + exam.code" target="_blank">
                                                <vue-feather type="link-2"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/exams/'+exam.id+'/manage'">
                                                <vue-feather type="settings"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Editar" @click.prevent="showModal(1, exam, i)">
                                                <vue-feather type="edit-2"></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a href="#" title="Eliminar" @click.prevent="destroy(exam.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="exams.length == 0">
                                        <td colspan="15" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="examIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="examModalLabel" aria-hidden="true" ref="examModal">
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
                            <h5 class="modal-title" id="examModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} examen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Tipo de examen</label>
                                    <select class="form-select" v-model="exam.type"  :class="{ 'is-invalid': errors.type }" @change="getExamPlaces()">
                                        <option value="admission">ADMISIÓN</option>
                                        <option value="cepreunu">CEPREUNU</option>
                                        <option value="simulacrum">SIMULACRO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type">
                                        {{ errors.type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-8">
                                    <label for="description" class="form-label">Descripción del examen</label>
                                    <input type="text" v-model="exam.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label">Lugar de examen</label>
                                    <select class="form-select" v-model="exam.exam_place_id"  :class="{ 'is-invalid': errors.exam_place_id }" @change="getModalities()">
                                        <option :value="c.ep_id" v-for="(c, i) in exam_places" :key="i">{{ c.exam_place_name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.exam_place_id">
                                        {{ errors.exam_place_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-8">
                                    <label for="exact_location" class="form-label">Ubicación exacta del examen</label>
                                    <input type="text" v-model="exam.exact_location" class="form-control" id="exact_location" :class="{ 'is-invalid': errors.exact_location }"/>
                                    <div class="invalid-feedback" v-if="errors.exact_location">
                                        {{ errors.exact_location[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="exam.exam_place_id">
                                    <label class="form-label" :class="{'color_invalid': errors.cm_places}">Selecciona las variables para este examen:</label>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="text-center">
                                                <tr class="table-primary">
                                                    <th width="80%">Modalidad de Admisión</th>
                                                    <th width="20%" :colspan="total_variables">Variables</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(cmp, i) in cm_places" :key="cmp.cmp_id">
                                                    <td>{{ cmp.modality_name }}</td>
                                                    <td v-for="(v, j) in cmp.variables" class="text-center" style="cursor: pointer" :class="{'table-warning': v.selected}" @click="selectedVariable(i, j)">
                                                        <strong>{{ v.variable }}</strong>
                                                    </td>
                                                </tr>
                                                <tr class="text-center" v-if="cm_places.length === 0">
                                                    <td :colspan="total_variables + 1">No hay modalidades disponibles</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <strong>Fecha y hora del examen</strong>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="exam_date" class="form-label">Fecha de examen</label>
                                    <input type="date" v-model="exam.exam_date" class="form-control" id="exam_date" :class="{ 'is-invalid': errors.exam_date }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_date">
                                        {{ errors.exam_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="exam_start_time" class="form-label">Hora de inicio</label>
                                    <input type="time" v-model="exam.exam_start_time" class="form-control" id="exam_start_time" :class="{ 'is-invalid': errors.exam_start_time }" />
                                    <div class="invalid-feedback" v-if="errors.exam_start_time">
                                        {{ errors.exam_start_time[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="exam_end_time" class="form-label">Hora de finalización</label>
                                    <input type="time" v-model="exam.exam_end_time" class="form-control" id="exam_end_time" :class="{ 'is-invalid': errors.exam_end_time }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_end_time">
                                        {{ errors.exam_end_time[0] }}
                                    </div>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <strong>Horario de ingreso del examen</strong>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="entry_start_time" class="form-label">Hora de inicio</label>
                                    <input type="time" v-model="exam.entry_start_time" class="form-control" id="entry_start_time" :class="{ 'is-invalid': errors.entry_start_time }"/>
                                    <div class="invalid-feedback" v-if="errors.entry_start_time">
                                        {{ errors.entry_start_time[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="entry_end_time" class="form-label">Hora de finalización</label>
                                    <input type="time" v-model="exam.entry_end_time" class="form-control" id="entry_end_time" :class="{ 'is-invalid': errors.entry_end_time }"/>
                                    <div class="invalid-feedback" v-if="errors.entry_end_time">
                                        {{ errors.entry_end_time[0] }}
                                    </div>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <strong>Puntaje de Preguntas</strong>
                                </div>

                                <div class="mb-3 col-md-4">
                                    <label for="correct_score" class="form-label">Pregunta correcta</label>
                                    <input type="text" v-model="exam.correct_score" class="form-control" id="correct_score" :class="{ 'is-invalid': errors.correct_score }"/>
                                    <div class="invalid-feedback" v-if="errors.correct_score">
                                        {{ errors.correct_score[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="incorrect_score" class="form-label">Pregunta incorrecta</label>
                                    <input type="text" v-model="exam.incorrect_score" class="form-control" id="incorrect_score" :class="{ 'is-invalid': errors.incorrect_score }"/>
                                    <div class="invalid-feedback" v-if="errors.incorrect_score">
                                        {{ errors.incorrect_score[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="blank_score" class="form-label">Pregunta en blanco</label>
                                    <input type="text" v-model="exam.blank_score" class="form-control" id="blank_score" :class="{ 'is-invalid': errors.blank_score }"/>
                                    <div class="invalid-feedback" v-if="errors.blank_score">
                                        {{ errors.blank_score[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="total_questions" class="form-label">Total de preguntas del examen</label>
                                    <input type="text" v-model="exam.total_questions" class="form-control" id="total_questions" :class="{ 'is-invalid': errors.total_questions }"/>
                                    <div class="invalid-feedback" v-if="errors.total_questions">
                                        {{ errors.total_questions[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="academic_aptitude" class="form-label">Total de preguntas de aptitud académica</label>
                                    <input type="text" v-model="exam.academic_aptitude" class="form-control" id="academic_aptitude" :class="{ 'is-invalid': errors.academic_aptitude }"/>
                                    <div class="invalid-feedback" v-if="errors.academic_aptitude">
                                        {{ errors.academic_aptitude[0] }}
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
        const exams = ref([]);
        const cm_places = ref([]);
        const exam_places  = ref([]);
        const total_variables = ref(2);
        const exam = ref({
            id: null,
            description: null,
            exam_place_id: null,
            exact_location: null,
            exam_date: null,
            exam_start_time: null,
            exam_end_time: null,
            entry_start_time: null,
            entry_end_time: null,
            correct_score: null,
            incorrect_score: null,
            blank_score: null,
            total_questions: null,
            type: null,
            academic_aptitude: null,
            cm_places: [],
            indice: null,
            state: 1,
        });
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
        const examModal = ref(null);
        const fileModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(examModal.value);
        });

        const dataModalities = () => {
            exam.value.cm_places = [];
            exam_places.value.forEach(ep => ep.modalities.forEach(m => m.variables.forEach(v => {
                console.log(v.selected);
                if(v.selected){
                    exam.value.cm_places.push({
                        cmp_id: m.cmp_id,
                        modality_name: m.modality_name,
                        variable_id: v.v_id,
                    });
                }
            })));
        };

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
            thisModal.show();
            if(c){
                exam.value.id = data.id;
                exam.value.description = data.description;
                exam.value.exam_place_id = data.exam_place_id;
                exam.value.exam_start_time = data.exam_start_time;
                exam.value.exam_end_time = data.exam_end_time;
                exam.value.entry_start_time = data.entry_start_time;
                exam.value.entry_end_time = data.entry_end_time;
                exam.value.correct_score = data.correct_score;
                exam.value.incorrect_score = data.incorrect_score;
                exam.value.blank_score = data.blank_score;
                exam.value.total_questions = data.total_questions;
                exam.value.academic_aptitude = data.academic_aptitude;
                exam.value.state = data.state;
                exam.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = [];
            exam.value.id = null;
            exam.value.description = null;
            exam.value.exam_place_id = null;
            exam.value.exam_start_time = '09:00:00';
            exam.value.exam_end_time = '12:00:00';
            exam.value.entry_start_time = '06:30:00';
            exam.value.entry_end_time = '08:00:00';
            exam.value.correct_score = null;
            exam.value.incorrect_score = null;
            exam.value.blank_score = null;
            exam.value.total_questions = null;
            exam.value.academic_aptitude = null;
            exam.value.type = null;
            exam.value.cm_places = [];
            exam.value.state = 1;
            exam.value.indice = null;
            cm_places.value = [];
            exam_places.value.forEach(ep => ep.modalities.forEach(m => m.variables.forEach(v => v.selected = false)));
        };

        const getExamPlaces = () => {
            exam.value.exam_place_id = null;
            cm_places.value = [];
            exam.value.cm_places = [];
            exam_places.value = [];
            axios.get("/exams/" + exam.value.type + "/get-places")
                .then((response) => {
                    exam_places.value = response.data.data;
                    total_variables.value = response.data.max_variables;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getModalities = () => {
            cm_places.value = exam_places.value.find(obj => obj.ep_id === exam.value.exam_place_id).modalities;
        };

        const selectedVariable = (i, j) => {
            cm_places.value[i].variables[j].selected = !cm_places.value[i].variables[j].selected;
            dataModalities();
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/getAllData?page=" + pagination.value.current_page)
                .then((response) => {
                    exams.value = response.data.data;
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

        const fileChangedVacant = (e) => {
            exam.value.file_vacant = e.target.files[0];
        };

        const fileChangedCronogram = (e) => {
            exam.value.file_cronogram = e.target.files[0];
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const store = () => {
            let data = exam.value;
            const loader = loading(false, formContainer.value);
            axios.post("/exams", data)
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

        const showFile = (exam) => {
            // this.form.path_resolution_vacants = exam.path_resolution_vacants;
            let oldEmbed = document.getElementById('embed_file');
            let newEmbed = oldEmbed.cloneNode(true);
            newEmbed.src = exam.url_resolution_vacants;
            oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
        };

        const update = () => {
            let data = exam.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios.post("/evaluation/exam-types/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
            axios.post("/evaluation/exam-types/search", {name: searchData.value})
                .then((response) => {
                    exams.value = response.data.data;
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
                        .delete("/exams/" + id)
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
            exam_places,
            total_variables,
            cm_places,
            exams,
            exam,
            searchData,
            pagination,
            query,
            errors,
            examModal,
            fileModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            getModalities,
            getExamPlaces,
            selectedVariable,
            notyfError,
            showModal,
            showFile,
            clear,
            dateFormat,
            getData,
            fileChangedVacant,
            fileChangedCronogram,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
<style scoped>
    .color_invalid{
        color: #dd4045;
    }
</style>