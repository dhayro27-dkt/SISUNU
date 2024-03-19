<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Variables de evaluación</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-primary mb-3" @click="showModal(0)" v-if="!modality.culminated_evaluation">
                            <i class="fas fa-circle-plus"></i>
                            NUEVO
                        </button>
                    </div>

                    <div class="col-7 col-md-6">
                        <div class="input-group mb-3 d-flex justify-content-end">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Buscar por variable" v-model="searchData" @keyup.enter="search()">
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
                                    <table class="table table-hover">
                                        <thead>
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th>Variable</th>
                                                <th style="text-align: justify">Descripción</th>
                                                <th>Evaluación por examen escrito</th>
                                                <th v-if="!modality.culminated_evaluation">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            <tr
                                                v-for="(evaluation, i) in evaluation_variables"
                                                :key="i"
                                            >
                                                <td> {{ i + 1 }} </td>
                                                <td> {{ evaluation.variable }} </td>
                                                <td style="text-align: justify"> {{ evaluation.description }} </td>
                                                <td>
                                                    <span v-if="evaluation.examen">SI</span>
                                                    <span v-else>NO</span>
                                                </td>
                                                <td class="table-action" v-if="!modality.culminated_evaluation">
                                                    <a
                                                        href="#"
                                                        title="Editar"
                                                        @click.prevent="
                                                            showModal(1, evaluation, i)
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
                                                            destroy(evaluation.id)
                                                        "
                                                    >
                                                        <vue-feather
                                                            type="trash"
                                                        ></vue-feather>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr v-if="evaluation_variables.length == 0">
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
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="evaluationIdModal" tabindex="-1" aria-labelledby="evaluationModalLabel" aria-hidden="true" ref="evaluationModal">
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
                            <h5 class="modal-title" id="evaluationModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Variable <strong v-if="condition">({{ evaluation.variable }})</strong></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-4" v-if="!condition">
                                    <label class="form-label">Variable</label>
                                    <select class="form-select" v-model="evaluation.variable" :class="{ 'is-invalid': errors.variable }">
                                        <option :value="v" v-for="(v, i) in dataVariable" :key="i">{{ v }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.variable">
                                        {{ errors.variable[0] }}
                                    </div>
                                </div>
                                <div class="mb-3" :class="{'col-md-12': condition, 'col-md-8': !condition}">
                                    <label for="description" class="form-label">Descripción</label>
                                    <input type="text" v-model="evaluation.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" v-model="evaluation.examen">
										<label class="form-check-label" for="flexSwitchCheckChecked">Evaluación por examen escrito</label>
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

export default {
    name: "EvaluationVariableComponent",
    props: {
        modality: Object,
    },
    setup(props) {
        const evaluation_variables = ref([]);
        const variables = ref([]);
        const evaluation = ref({
            id: null,
            variable: null,
            description: null,
            convocatory_modality_id: props.modality.cm_id,
            examen: false,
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
        const evaluationModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getVariables();
            getData();
            thisModal = new Modal(evaluationModal.value);
        });

        const dataVariable = computed(() => {

            let vA = variables.value;

            let vB = [];
            evaluation_variables.value.forEach(e => {
                vB.push(e.variable);
            });

            console.log(vA, vB);

            return vA.filter(function(item) {
                return vB.indexOf(item) === -1;
            });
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
                evaluation.value.id = data.id;
                evaluation.value.variable = data.variable;
                evaluation.value.description = data.description;
                evaluation.value.examen = data.examen ? true : false;
                evaluation.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            evaluation.value.id = null;
            evaluation.value.variable = null;
            evaluation.value.description = null;
            evaluation.value.examen = false;
            evaluation.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/opening/convocatories/modalities/"+props.modality.cm_id+"/evaluation_variables/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    evaluation_variables.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getVariables = () => {
            axios
                .get("/opening/convocatories/modalities/" + props.modality.cm_id + "/getDataVariables")
                .then((response) => {
                    variables.value = response.data;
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
                .post("/opening/convocatories/modalities/evaluation_variables/store", evaluation.value)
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
            let data = evaluation.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/opening/convocatories/modalities/evaluation_variables/" + data.id + "/update", data)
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
            axios.post("/opening/convocatories/modalities/"+props.modality.cm_id+"/evaluation_variables/search", {fullname: searchData.value})
                .then((response) => {
                    evaluation_variables.value = response.data.data;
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
                        .delete("/opening/convocatories/modalities/evaluation_variables/" + id + "/destroy")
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
            dataVariable,
            variables,
            evaluation_variables,
            evaluation,
            searchData,
            pagination,
            query,
            errors,
            evaluationModal,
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
