<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Postulantes Inhabilitados</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por Número de Identidad o Apellidos y Nombres" v-model="searchData" @keyup.enter="search()">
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
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th rowspan="2">#</th>
                                        <th rowspan="2">Documento de Identidad</th>
                                        <th rowspan="2">Apellidos y nombres</th>
                                        <th colspan="2">Fecha de inhabilitación</th>
                                        <th rowspan="2">Descripción</th>
                                        <th rowspan="2">Documento de Inhabilitación</th>
                                        <th rowspan="2">Acciones</th>
                                    </tr>
                                    <tr class="text-center">
                                        <th>Inicio</th>
                                        <th>Finalización</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(sp, i) in sanctionedPeople" :key="i">
                                        <td>{{ i + 1 }}</td>
                                        <td>{{ sp.document_type.abbreviation }} N° {{ sp.document_number }}</td>
                                        <td style="text-align: justify"> {{ sp.fullname }} </td>
                                        <td> {{ sp.start_date }} </td>
                                        <td>
                                            <div v-if="sp.end_date">{{ sp.end_date }} </div>
                                            <span class="badge badge-primary-light" v-else>INDEFINIDO</span>
                                        </td>
                                        <td class="text-start" v-html="sp.description"></td>
                                        <td>
                                            <a :href="'/enrollments/sanctioned-people/' + sp.id + '/show-document'" target="_blank" v-if="sp.file">
                                                <i class="fas fa-file-pdf" style="color: #E74C3C; font-size: 23px;"></i>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Editar" @click.prevent="showModal(1, sp, i)">
                                                <vue-feather type="edit-2"></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a href="#" title="Eliminar" @click.prevent="destroy(sp.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="sanctionedPeople.length == 0">
                                        <td colspan="9" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="sanctionedPersonIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="sanctionedPersonModalLabel" aria-hidden="true" ref="sanctionedPersonModal">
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
                            <h5 class="modal-title" id="sanctionedPersonModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} postulante inhabilitado</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-5">
                                    <label class="form-label">Tipo de Documento (*)</label>
                                    <select class="form-select" v-model="sanctionedPerson.document_type_id" :class="{ 'is-invalid': errors.document_type_id }">
                                        <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.document_type_id">
                                        {{ errors.document_type_id[0] }}
                                    </div>
                                </div>

                                <div class="mb-3 col-md-7">
                                    <label class="form-label">N° de Documento (*)</label>
                                    <div class="input-group" v-if="sanctionedPerson.document_type_id == 1">
                                        <input type="text" class="form-control" v-model="sanctionedPerson.document_number" :class="{ 'is-invalid': errors.document_number }" @input="clearPerson()" @keydown.enter.prevent="getDataPerson()" :disabled="!sanctionedPerson.document_type_id">
                                        
                                        <span class="input-group-text text-white bg-success" v-if="verifyPersonBool">
                                            <i class="fas fa-check" > </i>
                                        </span>

                                        <button class="btn btn-secondary" type="button" @click.prevent="getDataPerson()" v-else>
                                            <i class="fas fa-search" > </i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control" v-model="sanctionedPerson.document_number" :class="{ 'is-invalid': errors.document_number }" :disabled="!sanctionedPerson.document_type_id" v-else>
                                    <div class="invalid-feedback" v-if="errors.document_number">
                                        {{ errors.document_number[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="fullname" class="form-label">Apellidos y Nombres (*)</label>
                                    <input type="text" v-model="sanctionedPerson.fullname" class="form-control" id="fullname" :class="{ 'is-invalid': errors.fullname }" :disabled="boolQuery"/>
                                    <div class="invalid-feedback" v-if="errors.fullname">
                                        {{ errors.fullname[0] }}
                                    </div>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <strong>Fecha de Inhabilitación</strong>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="bool_end_date" value="1" v-model="sanctionedPerson.bool_end_date" @change="() => {sanctionedPerson.end_date = null;}">
										<label class="form-check-label" for="bool_end_date">Definir fecha de finalización</label>
									</div>
                                </div>

                                <div class="mb-3" :class="{'col-md-6': sanctionedPerson.bool_end_date, 'col-md-12': !sanctionedPerson.bool_end_date}">
                                    <label for="start_date" class="form-label">Fecha de Inicio (*)</label>
                                    <input type="date" v-model="sanctionedPerson.start_date" class="form-control" id="start_date" :max="sanctionedPerson.end_date" :class="{ 'is-invalid': errors.start_date }"/>
                                    <div class="invalid-feedback" v-if="errors.start_date">
                                        {{ errors.start_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="sanctionedPerson.bool_end_date">
                                    <label for="end_date" class="form-label">Fecha de Finalización (*)</label>
                                    <input type="date" v-model="sanctionedPerson.end_date" class="form-control" id="end_date" :min="sanctionedPerson.start_date" :class="{ 'is-invalid': errors.end_date }"/>
                                    <div class="invalid-feedback" v-if="errors.end_date">
                                        {{ errors.end_date[0] }}
                                    </div>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Motivo de la inhabilitación (*)</label>
                                    <ckeditor :editor="editor" v-model="sanctionedPerson.description" :config="editorConfig"></ckeditor>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label">Documento de Inhabilitación (PDF)</label>
                                    <input type="file" @change="fileChangedSanctioned" class="form-control" id="file" :class="{ 'is-invalid': errors.file }" accept=".pdf"/>
                                    <div class="invalid-feedback" v-if="errors.file">
                                        {{ errors.file[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" :disabled="!verifyPersonBool">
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
    name: "SanctionedPersonComponent",
    setup() {
        const document_types = ref([]);
        const sanctionedPeople = ref([]);
        const sanctionedPerson = ref({
            id: null,
            document_type_id: null,
            document_number: null,
            bool_end_date: true,
            description: '',
            start_date: null,
            end_date: null,
            file: null,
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

        const verifyPersonBool = ref(false);
        const boolQuery = ref(true);

        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const sanctionedPersonModal = ref(null);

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
            getDocumentTypes();
            getData();
            thisModal = new Modal(sanctionedPersonModal.value);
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
                sanctionedPerson.value.id = data.id;
                sanctionedPerson.value.document_type_id = data.document_type_id;
                sanctionedPerson.value.document_number = data.document_number;
                sanctionedPerson.value.fullname = data.fullname;
                sanctionedPerson.value.bool_end_date = data.end_date ? true : false;
                sanctionedPerson.value.start_date = data.start_date;
                sanctionedPerson.value.end_date = data.end_date;
                sanctionedPerson.value.description = data.description;
                sanctionedPerson.value.state = data.state;
                sanctionedPerson.value.indice = i;
                verifyPersonBool.value = true;
                boolQuery.value = false;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            sanctionedPerson.value.id = null;
            sanctionedPerson.value.document_type_id = null;
            sanctionedPerson.value.document_number = null;
            sanctionedPerson.value.fullname = null;
            sanctionedPerson.value.bool_end_date = true;
            sanctionedPerson.value.start_date = null;
            sanctionedPerson.value.end_date = null;
            sanctionedPerson.value.description = '';
            sanctionedPerson.value.file = null;
            sanctionedPerson.value.state = 1;
            sanctionedPerson.value.indice = null;
        };
        
        const fileChangedSanctioned = (e) => {
            console.log(e.target.files[0]);
            sanctionedPerson.value.file = e.target.files[0];
        };

        const getDocumentTypes = () => {
            axios.get("/registers/document-types/getDataEnable")
                .then((response) => {
                    document_types.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getDataPerson = () => {
            let data = {
                document_type_id: sanctionedPerson.value.document_type_id,
                document_number: sanctionedPerson.value.document_number,
            };

            boolQuery.value = true;

            const loader = loading(false, formContainer.value);
            axios.post("/person/getdatabydni", data)
                .then((response) => {
                    if(response.data.exists){
                        sanctionedPerson.value.fullname = response.data.person.apellidoPaterno + " " + response.data.person.apellidoMaterno + ", " + response.data.person.nombres;
                    }else{
                        notyf.open({
                            type: 'warning',
                            message: "No se encontró registros...",
                            position: {
                                x: "right",
                                y: "top",
                            },
                        });

                        boolQuery.value = false;
                    }

                    verifyPersonBool.value = true;

                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();

                    boolQuery.value = false;
                    verifyPersonBool.value = true;
                });
        }

        const clearPerson = () => {
            verifyPersonBool.value = false;
            console.log(1);
            if(sanctionedPerson.value.document_type_id && sanctionedPerson.value.document_type_id == 1){
                boolQuery.value = true;
            }else if(!sanctionedPerson.value.document_type_id){
                boolQuery.value = true;
            }else boolQuery.value = true;

            sanctionedPerson.value.fullname = "";
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/enrollments/sanctioned-people/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    sanctionedPeople.value = response.data.data;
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
            let data = sanctionedPerson.value;
            data['_method'] = '';
            const loader = loading(false, formContainer.value);
            axios.post("/enrollments/sanctioned-people", data, {headers : {'content-type': 'multipart/form-data'}})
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
            let data = sanctionedPerson.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios.post("/enrollments/sanctioned-people/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
            axios.post("/enrollments/sanctioned-people/search", {search: searchData.value})
                .then((response) => {
                    sanctionedPeople.value = response.data.data;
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
                        .delete("/enrollments/sanctioned-people/" + id)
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
            document_types,
            sanctionedPeople,
            sanctionedPerson,
            searchData,
            pagination,
            query,
            errors,
            sanctionedPersonModal,
            verifyPersonBool,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            boolQuery,
            editor,
            editorConfig,
            fileChangedSanctioned,
            notyfError,
            showModal,
            clear,
            getData,
            getDataPerson,
            clearPerson,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
