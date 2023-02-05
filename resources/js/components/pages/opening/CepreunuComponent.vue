<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong> {{ convocatory.process.name + '- ' + convocatory.name + ' /' }} CEPREUNU</strong></h3>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="col-5 col-md-6">
                <div class="d-flex justify-content-between align-items-center" style="width: 200px">
                    <div data-bs-toggle="popover" data-bs-content="Descargar formato Excel" data-bs-placement="top" class="d-inline-block me-2">
                        <a :href="'/opening/cepreunu/'+convocatory.id+'/export-format'">
                            <i class="fa fa-file-excel" style="color: #17A589; font-size: 33px;"></i>
                        </a>
                    </div>
                    <button class="btn btn-primary" @click="showModal(0)">
                        <i class="fas fa-upload"></i>
                        Subir archivo
                    </button>
                </div>
            </div>

            <div class="col-7 col-md-6">
                <div class="input-group mb-3 d-flex justify-content-end">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por documento de identidad / nombres" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body" ref="tableContainer">
                        <div class="table table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th style="text-align: justify">Foto</th>
                                        <th style="text-align: justify">Doc. Identidad</th>
                                        <th>Apellidos y Nombres</th>
                                        <th>Modalidad de admisión</th>
                                        <th>Carrera profesional</th>
                                        <th>Lugar de inscripción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center"
                                        v-for="(enrollment, i) in enrollments"
                                        :key="i"
                                    >
                                        <td> {{ i + 1 }} </td>
                                        <td>  </td>
                                        <td style="text-align: justify"> {{ enrollment.description }} </td>
                                        <td> {{ dateFormat(enrollment.date_process, 'DD/MM/Y') }} </td>
                                        <td>
                                            <div class="progress bg-danger-light" v-if="enrollment.percentage < 36">
                                                <div class="progress-bar bg-danger" role="progressbar" :style="{width: enrollment.percentage + '%'}" :aria-valuenow="enrollment.percentage" aria-valuemin="0" aria-valuemax="100">
                                                    {{ enrollment.percentage + '%' }}
                                                </div>
                                            </div>
                                            <div class="progress bg-warning-light" v-else-if="enrollment.percentage >= 36 && enrollment.percentage < 71">
                                                <div class="progress-bar bg-warning" role="progressbar" :style="{width: enrollment.percentage + '%'}" :aria-valuenow="enrollment.percentage" aria-valuemin="0" aria-valuemax="100">
                                                    {{ enrollment.percentage + '%' }}
                                                </div>
                                            </div>
                                            <div class="progress bg-success-light" v-else>
                                                <div class="progress-bar bg-success" role="progressbar" :style="{width: enrollment.percentage + '%'}" :aria-valuenow="enrollment.percentage" aria-valuemin="0" aria-valuemax="100">
                                                    {{ enrollment.percentage + '%' }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, enrollment, i, 1)
                                                "
                                            >
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/payments/enrollments/'+enrollment.id+'/getFile'">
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
                                                    destroy(enrollment.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="enrollments.length == 0">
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
        <div class="modal fade" id="enrollmentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="enrollmentModalLabel" aria-hidden="true" ref="enrollmentModal">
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
                            <h5 class="modal-title" id="enrollmentModalLabel">Subir postulantes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label">Subir archivo</label>
                                    <input type="file" @change="fileChanged" class="form-control" id="file" :class="{ 'is-invalid': errors.file }" accept=".xlsx"/>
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
        <div class="modal fade" id="enrollmentDetailModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="enrollmentDetailModalLabel" aria-hidden="true" ref="enrollmentDetailModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form ref="formContainerDetail">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title text-white" id="enrollmentDetailModalLabel">Detalles del recaudo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="condition = 0"></button>
                        </div>

                        <div class="modal-body mb-3" ref="tableDetailContainer">
                            <template v-if="condition">
                            <DataTable class="table table-responsive dataTable table-hover table-sm" :options="optionsDataTables" width="100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">Referencia</th>
                                        <th class="text-center">N° Movimiento</th>
                                        <th class="text-center">Fecha pago</th>
                                        <th class="text-center">Monto</th>
                                        <th class="text-center">Estado</th>
                                        <th class="text-center"></th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(detail, i) in enrollment.enrollment_details" :key="i" :class="{'table-warning': (detail.state == 4), 'table-secondary': (detail.state == 3)}">
                                        <td style="text-align: justify;">{{ detail.references }}</td>
                                        <td>{{ detail.movement_number }}</td>
                                        <td>{{ dateFormat(detail.payment_date, 'DD/MM/Y') }}</td>
                                        <td>S/ {{ detail.amount_deposited }}</td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="detail.state == 1">DISPONIBLE</span>
                                            <span class="badge badge-danger-light" v-else-if="detail.state == 2">UTILIZADO</span>
                                            <span class="badge badge-secondary-light" v-else-if="detail.state == 3">INHABILITADO</span>
                                            <span class="badge badge-warning-light" v-else-if="detail.state == 4">DUPLICADO</span>
                                        </td>
                                        <td class="table-action" v-if="detail.state == 1">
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
                                </tbody>
                            </DataTable>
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
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import moment from 'moment';
import languageSpanish from '../../../../template/json/dataTableLanguageEs.json';

export default {
    name: "CepreunuComponent",
    props: {
        convocatory: Object
    },
    setup(props) {
        const paymentEntities = ref({});
        const accounts = ref({});
        const enrollments = ref({});
        const enrollment = ref({
            file: null,
            id: null,
            ruc: null,
            class_code: null,
            type_currency: null,
            date_process: null,
            enrollment_account: null,
            data_headboard: null,
            total_records: null,
            total_payments: null,
            total_deposits: null,
            total_arrears: null,
            data_totals: null,
            total_validated: null,
            percentage: null,
            pe_index: null,
            account_id: null,
            enrollment_details: null,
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
        const enrollmentModal = ref(null);
        const enrollmentDetailModal = ref(null);
        const table_data = ref({});
        const optionsDataTables = ref({
            language: null
        });

        let thisModal = null;
        let thisDetailModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(enrollmentModal.value);
            thisDetailModal = new Modal(enrollmentDetailModal.value, {focus: false});
            optionsDataTables.value.language = languageSpanish;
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

        const showModal = (c, data = null, i = null, details = 0) => {
            clear();
            condition.value = c;
            if(details) thisDetailModal.show();
            else thisModal.show();

            if(c){
                let details = data.enrollment_details;
                enrollment.value.id = data.id;
                enrollment.value.ruc = data.ruc;
                enrollment.value.class_code = data.class_code;
                enrollment.value.type_currency = data.type_currency;
                enrollment.value.date_process = dateFormat(data.date_process, 'dd/mm/Y');
                enrollment.value.enrollment_account = data.enrollment_account;
                enrollment.value.data_headboard = data.data_headboard;
                enrollment.value.total_records = data.total_records;
                enrollment.value.total_payments = data.total_payments;
                enrollment.value.total_deposits = data.total_deposits;
                enrollment.value.total_arrears = data.total_arrears;
                enrollment.value.data_totals = data.data_totals;
                enrollment.value.total_validated = data.total_validated;
                enrollment.value.enrollment_details = details;
                enrollment.value.indice = i;
            }
        };

        const clear = () => {
            document.getElementById("file").value = null;
            condition.value = null;
            errors.value = {};
            enrollment.value.id = null;
            enrollment.value.ruc = null;
            enrollment.value.class_code = null;
            enrollment.value.type_currency = null;
            enrollment.value.date_process = null;
            enrollment.value.enrollment_account = null;
            enrollment.value.data_headboard = null;
            enrollment.value.total_records = null;
            enrollment.value.total_payments = null;
            enrollment.value.total_deposits = null;
            enrollment.value.total_arrears = null;
            enrollment.value.data_totals = null;
            enrollment.value.total_validated = null;
            enrollment.value.enrollment_details = null;
            enrollment.value.pe_index = null;
            enrollment.value.account_id = null;
            enrollment.value.file = null;
            enrollment.value.indice = null;
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        }

        const fileChanged = (e) => {
            enrollment.value.file = e.target.files[0];
            console.log(enrollment.value.file);
        };

        const getAccounts = () => {
            accounts.value = paymentEntities.value[enrollment.value.pe_index].accounts;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/opening/cepreunu/"+props.convocatory.id+"/getAllData?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    enrollments.value = response.data.data;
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
            let data = {
                file: enrollment.value.file
            };
            const loader = loading(false, formContainer.value);
            axios
                .post("/opening/cepreunu/"+props.convocatory.id+"/store", data, {headers : {'content-type': 'multipart/form-data'}})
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
            let data = enrollment.value;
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
            axios.post("/payments/cepreunu/search", {description: searchData.value})
                .then((response) => {
                    enrollments.value = response.data.data;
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
                        .post("/payments/cepreunu/enrollment-details/"+id+"/disable", {state: 3, observation: observation})
                        .then((response) => {
                            let indice = enrollment.value.indice;
                            enrollment.value.enrollment_details[i].state = response.data.data.state;
                            enrollment.value.total_validated = response.data.data.total_validated;
                            enrollment.value.percentage = response.data.data.percentage;
                            enrollments.value[indice].percentage = response.data.data.percentage;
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
                        .delete("/payments/cepreunu/" + id)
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
            optionsDataTables,
            table_data,
            accounts,
            paymentEntities,
            enrollments,
            enrollment,
            searchData,
            pagination,
            query,
            errors,
            enrollmentModal,
            enrollmentDetailModal,
            thisModal,
            thisDetailModal,
            condition,
            formContainer,
            tableContainer,
            tableDetailContainer,
            disable,
            dateFormat,
            getAccounts,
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
