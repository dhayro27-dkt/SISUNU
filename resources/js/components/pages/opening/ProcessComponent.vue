<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Procesos de admisión</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <button class="btn btn-primary mb-3" @click="showModal(0)" v-if="showNew">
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
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th rowspan="2">Proceso</th>
                                        <th rowspan="2">Año lectivo</th>
                                        <th colspan="2">Fecha y Hora</th>
                                        <th colspan="2">Cuadro General de Vacantes</th>
                                        <th rowspan="2" style="max-width: 130px;">Ingresantes por competencias</th>
                                        <th rowspan="2" title="Postulantes / Vacantes / Ingresantes">Post/Vac/Ing</th>
                                        <th rowspan="2">Vacantes</th>
                                        <th rowspan="2">Estado</th>
                                        <th rowspan="2">Acciones</th>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th>Inicio</th>
                                        <th>Finalización</th>
                                        <th>Resolución</th>
                                        <th>Archivo</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(process, i) in processes" :key="i">
                                        <td> {{ process.name }} </td>
                                        <td> {{ process.year_study }} </td>
                                        <td> {{ dateFormat(process.start_date, 'DD/MM/YYYY') }} <br/> {{ dateFormat(process.start_date, 'h:mm a') }} </td>
                                        <td> {{ dateFormat(process.end_date, 'DD/MM/YYYY') }} <br/> {{ dateFormat(process.end_date, 'h:mm a') }} </td>
                                        <td> {{ process.name_resolution_vacants }} </td>
                                        <td> 
                                            <a :href="'javascript:window.open(\''+process.url_resolution_vacants+'\',\'Resolución de vacantes\',\'width=600,height=700\'); void 0'">
                                                <i class="fa fa-file-pdf fa-2x" style="color: red"></i>
                                            </a> 
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/reports/statistics/' + process.id + '/competences/entering'">
                                                <i class="fa fa-file-excel" style="color: #17A589; font-size: 25px;"></i>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/opening/processes/'+process.id+'/statistics-vacancies'">
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/opening/processes/'+process.id+'/vacancies/0'">
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="process.state == 1">ACTIVO</span>
                                            <span class="badge badge-warning-light" v-else-if="process.state == 2">PENDIENTE</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, process, i)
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
                                                    destroy(process.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="processes.length == 0">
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
        <div class="modal fade" id="processIdModal" tabindex="-1" aria-labelledby="processModalLabel" aria-hidden="true" ref="processModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="condition ? update() : store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="processModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} proceso de admisión</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="name" class="form-label">Nombre del proceso</label>
                                    <input type="text" v-model="process.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                    <div class="invalid-feedback" v-if="errors.name">
                                        {{ errors.name[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="year_study" class="form-label">Año lectivo</label>
                                    <input type="text" v-model="process.year_study" class="form-control" id="year_study" :class="{ 'is-invalid': errors.year_study }"/>
                                    <div class="invalid-feedback" v-if="errors.year_study">
                                        {{ errors.year_study[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_date" class="form-label">Fecha de Inicio</label>
                                    <input type="datetime-local" step="1" v-model="process.start_date" class="form-control" id="start_date" :class="{ 'is-invalid': errors.start_date }" :max="process.end_date"/>
                                    <div class="invalid-feedback" v-if="errors.start_date">
                                        {{ errors.start_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_date" class="form-label">Fecha de Finalización</label>
                                    <input type="datetime-local" step="1" v-model="process.end_date" class="form-control" id="end_date" :class="{ 'is-invalid': errors.end_date }" :min="process.start_date"/>
                                    <div class="invalid-feedback" v-if="errors.end_date">
                                        {{ errors.end_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="competence_model_id" class="form-label">Modelo de competencia:</label>
                                    <select class="form-select" v-model="process.competence_model_id"  :class="{ 'is-invalid': errors.competence_model_id }">
                                        <option v-for="(compModels, i) in competenceModels" :value="compModels.id" :key="i">
                                            {{ compModels.name }}
                                        </option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.competence_model_id">
                                        {{ errors.competence_model_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="change_file" value="1" v-model="process.change_file">
										<label class="form-check-label" for="change_file">Actualizar resolución del cuadro general de vacantes</label>
									</div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="process.change_file">
                                    <label for="name_resolution_vacants" class="form-label">Resolución de vacantes</label>
                                    <input type="text" v-model="process.name_resolution_vacants" class="form-control" id="name_resolution_vacants" :class="{ 'is-invalid': errors.name_resolution_vacants }"/>
                                    <div class="invalid-feedback" v-if="errors.name_resolution_vacants">
                                        {{ errors.name_resolution_vacants[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="process.change_file">
                                    <label for="file" class="form-label">Archivo de la resolución de vacantes</label>
                                    <input type="file" @change="fileChanged" class="form-control" id="file" :class="{ 'is-invalid': errors.file }"/>
                                    <div class="invalid-feedback" v-if="errors.file">
                                        {{ errors.file[0] }}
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

        <!-- PDF EMBEBIDO  -->
        <div class="modal fade" id="showFileModal" tabindex="-1" role="dialog" aria-labelledby="showFileModalTittle" ref="fileModal">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content vh-100">
                    <div class="modal-header">
                        <h5 class="modal-title" id="areaModalTittle">Resolución del Cuadro General de Vacantes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <embed height="100%" width="100%" name="embed_content" id="embed_file" src="" type="application/pdf"/>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
    name: "ProcessComponent",
    setup() {
        const processes = ref([]);
        const competenceModels = ref([]);
        const process = ref({
            id: null,
            name: null,
            year_study: null,
            start_date: null,
            end_date: null,
            competence_model_id: null,
            name_resolution_vacants: null,
            path_resolution_vacants: null,
            url_resolution_vacants: null,
            file: null,
            change_file: false,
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
        const showNew = ref(false);
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const processModal = ref(null);
        const fileModal = ref(null);

        let thisModal = null;
        let showFileModal = null;

        onMounted(() => {
            getCompetenceModels();
            getData();
            thisModal = new Modal(processModal.value);
            showFileModal = new Modal(fileModal.value);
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
                process.value.id = data.id;
                process.value.name = data.name;
                process.value.year_study = data.year_study;
                process.value.start_date = data.start_date;
                process.value.end_date = data.end_date;
                process.value.competence_model_id = data.competence_model_id,
                // process.value.name_resolution_vacants = data.name_resolution_vacants;
                // process.value.path_resolution_vacants = data.path_resolution_vacants;
                // process.value.url_resolution_vacants = data.url_resolution_vacants;
                process.value.state = data.state;
                process.value.indice = i;
            }else{
                process.value.change_file = true;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            process.value.id = null;
            process.value.name = null;
            process.value.year_study = null;
            process.value.start_date = null;
            process.value.end_date = null;
            process.value.competence_model_id = null;
            process.value.name_resolution_vacants = null;
            process.value.path_resolution_vacants = null;
            process.value.url_resolution_vacants = null;
            process.value.change_file = false;
            process.value.state = 1;
            process.value.indice = null;
        };

        const getCompetenceModels = () => {
                axios.get("/registers/competence-models/allDataEnable")
                    .then((response) => {
                        competenceModels.value = response.data;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                    });
            }

        const getData = () => {
            showNew.value = false;
            const loader = loading(false, tableContainer.value);
            axios
                .get("/opening/processes/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    processes.value = response.data.data;

                    if(processes.value.length && !processes.value[0].state) showNew.value = true;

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

        const fileChanged = (e) => {
            process.value.file = e.target.files[0];
            console.log(process.value.file);
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const store = () => {
            let data = process.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/opening/processes", data, {headers : {'content-type': 'multipart/form-data'}})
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

        const showFile = (process) => {
            // this.form.path_resolution_vacants = process.path_resolution_vacants;
            let oldEmbed = document.getElementById('embed_file');
            let newEmbed = oldEmbed.cloneNode(true);
            newEmbed.src = process.url_resolution_vacants;
            oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
            showFileModal.show();
        };

        const update = () => {
            let data = process.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios
                .post("/opening/processes/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
            axios.post("/opening/processes/search", {name: searchData.value})
                .then((response) => {
                    processes.value = response.data.data;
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
                        .delete("/opening/processes/" + id)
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
            competenceModels,
            processes,
            process,
            showNew,
            searchData,
            pagination,
            query,
            errors,
            processModal,
            fileModal,
            thisModal,
            showFileModal,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            showFile,
            clear,
            dateFormat,
            getData,
            fileChanged,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
