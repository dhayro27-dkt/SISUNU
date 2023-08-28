<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header pb-0">
                <h5 class="card-title mb-0">Fichas opticas</h5>
            </div>
            <div class="card-body">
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
                                <input type="text" class="form-control" placeholder="Buscar por N° Operación / DNI / Nombres" v-model="searchData" @keyup.enter="search()">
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
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th style="text-align: justify">Tipo de Ficha</th>
                                                <th>Total</th>
                                                <th>Fecha de creación</th>
                                                <th>Detalles</th>
                                                <th>Archivo</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="text-center"
                                                v-for="(opticSheet, i) in opticSheets"
                                                :key="i"
                                            >
                                                <td> {{ i + 1 }} </td>
                                                <td style="text-align: justify"> {{ opticSheet.description_type }} </td>
                                                <td> {{ opticSheet.total }} </td>
                                                <td> {{ dateFormat(opticSheet.created_at, 'DD/MM/Y HH:mm:ss') }} </td>
                                                <td class="table-action">
                                                    <a
                                                        href="#"
                                                        title="Editar"
                                                        @click.prevent="
                                                            showModal(1, opticSheet, i, 1)
                                                        "
                                                    >
                                                        <vue-feather
                                                            type="list"
                                                        ></vue-feather>
                                                    </a>
                                                </td>
                                                <td class="table-action">
                                                    <a :href="'/exams/optic-sheets/'+opticSheet.id+'/getFile'">
                                                        <vue-feather
                                                            type="file-text"
                                                        ></vue-feather>
                                                    </a>
                                                </td>
                                                <td class="table-action">
                                                    <span aria-hidden="true">&nbsp;</span>
                                                    <a
                                                        href="#"
                                                        title="Eliminar"
                                                        @click.prevent="
                                                            destroy(opticSheet.id)
                                                        "
                                                    >
                                                        <vue-feather
                                                            type="trash"
                                                        ></vue-feather>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr v-if="opticSheets.length == 0">
                                                <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="opticSheetIdModal" tabindex="-1" aria-labelledby="opticSheetModalLabel" aria-hidden="true" ref="opticSheetModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="condition ? update() : store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="opticSheetModalLabel">Subir fichas ópticas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="type" class="form-label">Tipo</label>
                                    <select class="form-select" v-model="opticSheet.type" :class="{ 'is-invalid': errors.type }">
                                        <option value="identification">HOJAS DE IDENTIFICACIÓN</option>
                                        <option value="answer">HOJAS DE RESPUESTAS</option>
                                        <option value="key">HOJAS DE CLAVES</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type">
                                        {{ errors.type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label">Subir archivo</label>
                                    <input type="file" @change="fileChanged" accept=".dat" class="form-control" id="file" :class="{ 'is-invalid': errors.file }"/>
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

        <!-- Modal -->
        <div class="modal fade" id="opticSheetDetailModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="opticSheetDetailModalLabel" aria-hidden="true" ref="opticSheetDetailModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form ref="formContainerDetail">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title text-white" id="opticSheetDetailModalLabel">Detalles del recaudo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="condition = 0"></button>
                        </div>

                        <div class="modal-body" ref="tableDetailContainer">
                            <div class="row d-flex justify-content-end mb-2">
                                <div class="col-12 col-md-7 col-lg-6 mb-2 mb-md-0">
                                    <select v-model="totalForPages" class="form-select w-25" @change="getDataPage(1)">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="75">75</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-5 col-lg-6">
                                    <div class="input-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control" :placeholder="optic_sheet_type === 'identification' ? 'Buscar por Código de Ficha / DNI' : 'Buscar por Código de Ficha'" v-model="searchopticSheet" @input="getDataPage(1)">
                                            <button class="btn btn-secondary disabled" type="button">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-md-12 mb-2">
                                    <a class="" @click.prevent="showErrorsSheets(duplicateIdentificationSheets)"><span class="number_warning">{{ duplicateIdentificationSheets.length }}</span> Fichas duplicadas por código de ficha</a>
                                </div>
                                <div class="col-md-12 mb-2" v-if="optic_sheet_type === 'identification'">
                                    <a class="" @click.prevent="showErrorsSheets(duplicateExamCodeSheets)"><span class="number_warning">{{ duplicateExamCodeSheets.length }}</span> Fichas duplicadas por código de examen</a>
                                </div>
                                <div class="col-md-12 mb-2" v-if="optic_sheet_type === 'identification'">
                                    <a class="" @click.prevent="showErrorsSheets(unidentifiedExamCodeSheets)"><span class="number_warning">{{ unidentifiedExamCodeSheets.length }}</span> Fichas no identificadas por código de examen</a>
                                </div>
                                <div class="col-md-12 mb-2" v-if="optic_sheet_type === 'identification'">
                                    <a class="" @click.prevent="showErrorsSheets(unidentifiedAnswerOrIdentificationSheets)"><span class="number_warning">{{ unidentifiedAnswerOrIdentificationSheets.length }}</span> Fichas no relacionadas con hojas de respuestas</a>
                                </div>
                                <div class="col-md-12 mb-2" v-else-if="optic_sheet_type === 'answer'">
                                    <a class="" @click.prevent="showErrorsSheets(unidentifiedAnswerOrIdentificationSheets)"><span class="number_warning">{{ unidentifiedAnswerOrIdentificationSheets.length }}</span> Fichas no relacionadas con hojas de identificación</a>
                                </div>
                            </div>
                            <template v-if="condition">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm" width="100%">
                                    <thead>
                                        <tr class="table-secondary" v-if="optic_sheet_type === 'identification'">
                                            <th class="text-center">Código de Ficha</th>
                                            <th class="text-center">Código de Examen del Postulante</th>
                                        </tr>
                                        <tr class="table-secondary" v-else-if="optic_sheet_type === 'answer'">
                                            <th class="text-center">Código de Ficha</th>
                                            <th style="text-align: justify;">Respuestas de postulantes</th>
                                        </tr>
                                        <tr class="table-secondary" v-else-if="optic_sheet_type === 'key'">
                                            <th class="text-center">Código de Ficha</th>
                                            <th style="text-align: justify;">Respuestas de claves</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <tr v-for="(detail, i) in opticSheetsPaginated" :key="i" v-if="optic_sheet_type === 'identification'">
                                            <td>{{ detail.identification }}</td>
                                            <td>{{ detail.exam_code }}</td>
                                        </tr>
                                        <tr v-for="(detail, j) in opticSheetsPaginated" :key="j" v-else-if="optic_sheet_type === 'answer' || optic_sheet_type === 'key'">
                                            <td>{{ detail.identification }}</td>
                                            <td style="text-align: justify;">{{ detail.answer }}</td>
                                        </tr>
                                        <tr v-if="opticSheetsPaginated.length == 0" class="text-center">
                                            <td colspan="6">No se encontraron registros</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="{'disabled': pageActual === 1}">
                                            <a class="page-link" @click="getPreviousPage()">Previous</a>
                                        </li>
                                        <li class="page-item" v-if="showFirstEllipsis">
                                            <a class="page-link" @click="getDataPage(1)">1</a>
                                        </li>
                                        <li class="page-item" v-if="showFirstEllipsis">
                                            <a class="page-link" href="#">...</a>
                                        </li>
                                        <li class="page-item" v-for="page in visiblePages" :key="page">
                                            <a class="page-link" :class="{'active': page === pageActual}" @click="getDataPage(page)">{{ page }}</a>
                                        </li>
                                        <li class="page-item" v-if="showLastEllipsis">
                                            <a class="page-link" href="#">...</a>
                                        </li>
                                        <li class="page-item" v-if="showLastEllipsis">
                                            <a class="page-link" @click="getDataPage(totalPages)">{{ totalPages }}</a>
                                        </li>
                                        <li class="page-item" @click="getNextPage()" :class="{'disabled': pageActual === totalPages}">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            </template>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="condition = 0">Cerrar</button>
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
import { usePermissions } from '../../modules/permissions';

export default {
    name: "ExamOpticSheetComponent",
    props: {
        exam_id: Number,
    },
    setup(props) {
        const optic_sheet_type = ref(null);
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();
        const opticSheets = ref({});
        const opticSheet = ref({
            id: null,
            type: null,
            total: null,
            file: null,
            exam_id: null,
            identification_sheets: [],
            answer_sheets: [],
            key_sheets: [],
            indice: null,
        });

        const duplicateIdentificationSheets = ref([]);
        const duplicateExamCodeSheets = ref([]);
        const unidentifiedExamCodeSheets = ref([]);
        const unidentifiedAnswerOrIdentificationSheets = ref([]);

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
        const condition = ref(null);
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const tableDetailContainer = ref(null);
        const $loading = useLoading();
        const opticSheetModal = ref(null);
        const opticSheetDetailModal = ref(null);
        const table_data = ref({});

        let thisModal = null;
        let thisDetailModal = null;

        //opticSheets-details pagination
        const totalForPages = ref(10);
        const opticSheetsPaginated = ref([]);
        const pageActual = ref(1);
        const searchopticSheet = ref("");
        const maxVisiblePages = ref(3);

        const visiblePages = ref([]);
        const showFirstEllipsis = ref(false);
        const showLastEllipsis = ref(false);

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getData();
            thisModal = new Modal(opticSheetModal.value);
            thisDetailModal = new Modal(opticSheetDetailModal.value, {focus: false});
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

        const totalPages = computed(() => {
            let search = searchopticSheet.value;
            let list = opticSheet.value.opticSheet_details;
            if(search){
                if(optic_sheet_type.value === 'identification') list = list.filter(e => (e.identification.includes(search) || (e.exam_code.includes(search))));
                else list = list.filter(e => e.identification.includes(search));
            }
            return Math.ceil(list.length / totalForPages.value);
        });

        const showErrorsSheets = (data) => {
            opticSheet.value.opticSheet_details = data;
            getDataPage(1);
        }

        const getDataPage = (noPage) => {
            pageActual.value = noPage;
            let list = opticSheet.value.opticSheet_details;
            let init = (noPage * totalForPages.value) - totalForPages.value;
            let end = (noPage * totalForPages.value);
            let search = searchopticSheet.value;
            if(search){
                if(optic_sheet_type.value === 'identification') opticSheetsPaginated.value = list.filter(e => (e.identification.includes(search) || (e.exam_code.includes(search))));
                else opticSheetsPaginated.value = list.filter(e => e.identification.includes(search));
                opticSheetsPaginated.value = opticSheetsPaginated.value.slice(init, end);
            }else{
                opticSheetsPaginated.value = list.slice(init, end);
            }
            updateVisiblePages();
        }

        const getPreviousPage = () => {
            if(pageActual.value > 1) pageActual.value--;
            getDataPage(pageActual.value);
            updateVisiblePages();
        }

        const getNextPage = () => {
            if(pageActual.value < totalPages.value) pageActual.value++;
            getDataPage(pageActual.value);
            updateVisiblePages();
        }

        const updateVisiblePages = () => {
            const halfMaxVisible = Math.floor(maxVisiblePages.value / 2);
            const startPage = Math.max(pageActual.value - halfMaxVisible, 1);
            const endPage = Math.min(startPage + maxVisiblePages.value - 1, totalPages.value);

            visiblePages.value = Array.from({ length: endPage - startPage + 1 }, (_, i) => startPage + i);

            showFirstEllipsis.value = startPage > 2 ;
            showLastEllipsis.value = endPage < totalPages.value - 1;
        };

        const showModal = (c, data = null, i = null, details = 0) => {
            clear();
            condition.value = c;

            if(details) thisDetailModal.show();
            else thisModal.show();

            if(c){
                let data_details;
                if(data.type === 'identification') data_details = data.identification_sheets;
                else if(data.type === 'answer') data_details = data.answer_sheets;
                else if(data.type === 'key') data_details = data.key_sheets;
                
                optic_sheet_type.value = data.type;

                duplicateIdentificationSheets.value = data.duplicateIdentificationSheets;
                duplicateExamCodeSheets.value = data.duplicateExamCodeSheets;
                unidentifiedExamCodeSheets.value = data.unidentifiedExamCodeSheets;
                unidentifiedAnswerOrIdentificationSheets.value = data.unidentifiedAnswerOrIdentificationSheets;

                opticSheet.value.id = data.id;
                opticSheet.value.type = data.type;
                opticSheet.value.opticSheet_details = data_details;
                opticSheet.value.indice = i;
                searchopticSheet.value = "";
                getDataPage(1);
            }
        };

        const clear = () => {
            document.getElementById("file").value = null;
            condition.value = null;
            errors.value = {};
            opticSheet.value.id = null;
            opticSheet.value.type = null;
            opticSheet.value.file = null;
            opticSheet.value.opticSheet_details = null;
            opticSheet.value.indice = null;
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        }

        const fileChanged = (e) => {
            opticSheet.value.file = e.target.files[0];
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/" + props.exam_id + "/optic-sheets/get-all-data")
                .then((response) => {
                    opticSheets.value = response.data;
                    loader.hide();
                }).catch((error) => {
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
            let data = {
                exam_id: props.exam_id,
                type: opticSheet.value.type,
                file: opticSheet.value.file
            };
            const loader = loading(false, formContainer.value);
            axios
                .post("/exams/optic-sheets/store", data, {headers : {'content-type': 'multipart/form-data'}})
                .then((response) => {
                    getData();
                    clear();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    if(error.response.data.message) notyfError(error.response.data.message);
                    else notyfError();
                    loader.hide();
                });
        };

        const update = () => {
            let data = opticSheet.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/payments/payment-entities/" + data.id, data)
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
            axios.post("/payments/opticSheets/search", {description: searchData.value})
                .then((response) => {
                    opticSheets.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const disable = (id, i, number) => {
            Swal.fire({
                title: '¿Seguro que desea inhabilitar? Mov. N°. ' + number,
                input: 'text',
                inputPlaceholder: 'Ingrese un motivo',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Inhabilitar",
                showLoaderOnConfirm: true,
                reverseButtons: true,
                preConfirm: (observation) => {
                    if (!observation) {
                        Swal.showValidationMessage(`Por favor ingrese un motivo`)
                    }
                    return { observation: observation }
                },
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    condition.value = 0;
                    let observation = result.value.observation;
                    const loader = loading(false, tableDetailContainer.value);
                    axios
                        .post("/payments/opticSheets/opticSheet-details/"+id+"/disable", {state: 3, observation: observation})
                        .then((response) => {
                            let indice = opticSheet.value.indice;
                            opticSheet.value.opticSheet_details[i].state = response.data.data.state;
                            opticSheet.value.total_validated = response.data.data.total_validated;
                            opticSheet.value.percentage = response.data.data.percentage;
                            opticSheets.value[indice].percentage = response.data.data.percentage;
                            notyfSuccess(response.data.message);
                            loader.hide();
                            condition.value = 1;
                        })
                        .catch((error) => {
                            notyfError();
                            loader.hide();
                        });
                }
            })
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
                        .delete("/exams/optic-sheets/" + id + "/delete")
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
            optic_sheet_type,
            userPermissions,
            table_data,
            opticSheets,
            opticSheetsPaginated,
            opticSheet,
            searchData,
            pagination,
            query,
            errors,
            opticSheetModal,
            opticSheetDetailModal,
            thisModal,
            thisDetailModal,
            condition,
            formContainer,
            tableContainer,
            tableDetailContainer,
            searchopticSheet,
            totalForPages,
            totalPages,
            pageActual,
            showFirstEllipsis,
            showLastEllipsis,
            visiblePages,
            duplicateIdentificationSheets,
            duplicateExamCodeSheets,
            unidentifiedExamCodeSheets,
            unidentifiedAnswerOrIdentificationSheets,
            showErrorsSheets,
            updateVisiblePages,
            getDataPage,
            getPreviousPage,
            getNextPage,
            disable,
            dateFormat,
            fileChanged,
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
<style scoped>
    .number_warning{
        padding: 2px 10px;
        margin: 2px;
        background: #EC7063; /*#45B39D*/
        color: #fff;
        border-radius: 5px;
    }
</style>