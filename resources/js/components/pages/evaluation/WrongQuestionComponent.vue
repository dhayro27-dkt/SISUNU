<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Preguntas incorrectas</h5>
            </div>
            <div class="card-body">
                
                <div class="row" v-if="state">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-primary mb-3" @click="showModal()">
                            <i class="fas fa-circle-plus"></i>
                            Agregar
                        </button>
                    </div>

                    <div class="col-7 col-md-6">
                        <!-- <div class="input-group mb-3 d-flex justify-content-end">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Número de pregunta" v-model="searchData" @keyup.enter="search()">
                                <button class="btn btn-primary" type="button" @click="search()"> <i class="fas fa-search"></i> Buscar</button>
                            </div>
                        </div> -->
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 order-2 order-sm-1" id="tableId">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th>Area</th>
                                        <th>Número de Pregunta</th>
                                        <th>Puntaje de la pregunta</th>
                                        <th>Motivo</th>
                                        <th v-if="state">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(wrongQuestion, i) in wrongQuestions" :key="i">
                                        <td> {{ wrongQuestion.area.name }} </td>
                                        <td> {{ wrongQuestion.question_number }} </td>
                                        <td> {{ wrongQuestion.question_score }} </td>
                                        <td style="text-align: justify;" v-html="wrongQuestion.reason"></td>
                                        <td class="table-action" v-if="state">
                                            <a href="#" title="Eliminar" @click.prevent="destroy(wrongQuestion.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="wrongQuestions.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="searchData === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="wrongQuestionIdModal" tabindex="-1" aria-labelledby="wrongQuestionModalLabel" aria-hidden="true" ref="wrongQuestionModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="wrongQuestionModalLabel">Agregar pregunta incorrecta</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="areas" class="form-label">Areas</label>
                                    <select v-model="wrongQuestion.areas" class="form-control" id="areas" :class="{ 'is-invalid': errors.areas }" style="height:105px;" multiple>
                                        <option v-for="(a, i) in areas" :value="a.id" :key="i">{{ a.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.areas">
                                        {{ errors.areas[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="question_number" class="form-label">Número de pregunta</label>
                                    <input type="text" v-model="wrongQuestion.question_number" class="form-control" id="question_number" :class="{ 'is-invalid': errors.question_number }"/>
                                    <div class="invalid-feedback" v-if="errors.question_number">
                                        {{ errors.question_number[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="question_score" class="form-label">Puntaje de pregunta</label>
                                    <select v-model="wrongQuestion.question_score" class="form-control" id="question_score" :class="{ 'is-invalid': errors.question_score }">
                                        <option :value="scores.correct_score">{{ scores.correct_score }}</option>
                                        <option :value="scores.incorrect_score">{{ scores.incorrect_score }}</option>
                                        <option :value="scores.blank_score">{{ scores.blank_score }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.question_score">
                                        {{ errors.question_score[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="reason" class="form-label">Motivo</label>
                                    <textarea class="form-control" v-model="wrongQuestion.reason"></textarea>
                                    <div class="invalid-feedback" v-if="errors.reason">
                                        {{ errors.reason[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Agregar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { ClassicEditor } from '@ckeditor/ckeditor5-editor-classic';

import { Essentials } from '@ckeditor/ckeditor5-essentials';
import { Bold, Italic } from '@ckeditor/ckeditor5-basic-styles';
import { Paragraph } from '@ckeditor/ckeditor5-paragraph';

export default {
    name: "WrongQuestionComponent",
    props: {
        exam_id: Number,
        state: Number
    },
    setup(props) {
        const wrongQuestions = ref([]);
        const wrongQuestion = ref({
            id: null,
            question_number: null,
            question_score: null,
            areas: [],
            reason: '',
            exam_id: props.exam_id,
            state: 1,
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
        const scores = ref([]);
        const areas = ref([]);
        const searchData = ref(null);
        const errors = ref({});
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const wrongQuestionModal = ref(null);

        const editor = ref(ClassicEditor);
        const editorConfig = ref({
            plugins: [
                Essentials,
                Bold,
                Paragraph,
            ],

            toolbar: {
                items: [
                    'undo',
                    'redo',
                    'bold',
                ]
            }
        });

        let thisModal = null;

        onMounted(() => {
            getData();
            getAreas();
            getDataScoreExam();
            thisModal = new Modal(wrongQuestionModal.value);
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

        const notyfError = (error = "Sucedió un error...") => {
            notyf.error({
                message: error,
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

        const showModal = () => {
            clear();
            thisModal.show();
        };

        const clear = () => {
            errors.value = {};
            wrongQuestion.value.id = null;
            wrongQuestion.value.question_number = null;
            wrongQuestion.value.question_score = null;
            wrongQuestion.value.areas = [];
            wrongQuestion.value.reason = '';
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/wrong-questions/"+props.exam_id+"/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    wrongQuestions.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getAreas = () => {
            axios.get("/exams/" + props.exam_id + "/getAreasEnabled")
                .then((response) => {
                    areas.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getDataScoreExam = () => {
            axios.get("/exams/" + props.exam_id + "/getDataScoreExam")
                .then((response) => {
                    scores.value = response.data;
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

        const store = () => {
            const loader = loading(false, formContainer.value);
            axios.post("/exams/wrong-questions/store", wrongQuestion.value)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clear();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
        };

        const search = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/exams/wrong-questions/"+props.exam_id+"/search", {fullname: searchData.value})
                .then((response) => {
                    wrongQuestions.value = response.data.data;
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
                    axios.delete("/exams/wrong-questions/" + id + "/destroy")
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
            areas,
            scores,
            wrongQuestions,
            wrongQuestion,
            searchData,
            pagination,
            errors,
            wrongQuestionModal,
            thisModal,
            formContainer,
            tableContainer,
            editor,
            editorConfig,
            notyfError,
            showModal,
            clear,
            getData,
            store,
            search,
            destroy,
        };
    },
};
</script>
