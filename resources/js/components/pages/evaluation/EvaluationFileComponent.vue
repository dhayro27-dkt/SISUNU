<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Evaluación de Expedientes</strong></h3>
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
                            <table class="table table-hover table-bordered text-center" style="color: #000;">
                                <thead style="vertical-align: middle;">
                                    <tr>
                                        <th rowspan="2">Proceso de admisión</th>
                                        <th rowspan="2">Modalidades</th>
                                        <th rowspan="2">Descripción</th>
                                        <th colspan="2">Fecha</th>
                                        <th rowspan="2">Estado</th>
                                        <th rowspan="2">Gestionar</th>
                                        <th rowspan="2" colspan="2">Acciones</th>
                                    </tr>
                                    <tr>
                                        <th>Inicio</th>
                                        <th>Finalización</th>
                                    </tr>
                                </thead>
                                <tbody style="vertical-align: middle;">
                                    <tr v-for="(file, i) in evaluation_files" :key="i">
                                        <td> {{ file.convocatory.process.name }} - {{ file.convocatory.name }} </td>
                                        <td class="text-start">
                                            <div v-for="(mve, j) in file.evaluation_file_modalities" class="mve" :key="j">
                                                {{ mve.convocatory_modality.modality.abbreviature }}
                                            </div>
                                        </td>
                                        <td> {{ file.description }} </td>
                                        <td> {{ dateFormat(file.start_date, 'DD/MM/YYYY') }} </td>
                                        <td> {{ dateFormat(file.end_date, 'DD/MM/YYYY') }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="file.state == 1">ACTIVO</span>
                                            <span class="badge badge-warning-light" v-else-if="file.state == 2">PENDIENTE</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/evaluations/files/'+file.id+'/manage'">
                                                <vue-feather type="settings"></vue-feather>
                                            </a>
                                        </td>
                                        <template v-if="file.convocatory.state">
                                            <td class="table-action">
                                                <a href="#" title="Editar" @click.prevent="showModal(1, file, i)">
                                                    <vue-feather type="edit-2"></vue-feather>
                                                </a>
                                            </td>
                                            <td class="table-action">
                                                <a href="#" title="Eliminar" @click.prevent="destroy(file.id)">
                                                    <vue-feather type="trash"></vue-feather>
                                                </a>
                                            </td>
                                        </template>
                                        <template v-else>
                                            <td></td>
                                        </template>
                                    </tr>
                                    <tr v-if="evaluation_files.length == 0">
                                        <td colspan="8" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="fileIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true" ref="fileModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="condition ? update() : store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="fileModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Evaluación de Expedientes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Descripción</label>
                                    <input type="text" v-model="file.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_date" class="form-label">Fecha de inicio</label>
                                    <input type="date" v-model="file.start_date" class="form-control" id="start_date" :class="{ 'is-invalid': errors.start_date }" :max="file.end_date"/>
                                    <div class="invalid-feedback" v-if="errors.start_date">
                                        {{ errors.start_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_date" class="form-label">Fecha de finalización</label>
                                    <input type="date" v-model="file.end_date" class="form-control" id="end_date" :class="{ 'is-invalid': errors.end_date }" :min="file.start_date"/>
                                    <div class="invalid-feedback" v-if="errors.end_date">
                                        {{ errors.end_date[0] }}
                                    </div>
                                </div>
                                <div class="col-md-12" v-if="!condition">
                                    <div style="color: #dd4045; font-size: 12px;" v-if="errors.modalities">
                                        {{ errors.modalities[0] }}
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm">
                                            <thead class="text-center">
                                                <tr class="table-green">
                                                    <th>MODALIDADES DE ADMISIÓN</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(m, i) in modalities" :key="i" :class="{'modality-selected': m.selected, 'modality-select': !m.selected}" @click="() => { m.selected = !m.selected }">
                                                    <td>{{ m.modality_name }}</td>
                                                </tr>
                                                <tr v-if="modalities.length === 0">
                                                    <td class="text-center">No hay registros</td>
                                                </tr>
                                            </tbody>
                                        </table>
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
    name: "FileComponent",
    setup() {
        const files = ref([]);
        const file_places  = ref([]);
        const evaluation_files = ref([]);
        const modalities = ref([]);
        const file = ref({
            id: null,
            description: null,
            start_date: null,
            end_date: null,
            modalities: [],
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
        const errors = ref([]);
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const fileModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getDataModalities();
            getData();
            thisModal = new Modal(fileModal.value);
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
                file.value.id = data.id;
                file.value.description = data.description;
                file.value.start_date = data.start_date;
                file.value.end_date = data.end_date;
                file.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = [];
            file.value.id = null;
            file.value.description = null;
            file.value.start_date = null;
            file.value.end_date = null;
            file.value.indice = null;
        };

        const getDataModalities = () => {
            axios.get("/evaluations/files/getDataModalities")
                .then((response) => {
                    modalities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/evaluations/files/getAllData?page=" + pagination.value.current_page)
                .then((response) => {
                    evaluation_files.value = response.data.data;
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

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const store = () => {
            file.value.modalities = [];

            let mod = [];
            modalities.value.forEach(m => {
                if(m.selected) mod.push(m);
            });

            file.value.modalities = mod;
            console.log(file.value);

            let data = file.value;
            const loader = loading(false, formContainer.value);
            axios.post("/evaluations/files", data)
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

        const update = () => {
            let data = file.value;
            const loader = loading(null, formContainer.value);
            axios.put("/evaluations/files/" + data.id, data)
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
            axios.post("/evaluation/file-types/search", {name: searchData.value})
                .then((response) => {
                    files.value = response.data.data;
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
                        .delete("/evaluations/files/" + id)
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
            evaluation_files,
            files,
            file,
            searchData,
            pagination,
            query,
            errors,
            fileModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            modalities,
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
    .color_invalid{
        color: #dd4045;
    }

    .mve{
        border: 1px solid #45B39D;
        background: #A2D9CE;
        color: #000;
        font-size: 12px;
        font-weight: bold;
        border-radius: 3px;
        padding: 2px;
        margin: 3px;
    }

    .table-green{
        background-color: #A2D9CE !important;
        border: 1px solid #45B39D !important;
        color: #000;
    }

    .table-blue{
        background-color: #AED6F1 !important;
        border: 1px solid #5DADE2 !important;
        color: #000;
    }

    .table-green-light{
        background-color: #D0ECE7 !important;
        border: 1px solid #A2D9CE !important;
        color: #000;
    }

    .modality-select{
        font-size: 13.4px;
        cursor: pointer;
    }

    .modality-select:hover{
        background-color: #EBF5FB !important;
    }

    .modality-selected{
        font-size: 13.4px;
        cursor: pointer;
        background-color: #E8F8F5 !important;
        border: 1px solid #A2D9CE !important;
        color: #0B5345;
        font-weight: bold;
    }
</style>