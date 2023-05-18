<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Tipos de Examenes</strong></h3>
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
                                        <th>Proceso</th>
                                        <th>Convocatoria</th>
                                        <th>Modalidades</th>
                                        <th>Fecha examen</th>
                                        <th>Estado</th>
                                        <th>Evaluar</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(examType, i) in examTypes"
                                        :key="i"
                                    >
                                        <td> {{ examType.process.name }} </td>
                                        <td> {{ examType.name }} </td>
                                        <td>  </td>
                                        <td> {{ dateFormat(examType.start_date, 'DD/MM/YYYY') }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="examType.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/evaluation/exam-types/'+examType.id+'/settings'">
                                                <vue-feather
                                                    type="settings"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, examType, i)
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
                                                    destroy(examType.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="examTypes.length == 0">
                                        <td colspan="11" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="examTypeIdModal" tabindex="-1" aria-labelledby="examTypeModalLabel" aria-hidden="true" ref="examTypeModal">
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
                            <h5 class="modal-title" id="examTypeModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} tipo de examen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Convocatoria de Admisión</label>
                                    <select class="form-select" v-model="examType.convocatory_id"  :class="{ 'is-invalid': errors.convocatory_id }" @change="getConvocatoryModalities">
                                        <option :value="c.id" v-for="(c, i) in convocatories" :key="i">{{ c.fullname }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.convocatory_id">
                                        {{ errors.convocatory_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Modalidades de Admisión</label>
                                    <select class="form-select" v-model="examType.exam_type_modalities"  :class="{ 'is-invalid': errors.exam_type_modalities }" style="height: 150px;" multiple>
                                        <option :value="cm.convocatory_modality_id" v-for="(cm, i) in convocatory_modalities" :key="i">{{ cm.modality_name + " ("+cm.places+") " }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.exam_type_modalities">
                                        {{ errors.exam_type_modalities[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Tipo de Reporte</label>
                                    <select class="form-select" v-model="examType.report_type"  :class="{ 'is-invalid': errors.report_type }">
                                        <option :value="r.id" v-for="(r, i) in report_types" :key="i">{{ r.type }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.report_type">
                                        {{ errors.report_type[0] }}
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
import moment from 'moment';

export default {
    name: "ExamTypeComponent",
    setup() {
        const examTypes = ref({});
        const convocatories  = ref({});
        const convocatory_modalities  = ref({});
        const report_types = ref([
            {id: 1, type: 'ADMISION'},
            {id: 2, type: 'OTRAS MODALIDADES'},
            // {id: 3, type: 'OTRAS MODALIDADES'},
        ])
        const examType = ref({
            id: null,
            convocatory_id: null,
            report_type: null,
            exam_type_modalities: [],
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
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const examTypeModal = ref(null);
        const fileModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getConvocatories();
            getData();
            thisModal = new Modal(examTypeModal.value);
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
                examType.value.id = data.id;
                examType.value.convocatory_id = data.convocatory_id;
                examType.value.exam_type_modalities = data.exam_type_modalities;
                examType.value.report_type = data.report_type;
                examType.value.state = data.state;
                examType.value.indice = i;
            }else{
                examType.value.change_file_vacant = true;
                examType.value.change_file_cronogram = true;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            examType.value.id = null;
            examType.value.convocatory_id = null;
            examType.value.exam_type_modalities = [];
            examType.value.report_type = null;
            examType.value.state = 1;
            examType.value.indice = null;
        };

        const getConvocatories = () => {
            axios.get("/opening/convocatories/getDataEnable")
                .then((response) => {
                    convocatories.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getConvocatoryModalities = () => {
            axios.get("/opening/convocatories/" + examType.value.convocatory_id + "/modalities/alldataenable")
                .then((response) => {
                    convocatory_modalities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/evaluation/exam-types/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    examTypes.value = response.data.data;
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
            examType.value.file_vacant = e.target.files[0];
        };

        const fileChangedCronogram = (e) => {
            examType.value.file_cronogram = e.target.files[0];
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const store = () => {
            let data = examType.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/evaluation/exam-types", data, {headers : {'content-type': 'multipart/form-data'}})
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

        const showFile = (examType) => {
            // this.form.path_resolution_vacants = examType.path_resolution_vacants;
            let oldEmbed = document.getElementById('embed_file');
            let newEmbed = oldEmbed.cloneNode(true);
            newEmbed.src = examType.url_resolution_vacants;
            oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
        };

        const update = () => {
            let data = examType.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios
                .post("/evaluation/exam-types/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
                    examTypes.value = response.data.data;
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
                        .delete("/evaluation/exam-types/" + id)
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
            convocatory_modalities,
            convocatories,
            examTypes,
            report_types,
            examType,
            searchData,
            pagination,
            query,
            errors,
            examTypeModal,
            fileModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            getConvocatoryModalities,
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
