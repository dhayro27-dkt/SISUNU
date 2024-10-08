<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Recaudos</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <button class="btn btn-primary mb-3" @click="showModal(0)" v-if="userPermissions.includes('create_collections')">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button>
            </div>

            <div class="col-7 col-md-6">
                <div class="input-group mb-3 d-flex justify-content-end" v-if="userPermissions.includes('search_collections')">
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
                                        <th style="text-align: justify">Descripción</th>
                                        <th>Fecha</th>
                                        <th>Proceso de pagos</th>
                                        <th>Detalles</th>
                                        <th v-if="userPermissions.includes('download_file_collections')">Archivo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center"
                                        v-for="(collection, i) in collections"
                                        :key="i"
                                    >
                                        <td> {{ i + 1 }} </td>
                                        <td style="text-align: justify"> {{ collection.description }} </td>
                                        <td> {{ dateFormat(collection.date_process, 'DD/MM/Y') }} </td>
                                        <td>
                                            <div class="progress bg-danger-light" v-if="collection.percentage < 36">
                                                <div class="progress-bar bg-danger" role="progressbar" :style="{width: collection.percentage + '%'}" :aria-valuenow="collection.percentage" aria-valuemin="0" aria-valuemax="100">
                                                    {{ collection.percentage + '%' }}
                                                </div>
                                            </div>
                                            <div class="progress bg-warning-light" v-else-if="collection.percentage >= 36 && collection.percentage < 71">
                                                <div class="progress-bar bg-warning" role="progressbar" :style="{width: collection.percentage + '%'}" :aria-valuenow="collection.percentage" aria-valuemin="0" aria-valuemax="100">
                                                    {{ collection.percentage + '%' }}
                                                </div>
                                            </div>
                                            <div class="progress bg-success-light" v-else>
                                                <div class="progress-bar bg-success" role="progressbar" :style="{width: collection.percentage + '%'}" :aria-valuenow="collection.percentage" aria-valuemin="0" aria-valuemax="100">
                                                    {{ collection.percentage + '%' }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, collection, i, 1)
                                                "
                                                v-if="userPermissions.includes('show_detail_collections')"
                                            >
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action" v-if="userPermissions.includes('download_file_collections')">
                                            <a :href="'/payments/collections/'+collection.id+'/getFile'">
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
                                                    destroy(collection.id)
                                                "
                                                v-if="userPermissions.includes('delete_collections')"
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="collections.length == 0">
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
        <div class="modal fade" id="collectionIdModal" tabindex="-1" aria-labelledby="collectionModalLabel" aria-hidden="true" ref="collectionModal">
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
                            <h5 class="modal-title" id="collectionModalLabel">Subir recaudo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="pe_index" class="form-label">Entidad de pago</label>
                                    <select class="form-select" v-model="collection.pe_index" @change="getAccounts()"  :class="{ 'is-invalid': errors.pe_index }">
                                        <option v-for="(r, i) in paymentEntities" :value="i" :key="i">{{ r.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.pe_index">
                                        {{ errors.pe_index[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="account_id" class="form-label">Cuenta</label>
                                    <select class="form-select" v-model="collection.account_id"  :class="{ 'is-invalid': errors.account_id }">
                                        <option v-for="(a, i) in accounts" :value="a.id" :key="i">{{ a.value }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.account_id">
                                        {{ errors.account_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label">Subir archivo</label>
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

        <!-- Modal -->
        <div class="modal fade" id="collectionDetailModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="collectionDetailModalLabel" aria-hidden="true" ref="collectionDetailModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form ref="formContainerDetail">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title text-white" id="collectionDetailModalLabel">Detalles del recaudo</h5>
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
                                            <input type="text" class="form-control" placeholder="Buscar por N° Operación / DNI / Nombres" v-model="searchCollection" @input="getDataPage(1)">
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
                                            <th class="text-center" v-if="userPermissions.includes('disable_detail_collections')"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <tr v-for="(detail, i) in collectionsPaginated" :key="i" :class="{'table-warning': (detail.state == 4), 'table-secondary': (detail.state == 3)}">
                                            <td style="text-align: justify;">{{ detail.references }}</td>
                                            <td>{{ detail.movement_number }}</td>
                                            <td>{{ dateFormat(detail.payment_date, 'DD/MM/Y') }}</td>
                                            <td>S/ {{ detail.amount_deposited_format }}</td>
                                            <td>
                                                <span class="badge badge-success-light" v-if="detail.state == 1">NO ASOCIADO</span>
                                                <span class="badge badge-danger-light" v-else-if="detail.state == 2">ASOCIADO</span>
                                                <span class="badge badge-secondary-light" v-else-if="detail.state == 3">INHABILITADO</span>
                                                <span class="badge badge-warning-light" v-else-if="detail.state == 4">DUPLICADO</span>
                                            </td>
                                            <td class="table-action" v-if="detail.state == 1 && userPermissions.includes('disable_detail_collections')">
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
                                        <tr v-if="collectionsPaginated.length == 0" class="text-center">
                                            <td colspan="6">No se encontraron registros</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="{'disabled': pageActual == 1}">
                                            <a class="page-link" @click.prevent="getPreviousPage()">Previous</a>
                                        </li>
                                        <li class="page-item" :class="{'active': page == pageActual}" v-for="page in totalPages" :key="page" @click.prevent="getDataPage(page)">
                                            <a class="page-link" href="#">{{ page }}</a>
                                        </li>
                                        <li class="page-item" @click.prevent="getNextPage()" :class="{'disabled': pageActual == totalPages}">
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
    name: "CollectionComponent",
    setup() {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const paymentEntities = ref({});
        const accounts = ref({});
        const collections = ref({});
        const collection = ref({
            id: null,
            ruc: null,
            class_code: null,
            type_currency: null,
            date_process: null,
            collection_account: null,
            data_headboard: null,
            total_records: null,
            total_payments: null,
            total_deposits: null,
            total_arrears: null,
            data_totals: null,
            total_validated: null,
            percentage: null,
            file: null,
            pe_index: null,
            account_id: null,
            collection_details: null,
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
        const collectionModal = ref(null);
        const collectionDetailModal = ref(null);
        const table_data = ref({});

        let thisModal = null;
        let thisDetailModal = null;

        //collections-details pagination
        const totalForPages = ref(10);
        const collectionsPaginated = ref([]);
        const pageActual = ref(1);
        const searchCollection = ref("");

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();

            getPaymentEntities();
            getData();
            thisModal = new Modal(collectionModal.value);
            thisDetailModal = new Modal(collectionDetailModal.value, {focus: false});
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

        const totalPages = computed(() => {
            let search = searchCollection.value;
            let list = collection.value.collection_details;
            if(search){
                list = list.filter(e => (e.movement_number.includes(search) || (e.references).toLowerCase().includes(search.toLowerCase())));
            }

            return Math.ceil(list.length / totalForPages.value);
        });

        const getDataPage = (noPage) => {
            pageActual.value = noPage;
            let list = collection.value.collection_details;
            let init = (noPage * totalForPages.value) - totalForPages.value;
            let end = (noPage * totalForPages.value);
            let search = searchCollection.value;

            if(search){
                collectionsPaginated.value = list.filter(e => (e.movement_number.includes(search) || (e.references).toLowerCase().includes(search.toLowerCase())));
                collectionsPaginated.value = collectionsPaginated.value.slice(init, end);
            }else{
                collectionsPaginated.value = list.slice(init, end);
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
                let details = data.collection_details;
                collection.value.id = data.id;
                collection.value.ruc = data.ruc;
                collection.value.class_code = data.class_code;
                collection.value.type_currency = data.type_currency;
                collection.value.date_process = dateFormat(data.date_process, 'dd/mm/Y');
                collection.value.collection_account = data.collection_account;
                collection.value.data_headboard = data.data_headboard;
                collection.value.total_records = data.total_records;
                collection.value.total_payments = data.total_payments;
                collection.value.total_deposits = data.total_deposits;
                collection.value.total_arrears = data.total_arrears;
                collection.value.data_totals = data.data_totals;
                collection.value.total_validated = data.total_validated;
                collection.value.collection_details = details;
                collection.value.indice = i;
                searchCollection.value = "";
                getDataPage(1);
            }
        };

        const clear = () => {
            document.getElementById("file").value = null;
            condition.value = null;
            errors.value = {};
            collection.value.id = null;
            collection.value.ruc = null;
            collection.value.class_code = null;
            collection.value.type_currency = null;
            collection.value.date_process = null;
            collection.value.collection_account = null;
            collection.value.data_headboard = null;
            collection.value.total_records = null;
            collection.value.total_payments = null;
            collection.value.total_deposits = null;
            collection.value.total_arrears = null;
            collection.value.data_totals = null;
            collection.value.total_validated = null;
            collection.value.collection_details = null;
            collection.value.pe_index = null;
            collection.value.account_id = null;
            collection.value.file = null;
            collection.value.indice = null;
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        }

        const getPaymentEntities = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/payments/payment-entities/get-accounts-for-collections"
                )
                .then((response) => {
                    paymentEntities.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const fileChanged = (e) => {
            collection.value.file = e.target.files[0];
            console.log(collection.value.file);
        };

        const getAccounts = () => {
            accounts.value = paymentEntities.value[collection.value.pe_index].accounts;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/payments/collections/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    collections.value = response.data.data;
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
                account_id: collection.value.account_id,
                pe_index: collection.value.pe_index,
                file: collection.value.file
            };
            const loader = loading(false, formContainer.value);
            axios
                .post("/payments/collections", data, {headers : {'content-type': 'multipart/form-data'}})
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
            let data = collection.value;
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
            axios.post("/payments/collections/search", {description: searchData.value})
                .then((response) => {
                    collections.value = response.data.data;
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
                        .post("/payments/collections/collection-details/"+id+"/disable", {state: 3, observation: observation})
                        .then((response) => {
                            let indice = collection.value.indice;
                            collection.value.collection_details[i].state = response.data.data.state;
                            collection.value.total_validated = response.data.data.total_validated;
                            collection.value.percentage = response.data.data.percentage;
                            collections.value[indice].percentage = response.data.data.percentage;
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
                        .delete("/payments/collections/" + id)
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
            userPermissions,
            table_data,
            accounts,
            paymentEntities,
            collections,
            collectionsPaginated,
            collection,
            searchData,
            pagination,
            query,
            errors,
            collectionModal,
            collectionDetailModal,
            thisModal,
            thisDetailModal,
            condition,
            formContainer,
            tableContainer,
            tableDetailContainer,
            searchCollection,
            totalForPages,
            totalPages,
            pageActual,
            getDataPage,
            getPreviousPage,
            getNextPage,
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
