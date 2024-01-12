<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Depositos</strong></h3>
            </div>

            <div class="col-md-auto ms-auto text-end mt-n1">
                <div class="d-inline-block" v-if="userPermissions.includes('search_deposits')">
                    <a
                        href="#"
                        class="btn btn-secondary me-2"
                        @click.prevent="conditionDeposit(3)"
                    >
                        <i class="fas fa-search"></i> Buscar</a
                    >
                </div>

                <div class="d-inline-block" v-if="userPermissions.includes('create_deposits')">
                    <a
                        href="#"
                        class="btn btn-primary"
                        @click.prevent="conditionDeposit(2)"
                    >
                        <i class="fas fa-plus"></i> Nuevo</a
                    >
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-md-1" id="tableId">
                <div class="card">
                    <!-- <div class="card-header pb-0 mb-0">
                        <div class="card-title mb-0">Registros</div>
                    </div> -->
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-hover text-center" style="color: #000">
                                <thead>
                                    <tr style="vertical-align: middle;">
                                        <th></th>
                                        <th>Código</th>
                                        <th>Núm. Ident.</th>
                                        <th>Concepto de pago</th>
                                        <th>N° de Cuenta</th>
                                        <th>N° Movimiento</th>
                                        <th>Fecha</th>
                                        <th style="width: 110px">Monto</th>
                                        <th>Estado</th>
                                        <th v-if="userPermissions.includes('update_deposits') || userPermissions.includes('delete_deposits')">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(deposit, i) in deposits" :key="deposit.id" >
                                        <tr :class="{'color-validated': deposit.collection_detail_id}">
                                            <td v-if="deposit.collection_detail_id" title="validado" class="bg-validation-table"> <i class="fas fa-check-circle check-validation"></i> </td>
                                            <td v-else></td>
                                            <td @click="showDepositDetails(i)" v-if="deposit.deposit_details.length" style="cursor: pointer;">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <div class="me-2">
                                                        <i class="fas fa-circle-plus" style="font-size: 15px; color: #2874A6;"></i>
                                                    </div>
                                                    <div>{{ deposit.id }}</div>
                                                </div>
                                            </td>
                                            <td v-else>{{ deposit.id }}</td>
                                            <td> {{ deposit.document_number }} </td>
                                            <td v-if="deposit.deposit_details.length"> - </td>
                                            <td v-else> {{ deposit.payment_concept.description }} </td>
                                            <td> {{ deposit.account.payment_entity.name }} ({{ deposit.account.value }}) </td>
                                            <td> {{ deposit.movement_number }} </td>
                                            <td> {{ dateFormat(deposit.payment_date, 'DD/MM/Y') }} </td>
                                            <td> S/ {{ deposit.amount_deposited_format }}</td>
                                            <td>
                                                <span class="bg-state-success" v-if="deposit.state">DISPONIBLE</span>
                                                <span class="bg-state-danger" v-else>UTILIZADO</span>
                                            </td>
                                            <td class="table-action" v-if="userPermissions.includes('update_deposits') || userPermissions.includes('delete_deposits')">
                                                <a
                                                    href="#"
                                                    title="Editar"
                                                    @click.prevent="
                                                        conditionDeposit(1, deposit, i)
                                                    "
                                                    v-if="deposit.state && userPermissions.includes('update_deposits')"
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
                                                        deleteDeposit(deposit.id)
                                                    "
                                                    v-if="deposit.state && userPermissions.includes('delete_deposits')"
                                                >
                                                    <vue-feather
                                                        type="trash"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr v-if="deposit.show_details">
                                            <td style="background: #F2F3F4; border-right: 1px solid #F2F3F4; border-top: 1px solid #ABB2B9; border-bottom: 1px solid #ABB2B9" ></td>
                                            <td colspan="9" style="background: #F2F3F4; border-top: 1px solid #ABB2B9; border-bottom: 1px solid #ABB2B9">
                                                <table class="table mb-0" style="color: #000;">
                                                    <tr>
                                                        <th>Código</th>
                                                        <th>Concepto de pago</th>
                                                        <th>Monto </th>
                                                        <th>Estado </th>
                                                    </tr>
                                                    <template v-for="(d, i) in deposit.deposit_details" :key="d.id" >
                                                        <tr>
                                                            <td> {{ d.id }} </td>
                                                            <td> {{ d.payment_concept.description }} </td>
                                                            <td> S/ {{ d.amount_deposited_format }}</td>
                                                            <td>
                                                                <span class="badge badge-success-light" v-if="d.state">DISPONIBLE</span>
                                                                <span class="badge badge-danger-light" v-else>UTILIZADO</span>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </table>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr v-if="deposits.length == 0">
                                        <td colspan="10" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : searchDeposit()"
                        ></pagination>
                    </div>
                </div>
            </div>
            <!-- Crear o actualizar Paises -->
            <div class="col-md-6 col-xxl-4 d-none order-1 order-md-2" id="createId" >
                <div class="card">
                    <div class="card-header pb-0 mb-0">
                        <div class="row">
                            <div class="mb-0 col-6"><strong>{{ condition === 1 ? 'Actualizar' : (condition === 2 ? 'Nuevo' : 'Buscar') }} Deposito</strong></div>
                            <div class="col-6" style="text-align: right;" v-if="condition === 2">
                                <button class="p-0 border-0 add-collection"  @click="showModal()">
                                    <i class="fas fa-plus-circle"></i> Recaudo
                                </button>
                            </div>
                        </div>
                        <hr class=" mb-0">
                    </div>
                    <div class="card-body">
                        <form @submit.prevent=" condition === 1 ? updateDeposit() : condition === 2 ? storeDeposit() : searchDeposit()" ref="formContainer">
                            <div class="row" >
                                <div class="mb-3 col-md-5">
                                    <label class="form-label">Tipo de Documento</label>
                                    <select class="form-select" v-model="deposit.document_type_id" :class="{ 'is-invalid': errors.document_type_id }">
                                        <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.document_type_id">
                                        {{ errors.document_type_id[0] }}
                                    </div>
                                </div>

                                <div class="mb-3 col-md-7">
                                    <label class="form-label">N° de Documento</label>
                                    <div class="input-group" v-if="deposit.document_type_id == 1 && condition === 2">
                                        <input type="text" class="form-control" v-model="deposit.document_number" :class="{ 'is-invalid': errors.document_number }" @input="clearPerson()" @keydown.enter.prevent="getDataPerson()">
                                        
                                        <span class="input-group-text text-white bg-success" v-if="verifyPersonBool">
                                            <i class="fas fa-check" > </i>
                                        </span>

                                        <button class="btn btn-secondary" type="button" @click.prevent="getDataPerson()" v-else>
                                            <i class="fas fa-search" > </i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control" v-model="deposit.document_number" :class="{ 'is-invalid': errors.document_number }" v-else>
                                    <div class="invalid-feedback" v-if="errors.document_number">
                                        {{ errors.document_number[0] }}
                                    </div>
                                </div>

                                <template v-if="condition != 3">
                                    <div class="mb-3 col-md-12" v-if="boolQuery">
                                        <label class="form-label">Nombres completos</label>
                                        <input type="text" v-model="deposit.fullname" class="form-control" :disabled="true"/>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Concepto de pago</label>
                                        <select class="form-select" v-model="deposit.payment_concept_id"  :class="{ 'is-invalid': errors.payment_concept_id }">
                                            <option :value="pc.id" v-for="(pc, i) in payment_concepts" :key="i">{{ pc.description }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.payment_concept_id">
                                            {{ errors.payment_concept_id[0] }}
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Entidad de pago</label>
                                        <input type="text" class="form-control" v-if="deposit.collection_detail_id" :value="deposit.payment_entity_name" disabled />
                                        <select class="form-select" v-model="deposit.payment_entity_id"  :class="{ 'is-invalid': errors.payment_entity_id }" @change="getAccounts()" :disabled="deposit.collection_detail_id" v-else>
                                            <option :value="pe.id" v-for="(pe, i) in payment_entities" :key="i">{{ pe.name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.payment_entity_id">
                                            {{ errors.payment_entity_id[0] }}
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Cuenta de pago</label>
                                        <input type="text" class="form-control" v-if="deposit.collection_detail_id" :value="deposit.account_value" disabled />
                                        <select class="form-select" v-model="deposit.account_id"  :class="{ 'is-invalid': errors.account_id }" :disabled="deposit.collection_detail_id" v-else>
                                            <option :value="a.id" v-for="(a, i) in accounts" :key="i">{{ a.value }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.account_id">
                                            {{ errors.account_id[0] }}
                                        </div>
                                    </div>
                                </template>

                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Número de movimiento</label>
                                    <input type="text" class="form-control" v-if="deposit.collection_detail_id" :value="deposit.movement_number" disabled />
                                    <input type="text" v-model="deposit.movement_number" class="form-control" :class="{ 'is-invalid': errors.movement_number }" v-else/>
                                    <div class="invalid-feedback" v-if="errors.movement_number">
                                        {{ errors.movement_number[0] }}
                                    </div>
                                </div>

                                <template v-if="condition != 3">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Fecha de pago</label>
                                        <input type="text" class="form-control" v-if="deposit.collection_detail_id" :value="dateFormat(deposit.payment_date, 'DD/MM/Y')" disabled />
                                        <input type="date" v-model="deposit.payment_date" class="form-control" :class="{ 'is-invalid': errors.payment_date }" v-else/>
                                        <div class="invalid-feedback" v-if="errors.payment_date">
                                            {{ errors.payment_date[0] }}
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Monto</label>
                                        <input type="text" class="form-control" v-if="deposit.collection_detail_id" :value="deposit.amount_deposited" disabled />
                                        <input type="text" v-model="deposit.amount_deposited" class="form-control" :class="{ 'is-invalid': errors.amount_deposited }" v-else/>
                                        <div class="invalid-feedback" v-if="errors.amount_deposited">
                                            {{ errors.amount_deposited[0] }}
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Observación</label>
                                        <input type="text" v-model="deposit.observation" class="form-control" :class="{ 'is-invalid': errors.observation }"/>
                                        <div class="invalid-feedback" v-if="errors.observation">
                                            {{ errors.observation[0] }}
                                        </div>
                                    </div>
                                    <template v-if="condition !== 1">
                                        <div class="mb-3 col-md-12">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="both_inscription" value="1" v-model="deposit.both_inscription">
                                                <label class="form-check-label" for="both_inscription">Inscripción de admisión y simulacro</label>
                                            </div>
                                        </div>
                                    </template>
                                </template>
                            </div>

                            <div class="text-end">
                                <button type="button" class="btn btn-light me-2" @click="clearDeposit">
                                    Cancelar
                                </button>
                                <button class="btn btn-success" type="submit" v-if="condition != 2 || deposit.document_type_id != 1 || verifyPersonBool">
                                    {{ condition === 1 ? "Modificar" : condition === 2 ? "Guardar" : "Buscar" }}
                                </button>
                                <button class="btn btn-success" type="button" v-else disabled>
                                    Guardar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Fin Crear o actualizar Paises -->
        </div>

        <!-- Modal -->
        <div class="modal fade" id="collectionDetailIdModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="collectionDetailModalLabel" aria-hidden="true" ref="collectionDetailModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="collectionDetailModalLabel">
                            Agregar Recaudo
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchCollectionDetails" placeholder="Buscar por DNI / Nombres / N° Operación" v-model="data_search" @keyup.enter="getCollectionDetails">
                                <button class="btn btn-primary" type="button" @click="getCollectionDetails">BUSCAR</button>
                            </div>
                        </div>

                        <div class="">
                            <table class="table table-responsive table-hover table-sm table-bordered" width="100%" ref="tableDetailContainer">
                                <thead class="text-center">
                                    <tr>
                                        <th>Referencia</th>
                                        <th>N° Movimiento</th>
                                        <th>Fecha pago</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(detail, i) in collection_details" :key="i" :class="{'table-warning': (detail.state == 4), 'table-secondary': (detail.state == 3), 'collection-details': (detail.state == 1), 'block-details': (detail.state != 1)}" @click="detail.state == 1 ? addCollectionDetail(detail) : false">
                                        <td style="text-align: justify;">{{ detail.references }}</td>
                                        <td>{{ detail.movement_number }}</td>
                                        <td>{{ dateFormat(detail.payment_date, 'DD/MM/Y') }}</td>
                                        <td>S/ {{ detail.amount_deposited }}</td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="detail.state == 1">DISPONIBLE</span>
                                            <span class="badge badge-danger-light" v-else-if="detail.state == 2">ASOCIADO</span>
                                            <span class="badge badge-secondary-light" v-else-if="detail.state == 3">INHABILITADO</span>
                                            <span class="badge badge-warning-light" v-else-if="detail.state == 4">DUPLICADO</span>
                                        </td>
                                    </tr>
                                    <tr v-if="collection_details.length == 0">
                                        <td colspan="6" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                    </div>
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
    name: "DepositComponent",
    setup() {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const deposits = ref([]);
        const collection_details = ref([]);
        const document_types = ref([]);
        const payment_concepts = ref([]);
        const payment_entities = ref([]);
        const accounts = ref([]);
        const deposit = ref({
            id: null,
            document_type_id: null,
            document_type: null,
            document_number: null,
            fullname: null,
            first_surname: null,
            second_surname: null,
            name: null,
            payment_date: null,
            movement_number: null,
            amount_deposited: null,
            state: null,
            observation: null,
            both_inscription: false,
            payment_concept_id: null,
            payment_concept: null,
            collection_detail_id: null,
            collection_detail: null,
            payment_entity_id: null,
            payment_entity_name: null,
            account_id: null,
            account: null,
            account_value: null,
            created_at: null,
            updated_at: null,
            indice: null,
        });

        const indexDeposit = ref(null);

        const boolQuery = ref(false);
        const verifyPersonBool = ref(false);

        const pagination = ref({
            current_page: null,
            last_page: null,
            path: null,
            from: null,
            to: null,
            total: null,
        });
        const query = ref("");
        const data_search = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const tableDetailContainer = ref(null);
        const $loading = useLoading();

        const collectionDetailModal = ref(null);

        let thisModal = null;

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();

            getDocumentTypes();
            getPaymentConcepts();
            getPaymentEntities();
            getData();
            conditionDeposit(2);
            thisModal = new Modal(collectionDetailModal.value);
        });

        const boolDepositDetails = computed(() => {
            let data = {};
            for(let i in deposits.value) data[i] = false;
            
            return data;
        });

        const showDepositDetails = (i) => {
            if(deposits.value[i].deposit_details.length) deposits.value[i].show_details = !deposits.value[i].show_details;

            clearDeposit();
        }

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

        const getDataPerson = () => {
            let data = {
                document_type_id: deposit.value.document_type_id,
                document_number: deposit.value.document_number,
            };

            boolQuery.value = false;

            const loader = loading(false, formContainer.value);
            axios.post("/person/getdatabydni", data)
                .then((response) => {
                    if(response.data.exists){
                        deposit.value.fullname = response.data.person.apellidoPaterno + " " + response.data.person.apellidoMaterno + ", " + response.data.person.nombres;
                        boolQuery.value = true;
                    }else{
                        notyf.open({
                            type: 'warning',
                            message: "No se encontró registros...",
                            position: {
                                x: "right",
                                y: "top",
                            },
                        });
                    }

                    verifyPersonBool.value = true;

                    loader.hide();
                })
                .catch((error) => {
                    console.log(error);
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();

                    verifyPersonBool.value = true;
                });
        }

        const clearPerson = () => {
            verifyPersonBool.value = false;
            boolQuery.value = false;
            deposit.value.first_surname = "";
            deposit.value.second_surname = "";
            deposit.value.name = "";
        }

        const showModal = () => {
            const myModal = document.getElementById('collectionDetailIdModal')
            const myInput = document.getElementById('searchCollectionDetails')

            myModal.addEventListener('shown.bs.modal', () => {
                myInput.focus()
            })

            data_search.value = null;
            collection_details.value = [];
            thisModal.show();
        };

        const conditionDeposit = (c, data = null, i = null) => {
            clearPerson();
            if(c === 1 && !userPermissions.value.includes('update_deposits')) return;
            else if(c === 2 && !userPermissions.value.includes('create_deposits')) return;
            else if(c === 3 && !userPermissions.value.includes('search_deposits')) return;

            clearDeposit();
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-12");
            table.classList.add("col-md-6");
            table.classList.add("col-xxl-8");
            create.classList.remove("d-none");
            create.classList.add("d-block");

            condition.value = c;

            if (c === 1) {
                deposit.value.id = data.id;
                deposit.value.document_type_id = data.document_type_id;
                deposit.value.document_type = data.document_type;
                deposit.value.document_number = data.document_number;
                deposit.value.payment_date = data.payment_date;
                deposit.value.movement_number = data.movement_number;
                deposit.value.amount_deposited = data.amount_deposited;
                deposit.value.state = data.state;
                deposit.value.observation = data.observation;
                deposit.value.both_inscription = data.both_inscription ? true : false;
                deposit.value.payment_concept_id = data.payment_concept_id;
                deposit.value.payment_concept = data.payment_concept;
                deposit.value.payment_entity_id = data.account.payment_entity_id;
                deposit.value.payment_entity_name = data.account.payment_entity.name;
                getAccounts();
                deposit.value.account_id = data.account_id;
                deposit.value.account_value = data.account.value;
                deposit.value.account = data.account;
                deposit.value.collection_detail_id = data.collection_detail_id;
                deposit.value.collection_detail = data.collection_detail;
                deposit.value.indice = i;
            }

        };

        const clearDeposit = () => {
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-md-6");
            table.classList.remove("col-xxl-8");
            table.classList.add("col-12");
            create.classList.remove("d-block");
            create.classList.add("d-none");
            condition.value = null;
            errors.value = {};
            deposit.value.id = null;
            deposit.value.document_type_id = null;
            deposit.value.document_type = null;
            deposit.value.document_number = null;
            deposit.value.payment_date = null;
            deposit.value.movement_number = null;
            deposit.value.amount_deposited = null;
            deposit.value.state = null;
            deposit.value.observation = null;
            deposit.value.both_inscription = false;
            deposit.value.payment_concept_id = null;
            deposit.value.payment_concept = null;
            deposit.value.payment_entity_id = null;
            deposit.value.account_id = null;
            deposit.value.account = null;
            deposit.value.collection_detail_id = null;
            deposit.value.collection_detail = null;
            deposit.value.indice = null;
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const getCollectionDetails = () => {
            const loader = loading(false, tableDetailContainer.value);
            axios
                .post("/payments/collections/collection-details/alldata", {data_search: data_search.value})
                .then((response) => {
                    collection_details.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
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

        const getPaymentConcepts = () => {
            axios
                .get("/payments/payment-concepts/getDataEnable")
                .then((response) => {
                    payment_concepts.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getPaymentEntities = () => {
            axios
                .get("/payments/payment-entities/get-accounts-actived")
                .then((response) => {
                    payment_entities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getAccounts = () => {
            let entities = payment_entities.value;
            let entity_id = deposit.value.payment_entity_id;
            accounts.value = null;
            deposit.value.account_id = null;
            for (let i = 0; i < entities.length; i++) {
                if(entities[i].id == entity_id){
                    accounts.value = entities[i].accounts;
                    break;
                }
            }
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/payments/deposits/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    deposits.value = response.data.data;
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

        const addCollectionDetail = (data) => {
            let reference = data.references;
            let document_number_collection = reference.substring(3, 11);

            deposit.value.document_number = document_number_collection;
            deposit.value.payment_date = data.payment_date;
            deposit.value.movement_number = data.movement_number;
            deposit.value.amount_deposited = data.amount_deposited;
            deposit.value.payment_entity_id = data.account.payment_entity_id;
            deposit.value.payment_entity_name = data.account.payment_entity.name;
            getAccounts();
            deposit.value.account_id = data.account_id;
            deposit.value.account_value = data.account.value;
            deposit.value.collection_detail_id = data.id;
            thisModal.hide();
            notyf.success({
                message: "Se agregó con éxito!",
                position: {
                    x: "right",
                    y: "top",
                },
                duration: 1500,
                backgroundColor: "#2f64b1"
            });
        }

        const storeDeposit = async () => {

            let data = {
                document_type_id: deposit.value.document_type_id,
                document_number: deposit.value.document_number,
                payment_concept_id: deposit.value.payment_concept_id,
                payment_entity_id: deposit.value.payment_entity_id,
                account_id: deposit.value.account_id,
                movement_number: deposit.value.movement_number,
                payment_date: deposit.value.payment_date,
                amount_deposited: deposit.value.amount_deposited,
                observation: deposit.value.observation,
                both_inscription: deposit.value.both_inscription,
                collection_detail_id: deposit.value.collection_detail_id,
                state: 1
            };

            const loader = loading(false, formContainer.value);

            axios.post("/payments/deposits", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clearDeposit();
                    conditionDeposit(2);
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });

        };

        const updateDeposit = () => {
            let data = {
                id: deposit.value.id,
                document_type_id: deposit.value.document_type_id,
                document_number: deposit.value.document_number,
                payment_concept_id: deposit.value.payment_concept_id,
                payment_entity_id: deposit.value.payment_entity_id,
                account_id: deposit.value.account_id,
                movement_number: deposit.value.movement_number,
                payment_date: deposit.value.payment_date,
                amount_deposited: deposit.value.amount_deposited,
                observation: deposit.value.observation,
                both_inscription: deposit.value.both_inscription,
                state: deposit.value.state,
                collection_detail_id: deposit.value.collection_detail_id,
            };

            const loader = loading(null, formContainer.value);
            axios
                .put("/payments/deposits/" + data.id, data)
                .then((response) => {
                    getData();
                    clearDeposit();
                    notyfSuccess(response.data.message);
                    conditionDeposit(2);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const searchDeposit = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/payments/deposits/search", deposit.value)
                .then((response) => {
                    deposits.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const deleteDeposit = (id) => {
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
                        .delete("/payments/deposits/" + id)
                        .then((response) => {
                            clearDeposit();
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
            deposits,
            deposit,
            document_types,
            payment_concepts,
            payment_entities,
            accounts,
            collection_details,
            pagination,
            query,
            data_search,
            errors,
            collectionDetailModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            tableDetailContainer,
            boolQuery,
            verifyPersonBool,
            indexDeposit,
            boolDepositDetails,
            showDepositDetails,
            getDataPerson,
            clearPerson,
            notyfError,
            conditionDeposit,
            clearDeposit,
            getData,
            showModal,
            dateFormat,
            getDocumentTypes,
            getPaymentConcepts,
            getPaymentEntities,
            getAccounts,
            getCollectionDetails,
            addCollectionDetail,
            storeDeposit,
            updateDeposit,
            searchDeposit,
            deleteDeposit,
        };
    },
};
</script>

<style scoped>
    .bg-state-success{
        background-color: #45B39D;
        color: #fff;
        font-size: 12px;
        font-weight: bold;
        padding: 5px 7px;
        border-radius: 5px;
    }

    .bg-state-danger{
        background-color: #EC7063;
        color: #fff;
        font-size: 12px;
        font-weight: bold;
        padding: 5px 7px;
        border-radius: 5px;
    }
    .add-collection{
        background: #fff;
        cursor: pointer;
    }

    .add-collection:hover{
        color: rgba(0,0,0,0.7)
    }

    .collection-details{
        cursor: pointer;
    }

    .collection-details:hover{
        background: #D1F2EB;
    }

    .block-details{
        cursor: not-allowed;
    }

    .check-validation{
        color: green;
        font-size: 14px;
    }

    .bg-validation-table{
        background-color: #E8F6F3;
        border: 1px solid #D0ECE7;
    }

    .bg-validation:hover{
        background-color: #D6EAF8 !important;
        border: 1px solid #AED6F1 !important;
    }

    .bg-not-validation:hover{
        background-color: #D6EAF8 !important;
        border: 1px solid #AED6F1 !important;
    }

    .color-validated{
        background: #fff;
    }

    .table-green{
        background-color: #A2D9CE !important;
        border: 1px solid #45B39D !important;
        color: #000;
    }

    .table-blue{
        background-color: #AED6F1 !important;
        border: 1px solid #5DADE2 !important;
    }

    /* .table-blue-dark{
        background-color: #2E86C1 !important;
        border: 1px solid #2874A6 !important;
        color: #FFF;
    } */

    .table-blue-light{
        background-color: #EBF5FB !important;
        border: 1px solid #D6EAF8 !important;
    }

    .table-green-light{
        background-color: #D0ECE7 !important;
        border: 1px solid #A2D9CE !important;
    }
</style>
<style>
    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    .loading-container {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
    }

    .loading-spinner {
        border: 4px solid rgba(0, 0, 0, 0.3);
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 2s linear infinite;
    }
</style>