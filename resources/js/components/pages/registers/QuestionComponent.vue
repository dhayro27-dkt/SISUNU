<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Preguntas</strong></h3>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="col-sm-6">
                <div class="d-flex justify-content-between">
                    <button class="btn btn-primary mb-3 me-3" @click="showModal(0)">
                        <i class="fas fa-circle-plus"></i>
                        NUEVO
                    </button>

                    <button class="btn btn-secondary mb-3" @click="showModalSimulation(0)">
                        <i class="fas fa-circle-plus"></i>
                        SIMULACIÓN
                    </button>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="input-group mb-3 d-flex justify-content-end">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por pregunta" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-header ">
                        <div class="float-end">
                            <form class="row g-2">
                                <div class="col-auto">
                                    <select class="form-select form-select-sm bg-light border-0" v-model="mode" @change="redirectToUrl()">
                                        <option value="admission">Admisión</option>
                                        <option value="cepreunu">Cepreunu</option>
                                        <option value="simulacrum">Simulacro</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                        <!-- <h5 class="card-title mb-0">Registros</h5> -->
                    </div>
                    <div class="card-body pt-0" ref="tableContainer">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th># Orden</th>
                                        <th style="text-align: justify">Pregunta</th>
                                        <th>Tipo de Pregunta</th>
                                        <th>Orientación - Alternativas</th>
                                        <th>Selección de Alternativas</th>
                                        <!-- <th>Tipo de inscripción</th> -->
                                        <th>Tipo de inscripción</th>
                                        <th>Estado</th>
                                        <th>Alternativas</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(question, i) in questions"
                                        :key="i"
                                    >
                                        <td> {{ question.order }} </td>
                                        <td style="text-align: justify"> {{ question.ask }} </td>
                                        <td> {{ question.type ? 'ABIERTA' : 'CERRADA'}} </td>
                                        <td> {{ question.type ? '' : question.orientation ? 'HORIZONTAL' : 'VERTICAL' }} </td>
                                        <td> {{ question.type ? '' :  question.type_alternative ? 'MULTIPLE' : 'ÚNICA'}} </td>
                                        <!-- <td>
                                            <template v-for="it in question.inscription_type">
                                                <span class="badge badge-primary-light" v-if="it === 'admission'">ADMISIÓN</span>
                                                <span class="badge badge-secondary-light" v-if="it === 'cepreunu'">CEPREUNU</span>
                                                <span class="badge badge-info-light" v-if="it === 'simulacrum'">SIMULACRO</span>
                                            </template>
                                        </td> -->
                                        <td>
                                            <span v-if="question.inscription_type == 1">Presencial</span>
                                            <span v-if="question.inscription_type == 2">Virtual</span>
                                            <span v-if="question.inscription_type == 3">Presencial y Virtual</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="question.state == 1">PUBLICADO</span>
                                            <span class="badge badge-warning-light" v-else-if="question.state == 2">DESPUBLICADO</span>
                                            <span class="badge badge-danger-light" v-else>INHABILITADO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/registers/' + mode + '/questions/'+question.id+'/alternatives'">
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, question, i)
                                                "
                                            >
                                                <vue-feather
                                                    type="edit-2"
                                                ></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a
                                                href="#"
                                                title="Eliminar"
                                                @click.prevent="
                                                    destroy(question.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="questions.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="questionIdModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true" ref="questionModal">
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
                            <h5 class="modal-title" id="questionModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Pregunta</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="ask" class="form-label">Pregunta</label>
                                    <input type="text" v-model="question.ask" class="form-control" id="ask" :class="{ 'is-invalid': errors.ask }"/>
                                    <div class="invalid-feedback" v-if="errors.ask">
                                        {{ errors.ask[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="condition">
                                    <label for="order" class="form-label">N° de Orden</label>
                                    <input type="text" v-model="question.order" class="form-control" id="order" :class="{ 'is-invalid': errors.order }"/>
                                    <div class="invalid-feedback" v-if="errors.order">
                                        {{ errors.order[0] }}
                                    </div>
                                </div>
                                <div class="mb-3" :class="{'col-md-6': (condition && question.type == 0), 'col-md-12': question.type == 1}">
                                    <label for="type" class="form-label">Tipo de pregunta:</label>
                                    <select class="form-select" v-model="question.type"  id="type" :class="{ 'is-invalid': errors.type }" @change="(() => {question.orientation = null;})">
                                        <option selected value="0">CERRADA</option>
                                        <option value="1">ABIERTA</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type">
                                        {{ errors.type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="question.type == 0">
                                    <label for="orientation" class="form-label">Mostrar alternativas de forma:</label>
                                    <select class="form-select" v-model="question.orientation" id="orientation"  :class="{ 'is-invalid': errors.orientation }">
                                        <option selected value="0">VERTICAL</option>
                                        <option value="1">HORIZONTAL</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.orientation">
                                        {{ errors.orientation[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="question.type == 0">
                                    <label for="type_alternative" class="form-label">Selección de alternativas:</label>
                                    <select class="form-select" v-model="question.type_alternative" id="type_alternative"  :class="{ 'is-invalid': errors.type_alternative }">
                                        <option selected value="0">ÚNICA</option>
                                        <option value="1">MÚLTIPLE</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type_alternative">
                                        {{ errors.orientation[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="question.state" id="state" :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">PUBLICADO</option>
                                        <option value="2">DESPUBLICADO</option>
                                        <option value="0">INHABILITADO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="inscription_type" class="form-label">Tipo de inscripción</label>
                                    <select class="form-select" v-model="question.inscription_type" id="inscription_type" :class="{ 'is-invalid': errors.inscription_type }">
                                        <option selected value="1">PRESENCIAL</option>
                                        <option value="2">VIRTUAL</option>
                                        <option value="3">PRESENCIAL Y VIRTUAL</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.inscription_type">
                                        {{ errors.inscription_type[0] }}
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label for="mode" class="form-label">Mostrar las preguntas en la inscripción de:</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="mode_1" value="admission" v-model="question.mode">
                                                <label class="form-check-label" for="mode_1">Admisión</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="mode_2" value="cepreunu" v-model="question.mode">
                                                <label class="form-check-label" for="mode_2">Cepreunu</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="mode_3" value="simulacrum" v-model="question.mode">
                                                <label class="form-check-label" for="mode_3">Simulacro</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-2" style="color: #DD4045; font-size: 11.5px" v-if="errors.mode">
                                        {{ errors.mode[0] }}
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
        <div class="modal fade" id="questionIdModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true" ref="simulationModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="questionModalLabel">Simulación de las Preguntas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-end mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" v-model="inscription_type" checked="">
                                <label class="form-check-label" for="flexSwitchCheckChecked">{{ inscription_type ? 'Presencial' : 'Virtual' }}</label>
                            </div>
                        </div>
                        <QuestionSimulatedComponent :mode="mode" :inscription_type="inscription_type" v-if="inscription_type"></QuestionSimulatedComponent>
                        <QuestionSimulatedComponent :mode="mode" :inscription_type="inscription_type" v-else></QuestionSimulatedComponent>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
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
import QuestionSimulatedComponent from "./QuestionSimulatedComponent.vue";

export default {
    name: "QuestionComponent",
    components: {QuestionSimulatedComponent},
    props: {
        mode: String
    },
    setup(props) {
        const questions = ref({});
        const question = ref({
            id: null,
            ask: null,
            order: null,
            orientation: null,
            type: false,
            type_alternative: null,
            mode: [],
            inscription_type: null,
            state: null,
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
        const inscription_type = ref(true);
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const questionModal = ref(null);
        const simulationModal = ref(null);
        let thisModal = null;
        let thisModalSimulation = null;
        const mode = ref(props.mode);
        onMounted(() => {
            getData();
            thisModal = new Modal(questionModal.value);
            thisModalSimulation = new Modal(simulationModal.value);
        });

        const redirectToUrl = () => {
            window.location.href = '/registers/' + mode.value + '/questions';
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
        const showModalSimulation = () => {
            thisModalSimulation.show();
        }

        const showModal = (c, data = null, i = null) => {
            clear();
            condition.value = c;
            thisModal.show();
            if(c){
                question.value.id = data.id;
                question.value.ask = data.ask;
                question.value.order = data.order;
                question.value.orientation = data.orientation;
                question.value.type_alternative = data.type_alternative;
                question.value.type = data.type;
                question.value.mode = data.mode;
                question.value.inscription_type = data.inscription_type;
                question.value.state = data.state;
                question.value.indice = i;
            }
        };
        const clear = () => {
            condition.value = null;
            errors.value = {};
            question.value.id = null;
            question.value.ask = null;
            question.value.order = null;
            question.value.orientation = null;
            question.value.type = null;
            question.value.mode = [];
            question.value.inscription_type = null;
            question.value.type_alternative = false;
            question.value.state = null;
            question.value.indice = null;
        };
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/" + mode.value + "/questions/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    questions.value = response.data.data;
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
        const store = () => {
            let data = question.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/" + mode.value + "/questions", data)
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
                    else notyfError();
                    loader.hide();
                });
        };
        const update = () => {
            let data = question.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/" + mode.value + "/questions/" + data.id, data)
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
            axios.post("/registers/" + mode.value + "/questions/search", {ask: searchData.value})
                .then((response) => {
                    questions.value = response.data.data;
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
                        .delete("/registers/" + mode.value + "/questions/" + id)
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
            mode,
            questions,
            question,
            searchData,
            pagination,
            query,
            errors,
            questionModal,
            thisModal,
            simulationModal,
            thisModalSimulation,
            condition,
            formContainer,
            tableContainer,
            inscription_type,
            redirectToUrl,
            notyfError,
            showModal,
            showModalSimulation,
            clear,
            getData,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>