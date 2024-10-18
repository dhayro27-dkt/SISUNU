<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="card-actions float-end" @click="showModalDeposit(1)" style="cursor: pointer;" v-if="userPermissions.includes('add_deposits_postulants')">
                            <div class="d-flex align-items-center">
                                <vue-feather type="plus-circle"></vue-feather> <div class="ms-2">Agregar</div>
                            </div>
                        </div>
                        <h5 class="card-title mb-0">Pagos del postulante</h5>
                    </div>
                    <div class="card-body" ref="tableContainer">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Concepto</th>
                                        <th>Cuenta</th>
                                        <th>Fecha</th>
                                        <th class="text-end">Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(d, i) in deposit_enrollment" :key="i">
                                        <td class="table-action" @click="deleteDeposit(d.id)" style="cursor: pointer;" v-if="userPermissions.includes('delete_deposits_postulants')">
                                            <vue-feather
                                                type="trash"
                                            ></vue-feather> 
                                        </td>
                                        <td v-else></td>
                                        <td>{{ d.payment_concept.description }}</td>
                                        <td>{{ d.account.payment_entity.name + " - " + d.account.value }}</td>
                                        <td>{{ d.payment_date }}</td>
                                        <td class="text-end">S/ {{ d.amount_deposited_format }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-end">Total </th>
                                        <th class="text-end">S/ {{ totalAmount }}</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="depositIdModal" tabindex="-1" aria-labelledby="depositModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="depositModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-white">
                        <h6 class="modal-title" id="depositModalLabel">Agregar deposito</h6>
                    </div>
                    <form @submit.prevent="typeAddDeposit == 1 ? storeDeposit() : updateCareer()">
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="payment_concept_id" class="form-label">Concepto de pago</label>
                                    <select class="form-select" id="payment_concept_id" name="payment_concept_id"  v-model="deposit.payment_concept_id">
                                        <option v-for="(pc, i) in payment_concepts" :value="pc.id" :key="i">{{ pc.description }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="payment_entity_id" class="form-label">Entidad de pago</label>
                                    <select class="form-select" id="payment_entity_id" name="payment_entity_id"  v-model="deposit.payment_entity_id" @change="getAccounts()">
                                        <option v-for="(pe, i) in payment_entities" :value="pe.id" :key="i">{{ pe.name }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="account_id" class="form-label">Cuenta de pago</label>
                                    <select class="form-select" id="account_id" name="account_id"  v-model="deposit.account_id">
                                        <option v-for="(a, i) in accounts" :value="a.id" :key="i">{{ a.value }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="payment_date" class="form-label">Fecha de pago</label>
                                    <input type="date" class="form-control" :class="{'is-invalid': errors.payment_date}" id="payment_date" name="payment_date" v-model="deposit.payment_date"/>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="movement_number" class="form-label">Número de movimiento</label>
                                    <input type="text" class="form-control" :class="{'is-invalid': errors.movement_number}" id="movement_number" name="movement_number" v-model="deposit.movement_number"/>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary bg-green">{{ typeAddDeposit == 1 ? "Agregar" : "Modificar"}}</button>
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
import Decimal from 'decimal.js';
import { usePermissions } from '../../modules/permissions';

export default {
    name: "PostulantDepositsComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const payment_concepts = ref([]);
        const deposit_enrollment = ref([]);
        const payment_entities = ref([]);
        const accounts = ref([]);

        const totalAmount = computed(() => {
            let deposits = deposit_enrollment.value;
            let total = deposits.reduce((total, d) => {
                return new Decimal(total).plus(d.amount_deposited);
            }, 0);
            return new Decimal(total).toFixed(2);
        });

        const deposit = ref({
            payment_concept_id: null,
            payment_entity_id: null,
            account_id: null,
            payment_date: null,
            movement_number: null,
            change_career: false,
        });

        const typeAddDeposit = ref(0);

        const tableContainer = ref(null);
        const depositModal = ref(null);

        const $loading = useLoading();
        const errors = ref({});
        
        let modalDeposit = null;

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getPaymentConcepts();
            getPaymentEntities();
            getData();
            modalDeposit = new Modal(depositModal.value);
        });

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

        const notyfError = (message = "Sucedió un error...") => {
            notyf.error({
                message: message,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getPaymentConcepts = () => {
            axios.get("/payments/payment-concepts/getDataEnable")
                .then((response) => {
                    payment_concepts.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getPaymentEntities = () => {
            axios.get("/payments/payment-entities/get-accounts-actived")
                .then((response) => {
                    payment_entities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getAccounts = () => {
            let id = deposit.value.payment_entity_id;
            let payment_entity = payment_entities.value.find(pe => pe.id == id);
            accounts.value = payment_entity.accounts;
        }

        const showModalDeposit = (type) => {
            typeAddDeposit.value = type;
            deposit.value.payment_concept_id = null;
            deposit.value.payment_entity_id = null;
            deposit.value.account_id = null;
            deposit.value.payment_date = null;
            deposit.value.movement_number = null;
            modalDeposit.show();
        }
        
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/enrollments/postulants/" + props.enrollment_id + "/get-deposits"
                )
                .then((response) => {
                    deposit_enrollment.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const storeDeposit = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/enrollments/postulants/" + props.enrollment_id + "/store-deposits", deposit.value)
                .then((response) => {
                    if(response.data.ok){
                        getData();
                        notyfSuccess(response.data.message);
                        modalDeposit.hide();
                    }else{
                        console.log(response);
                        notyfError(response.data.message);
                    }
                    
                    loader.hide();
                })
                .catch((error) => {
                    notyfError();
                    loader.hide();
                });
        }

        const deleteDeposit = (deposit_id) => {
            Swal.fire({
                icon: "warning",
                title: "Seguro que desea eliminar?",
                text: "Ingresa el motivo de la eliminación",
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                showLoaderOnConfirm: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Confirmar",
                reverseButtons: true,
                preConfirm: (reason) => {
                    
                    let data = {
                        reason: reason,
                        enrollment_id: props.enrollment_id,
                        deposit_id: deposit_id
                    }

                    return axios.post(`/enrollments/postulants/deposit/delete`, data)
                    .then(response => {
                        if (!response.data.ok) {
                            throw new Error(response.statusText)
                        }
                        return response.data;
                    })
                    .catch(error => {
                        if(error.response.status == 400){
                            Swal.showValidationMessage(
                            `Ingresa un motivo para continuar`);
                        }else{
                            Swal.showValidationMessage(
                            `Sucedió un error`);
                        }
                    })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                console.log("result: " + result);
                if (result.isConfirmed) {
                    getData();
                    Swal.fire({
                        // position: 'top-end',
                        icon: 'success',
                        title: 'Se eliminó correctamente.',
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            })
        }

        return {
            payment_concepts,
            userPermissions,
            deposit_enrollment,
            payment_entities,
            accounts,
            deposit,
            typeAddDeposit,
            totalAmount,
            errors,
            tableContainer,
            depositModal,
            showModalDeposit,
            deleteDeposit,
            getAccounts,
            storeDeposit,
        };
    },
};
</script>
