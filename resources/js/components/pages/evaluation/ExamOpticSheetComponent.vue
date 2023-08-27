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
                                <div class="col-md-6">
                                    <select v-model="totalForPages" class="form-select w-25" @change="getDataPage(1)">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="75">75</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group mb-3">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Buscar por N° Operación / DNI / Nombres" v-model="searchopticSheet" @input="getDataPage(1)">
                                            <button class="btn btn-secondary disabled" type="button">Buscar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <template v-if="condition">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm" width="100%">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th class="text-center">Referencia</th>
                                            <th class="text-center">N° Movimiento</th>
                                            <th class="text-center">Fecha pago</th>
                                            <th class="text-center">Monto</th>
                                            <th class="text-center">Estado</th>
                                            <th class="text-center" v-if="userPermissions.includes('disable_detail_opticSheets')"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <tr v-for="(detail, i) in opticSheetsPaginated" :key="i" :class="{'table-warning': (detail.state == 4), 'table-secondary': (detail.state == 3)}">
                                            <td style="text-align: justify;">{{ detail.references }}</td>
                                            <td>{{ detail.movement_number }}</td>
                                            <td>{{ dateFormat(detail.payment_date, 'DD/MM/Y') }}</td>
                                            <td>S/ {{ detail.amount_deposited_format }}</td>
                                            <td>
                                                <span class="badge badge-success-light" v-if="detail.state == 1">DISPONIBLE</span>
                                                <span class="badge badge-danger-light" v-else-if="detail.state == 2">UTILIZADO</span>
                                                <span class="badge badge-secondary-light" v-else-if="detail.state == 3">INHABILITADO</span>
                                                <span class="badge badge-warning-light" v-else-if="detail.state == 4">DUPLICADO</span>
                                            </td>
                                            <td class="table-action" v-if="detail.state == 1 && userPermissions.includes('disable_detail_opticSheets')">
                                                <a
                                                    href="#"
                                                    title="Inhabilitar"
                                                    @click.prevent="
                                                        disable(detail.id, i, detail.movement_number)
                                                    "
                                                >
                                                    <vue-feather
                                                        type="lock"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                            <td v-else></td>
                                        </tr>
                                        <tr v-if="opticSheetsPaginated.length == 0" class="text-center">
                                            <td colspan="6">No se encontraron registros</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="{'disabled': pageActual == 1}">
                                            <a class="page-link" @click="getPreviousPage()">Previous</a>
                                        </li>
                                        <li class="page-item" v-for="page in totalPages" :key="page" @click="getDataPage(page)">
                                            <a class="page-link" :class="{'active': page == pageActual}" href="#">{{ page }}</a>
                                        </li>
                                        <li class="page-item" @click="getNextPage()" :class="{'disabled': pageActual == totalPages}">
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
        const optic_sheet_type = {
            identification: 'HOJAS DE IDENTIFICACIÓN',
            answer: 'HOJAS DE RESPUESTAS',
            key: 'HOJAS DE CLAVES'
        }
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();
        const opticSheets = ref({});
        const opticSheet = ref({
            id: null,
            type: null,
            total: null,
            file: null,
            exam_id: null,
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
                list = list.filter(e => (e.movement_number.includes(search) || (e.references).toLowerCase().includes(search.toLowerCase())));
            }

            return Math.ceil(list.length / totalForPages.value);
        });

        const getDataPage = (noPage) => {
            pageActual.value = noPage;
            let list = opticSheet.value.opticSheet_details;
            let init = (noPage * totalForPages.value) - totalForPages.value;
            let end = (noPage * totalForPages.value);
            let search = searchopticSheet.value;

            if(search){
                opticSheetsPaginated.value = list.filter(e => (e.movement_number.includes(search) || (e.references).toLowerCase().includes(search.toLowerCase())));
                opticSheetsPaginated.value = opticSheetsPaginated.value.slice(init, end);
            }else{
                opticSheetsPaginated.value = list.slice(init, end);
            }
        }

        const getPreviousPage = () => {
            if(pageActual.value > 1) pageActual.value--;
            getDataPage(pageActual.value);
        }

        const getNextPage = () => {
            if(pageActual.value < totalPages.value) pageActual.value++;
            getDataPage(pageActual.value);
        }

        const showModal = (c, data = null, i = null, details = 0) => {
            clear();
            condition.value = c;
            if(details) thisDetailModal.show();
            else thisModal.show();

            if(c){
                let details = data.opticSheet_details;
                opticSheet.value.id = data.id;
                opticSheet.value.ruc = data.ruc;
                opticSheet.value.class_code = data.class_code;
                opticSheet.value.type_currency = data.type_currency;
                opticSheet.value.date_process = dateFormat(data.date_process, 'dd/mm/Y');
                opticSheet.value.opticSheet_account = data.opticSheet_account;
                opticSheet.value.data_headboard = data.data_headboard;
                opticSheet.value.total_records = data.total_records;
                opticSheet.value.total_payments = data.total_payments;
                opticSheet.value.total_deposits = data.total_deposits;
                opticSheet.value.total_arrears = data.total_arrears;
                opticSheet.value.data_totals = data.data_totals;
                opticSheet.value.total_validated = data.total_validated;
                opticSheet.value.opticSheet_details = details;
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
            opticSheet.value.ruc = null;
            opticSheet.value.class_code = null;
            opticSheet.value.type_currency = null;
            opticSheet.value.date_process = null;
            opticSheet.value.opticSheet_account = null;
            opticSheet.value.data_headboard = null;
            opticSheet.value.total_records = null;
            opticSheet.value.total_payments = null;
            opticSheet.value.total_deposits = null;
            opticSheet.value.total_arrears = null;
            opticSheet.value.data_totals = null;
            opticSheet.value.total_validated = null;
            opticSheet.value.opticSheet_details = null;
            opticSheet.value.pe_index = null;
            opticSheet.value.account_id = null;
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
