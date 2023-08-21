<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Formulas de Evaluación</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por descripción de formula" v-model="searchData" @keyup.enter="search()">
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
                                        <th style="text-align: justify">Formula</th>
                                        <th style="text-align: justify">Descripción</th>
                                        <th style="text-align: justify">Empate</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(evaluationFormula, i) in evaluationFormulas"
                                        :key="i"
                                    >
                                        <td> {{ i + 1 }} </td>
                                        <td style="text-align: justify"> {{ evaluationFormula.formula }} </td>
                                        <td style="text-align: justify" v-html="evaluationFormula.description"></td>
                                        <td style="text-align: justify">
                                            {{ evaluationFormula.tie_variable ? evaluationFormula.tie_variable : 'Ambos ingresan' }}
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="evaluationFormula.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, evaluationFormula, i)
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
                                                    destroy(evaluationFormula.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="evaluationFormulas.length == 0">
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
        <div class="modal fade" id="evaluationFormulaIdModal" tabindex="-1" aria-labelledby="evaluationFormulaModalLabel" aria-hidden="true" ref="evaluationFormulaModal">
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
                            <h5 class="modal-title" id="evaluationFormulaModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Formula</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="formula" class="form-label">Formula matemática</label>
                                    <input type="text" v-model="evaluationFormula.formula" class="form-control" id="formula" :class="{ 'is-invalid': errors.formula }"/>
                                    <div class="invalid-feedback" v-if="errors.formula">
                                        {{ errors.formula[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="tie_variable" class="form-label">Define una variable en caso de empate (Dejar vacío si ambos ingresan):</label>
                                    <input type="text" v-model="evaluationFormula.tie_variable" class="form-control" id="tie_variable" :class="{ 'is-invalid': errors.tie_variable }"/>
                                    <div class="invalid-feedback" v-if="errors.tie_variable">
                                        {{ errors.tie_variable[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Descripción</label>
                                    <ckeditor :editor="editor" v-model="evaluationFormula.description" :config="editorConfig"></ckeditor>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="evaluationFormula.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option selected value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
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
import { ClassicEditor } from '@ckeditor/ckeditor5-editor-classic';

import { Essentials } from '@ckeditor/ckeditor5-essentials';
import { Bold, Italic } from '@ckeditor/ckeditor5-basic-styles';
import { Paragraph } from '@ckeditor/ckeditor5-paragraph';

export default {
    name: "EvaluationFormulaComponent",
    setup() {
        const evaluationFormulas = ref({});
        const evaluationFormula = ref({
            id: null,
            formula: null,
            description: "",
            tie_variable: "",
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
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const evaluationFormulaModal = ref(null);

        const editor = ref(ClassicEditor);
        const editorConfig = ref({
            plugins: [
                Essentials,
                Bold,
                Italic,
                Paragraph,
            ],

            toolbar: {
                items: [
                    'undo',
                    'redo',
                    'bold',
                    'italic',
                ]
            }
        });
        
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
                evaluationFormula.value.id = data.id;
                evaluationFormula.value.formula = data.formula;
                evaluationFormula.value.description = data.description;
                evaluationFormula.value.tie_variable = data.tie_variable;
                evaluationFormula.value.state = data.state;
                evaluationFormula.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            evaluationFormula.value.id = null;
            evaluationFormula.value.formula = null;
            evaluationFormula.value.description = "";
            evaluationFormula.value.tie_variable = "";
            evaluationFormula.value.state = 1;
            evaluationFormula.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/evaluation-formulas/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    evaluationFormulas.value = response.data.data;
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
            let data = evaluationFormula.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/evaluation-formulas", data)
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
            let data = evaluationFormula.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/evaluation-formulas/" + data.id, data)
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
            axios.post("/registers/evaluation-formulas/search", {description: searchData.value})
                .then((response) => {
                    evaluationFormulas.value = response.data.data;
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
                        .delete("/registers/evaluation-formulas/" + id)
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
            evaluationFormulas,
            evaluationFormula,
            searchData,
            pagination,
            query,
            errors,
            evaluationFormulaModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            editor,
            editorConfig,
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
