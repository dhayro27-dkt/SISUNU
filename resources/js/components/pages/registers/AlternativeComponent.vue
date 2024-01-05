<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{question.ask}}</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por alternativa" v-model="searchData.choice" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th># Orden</th>
                                        <th style="text-align: justify">Alternativa</th>
                                        <th>Siguiente Pregunta</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(alternative, i) in alternatives"
                                        :key="i"
                                    >
                                        <td> {{ alternative.order }} </td>
                                        <td style="text-align: justify"> {{ alternative.choice }} </td>
                                        <td> {{ alternative.exist_other_question ? alternative.other_question.ask.toLowerCase() : ''}} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="alternative.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, alternative, i)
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
                                                    destroy(alternative.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="alternatives.length == 0">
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
        <div class="modal fade" id="alternativeIdModal" tabindex="-1" aria-labelledby="alternativeModalLabel" aria-hidden="true" ref="alternativeModal">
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
                            <h5 class="modal-title" id="alternativeModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Alternativa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="choice" class="form-label">Alternativa</label>
                                    <input type="text" v-model="alternative.choice" class="form-control" id="choice" :class="{ 'is-invalid': errors.choice }"/>
                                    <div class="invalid-feedback" v-if="errors.choice">
                                        {{ errors.choice[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="other_question_id" class="form-label">Siguiente Pregunta:</label>
                                    <select class="form-select" v-model="alternative.other_question_id"  :class="{ 'is-invalid': errors.other_question_id }">
                                        <option value="0">Ninguna</option>
                                        <option v-for="(q, i) in questions" :value="q.id" :key="i">{{ q.ask.toLowerCase() }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.other_question_id">
                                        {{ errors.other_question_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="condition">
                                    <label for="order" class="form-label">N° de Orden</label>
                                    <input type="text" v-model="alternative.order" class="form-control" id="order" :class="{ 'is-invalid': errors.order }"/>
                                    <div class="invalid-feedback" v-if="errors.order">
                                        {{ errors.order[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="alternative.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option selected value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="inscription_type" class="form-label">Mostrar las alternativas en la inscripción de:</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="mode_1" value="admission" v-model="alternative.mode">
                                                <label class="form-check-label" for="mode_1">Admisión</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="mode_2" value="cepreunu" v-model="alternative.mode">
                                                <label class="form-check-label" for="mode_2">Cepreunu</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="mode_3" value="simulacrum" v-model="alternative.mode">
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
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
export default {
    name: "AlternativeComponent",
    props: {
        mode: String,
        question: Object
    },
    setup(props) {
        const questions = ref({});
        const alternatives = ref({});
        const searchData = ref({
            question_id: props.question.id,
            choice: null,
        });
        const alternative = ref({
            id: null,
            choice: null,
            order: null,
            mode: [],
            other_question_id: 0,
            question_id: props.question.id,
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
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const alternativeModal = ref(null);
        let thisModal = null;
        onMounted(() => {
            getData();
            getQuestions();
            thisModal = new Modal(alternativeModal.value);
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
                alternative.value.id = data.id;
                alternative.value.choice = data.choice;
                alternative.value.order = data.order;
                alternative.value.other_question_id = data.other_question_id > 0 ? data.other_question_id : 0;
                alternative.value.mode = data.mode;
                alternative.value.state = data.state;
                alternative.value.indice = i;
            }
        };
        const clear = () => {
            condition.value = null;
            errors.value = {};
            alternative.value.id = null;
            alternative.value.choice = null;
            alternative.value.order = null;
            alternative.value.other_question_id = 0;
            alternative.value.mode = [];
            alternative.value.state = 1;
            alternative.value.indice = null;
        };
        const getQuestions = () => {
            axios
                .get("/registers/" + props.mode + "/questions/"+props.question.id+"/all-data-not-published")
                .then((response) => {
                    questions.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/" + props.mode + "/questions/"+props.question.id+"/alternatives/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    alternatives.value = response.data.data;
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
            let data = alternative.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/questions/alternatives/store", data)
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
            let data = alternative.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/questions/alternatives/" + data.id + "/update", data)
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
            axios.post("/registers/" + props.mode + "/questions/alternatives/search", {choice: searchData.value.choice, question_id: searchData.value.question_id})
                .then((response) => {
                    alternatives.value = response.data.data;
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
                        .delete("/registers/questions/alternatives/" + id + "/delete")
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
            alternatives,
            alternative,
            searchData,
            pagination,
            query,
            errors,
            alternativeModal,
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