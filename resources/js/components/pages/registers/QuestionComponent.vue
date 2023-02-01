<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Preguntas</strong></h3>
            </div>
        </div>

        <hr />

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
                        <input type="text" class="form-control" placeholder="Buscar por pregunta" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body" ref="tableContainer">
                        <table class="table table-hover">
                            <thead>
                                <tr class="text-center">
                                    <th># Orden</th>
                                    <th style="text-align: justify">Pregunta</th>
                                    <th>Orientación - Alternativas</th>
                                    <th>Tipo de Pregunta</th>
                                    <th>Tipo de Respuesta</th>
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
                                    <td> {{ question.orientation ? 'HORIZONTAL' : 'VERTICAL'}} </td>
                                    <td> {{ question.type ? 'ABIERTA' : 'CERRADA'}} </td>
                                    <td> {{ question.type_alternative ? 'MULTIPLE' : 'ÚNICO'}} </td>
                                    <td>
                                        <span class="badge badge-success-light" v-if="question.state == 1">PUBLICADO</span>
                                        <!-- <span class="badge badge-warning-light" v-else-if="question.state == 2">DESPUBLICADO</span> -->
                                        <span class="badge badge-danger-light" v-else>INHABILITADO</span>
                                    </td>
                                    <td class="table-action">
                                        <a :href="'/registers/questions/'+question.id+'/alternatives'" v-if="question.type != 1">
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
                                <div class="mb-3 col-md-6">
                                    <label for="orientation" class="form-label">Mostrar alternativas de forma:</label>
                                    <select class="form-select" v-model="question.orientation"  :class="{ 'is-invalid': errors.orientation }">
                                        <option selected value="0">VERTICAL</option>
                                        <option selected value="1">HORIZONTAL</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.orientation">
                                        {{ errors.orientation[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="type" class="form-label">Tipo de pregunta:</label>
                                    <select class="form-select" v-model="question.type"  :class="{ 'is-invalid': errors.type }">
                                        <option selected value="0">CERRADA</option>
                                        <option selected value="1">ABIERTA</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type">
                                        {{ errors.type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3" :class="[condition ? 'col-md-6' : 'col-md-12']">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="question.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">PUBLICADO</option>
                                        <!-- <option selected value="2">DESPUBLICADO</option> -->
                                        <option selected value="0">INHABILITADO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="question.type == 0">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" value="1" v-model="question.type_alternative">
										<label class="form-check-label" for="flexSwitchCheckChecked">Multiples respuestas</label>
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
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";

export default {
    name: "QuestionComponent",
    setup() {
        const questions = ref({});
        const question = ref({
            id: null,
            ask: null,
            order: null,
            orientation: null,
            type: false,
            type_alternative: null,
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
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const questionModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(questionModal.value);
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
                question.value.id = data.id;
                question.value.ask = data.ask;
                question.value.order = data.order;
                question.value.orientation = data.orientation;
                question.value.type_alternative = data.type_alternative ? true : false;
                question.value.type = data.type;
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
            question.value.type_alternative = false;
            question.value.state = null;
            question.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/questions/alldata?page=" +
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
                .post("/registers/questions", data)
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
                .put("/registers/questions/" + data.id, data)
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
            axios.post("/registers/questions/search", {ask: searchData.value})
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
                        .delete("/registers/questions/" + id)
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
            questions,
            question,
            searchData,
            pagination,
            query,
            errors,
            questionModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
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
