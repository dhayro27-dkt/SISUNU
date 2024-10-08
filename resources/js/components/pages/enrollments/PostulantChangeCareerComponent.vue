<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="tableContainer">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Carrera Profesional</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="mt-3 col-md-6">
                                <label class="form-label" for="headquarter_id">Sede o Filial</label>
                                <select class="form-select" v-model="data.headquarter_id" :class="{ 'is-invalid': errors.headquarter_id }" @change="getCareers(1)">
                                    <option v-for="(h, i) in headquarters" :key="i" :value="h.id">{{ h.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.headquarter_id">
                                    {{ errors.headquarter_id[0] }}
                                </div>
                            </div>
                            <div class="mt-3 col-md-6">
                                <label class="form-label" for="document_type_id">Carrera profesional</label>
                                <select class="form-select" v-model="data.convocatory_modality_vacancy_id" :class="{ 'is-invalid': errors.convocatory_modality_vacancy_id }">
                                    <option v-for="(c, i) in careers" :key="i" :value="c.id">{{ c.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.convocatory_modality_vacancy_id">
                                    {{ errors.convocatory_modality_vacancy_id[0] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" @click="showModalDeposit(2)">Modificar</button>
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
                    <form @submit.prevent="updateCareer()">
                        <div class="modal-body">
                            <div class="row">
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

export default {
    name: "PostulantChangeCareerComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number,
        convocatory_modality_id: Number,
    },
    setup(props) {

        const payment_entities = ref([]);
        const accounts = ref([]);
        const headquarters = ref([]);
        const careers = ref([]);

        const deposit = ref({
            payment_entity_id: null,
            account_id: null,
            payment_date: null,
            movement_number: null
        });

        const typeAddDeposit = ref(0);

        const data = ref({
            id: null,
            headquarter_id: null,
            convocatory_modality_vacancy_id: null
        });

        const tableContainer = ref(null);
        const depositModal = ref(null);

        const $loading = useLoading();
        const errors = ref({});
        
        let modalDeposit = null;

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            await getPaymentEntities();
            await getHeadquarters();
            await getData();
            loader.hide();
            modalDeposit = new Modal(depositModal.value);
        });

        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "bars",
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

        const getPaymentEntities = async () => {
            await axios.get("/payments/payment-entities/get-accounts-actived")
                .then((response) => {
                    payment_entities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getHeadquarters = async () => {
            await axios.get("/api/modality/vacancies/" + props.convocatory_modality_id + "/getalldata")
                .then((response) => {
                    headquarters.value = Object.values(response.data);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getCareers = async (bool = 0) => {
            if(bool) data.value.convocatory_modality_vacancy_id = null;
            let h_id = data.value.headquarter_id;
            let headquarter = headquarters.value.find(h => h.id == h_id);
            careers.value = headquarter.careers;
        }

        const getAccounts = () => {
            let id = deposit.value.payment_entity_id;
            let payment_entity = payment_entities.value.find(pe => pe.id == id);
            accounts.value = payment_entity.accounts;
        }

        const showModalDeposit = (type) => {

            if(!data.value.convocatory_modality_vacancy_id){
                errors.value['convocatory_modality_vacancy_id'] = ['La carrera profesional es obligatoria.'];
                return;
            }

            typeAddDeposit.value = type;
            deposit.value.payment_entity_id = null;
            deposit.value.account_id = null;
            deposit.value.payment_date = null;
            deposit.value.movement_number = null;
            modalDeposit.show();
        }

        const updateCareer = () => {
            let career = {
                account_id: deposit.value.account_id,
                payment_date: deposit.value.payment_date,
                movement_number: deposit.value.movement_number,
                enrollment_id: data.value.id,
                convocatory_modality_vacancy_id: data.value.convocatory_modality_vacancy_id
            };

            const loader = loading(false, tableContainer.value);
            axios.post("/enrollments/postulants/update-career", career)
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    modalDeposit.hide();
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else if(error.response.status === 500) notyfError(error.response.data.message);
                    else notyfError();
                    loader.hide();
                });
        }

        const getData = async () => {
            let bool = 0;
            await axios
                .get(
                    "/enrollments/postulants/" + props.enrollment_id + "/show-career"
                )
                .then((response) => {
                    data.value = response.data;
                    bool = 1;
                }).catch((error) => {
                    notyfError();
                });

            if(bool){
                await getCareers();
            }
        };

        return {
            data,
            payment_entities,
            accounts,
            headquarters,
            careers,
            deposit,
            typeAddDeposit,
            errors,
            tableContainer,
            depositModal,
            showModalDeposit,
            getAccounts,
            getCareers,
            updateCareer,
        };
    },
};
</script>
