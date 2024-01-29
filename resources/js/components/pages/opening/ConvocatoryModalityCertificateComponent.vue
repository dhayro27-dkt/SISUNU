<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="tableContainer">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Constancias</h5>
                    </div>
                    <div class="card-body">
                        <form @submit.prevent="storeMessage()">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="constancy.is_reserve">
                                    <label for="date_expiry" class="form-label">Fecha de caducidad de la constancia de reserva de vacante</label>
                                    <input type="date" v-model="constancy.date_expiry" class="form-control" id="date_expiry" :class="{ 'is-invalid': errors.date_expiry }" :max="constancy.date_expiry" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.date_expiry">
                                        {{ errors.date_expiry[0] }}
                                    </div>
                                </div>

                                <div class="mb-3 col-md-6" v-if="constancy.is_reserve">
                                    <label for="reservation_certificate_id" class="form-label">Modelo de constancia de reserva de vacante</label>
                                    <select class="form-select" v-model="constancy.reservation_certificate_id"  :class="{ 'is-invalid': errors.reservation_certificate_id }">
                                        <option v-for="(ec, i) in constancies" :value="ec.id" :key="i">{{ ec.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.reservation_certificate_id">
                                        {{ errors.reservation_certificate_id[0] }}
                                    </div>
                                </div>

                                <div class="mb-3" :class="{'col-md-12': !constancy.is_reserve, 'col-md-6': constancy.is_reserve}">
                                    <label for="entrance_certificate_id" class="form-label">Modelo de constancia de ingreso</label>
                                    <select class="form-select" v-model="constancy.entrance_certificate_id"  :class="{ 'is-invalid': errors.entrance_certificate_id }">
                                        <option v-for="(ec, i) in constancies" :value="ec.id" :key="i">{{ ec.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.entrance_certificate_id">
                                        {{ errors.entrance_certificate_id[0] }}
                                    </div>
                                </div>

                                <div class="mb-3 col-md-12 text-end">
                                    <button class="btn btn-primary">Generar constancias</button>
                                </div>
                            </div>
                        </form>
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
import { usePermissions } from '../../modules/permissions';


export default {
    name: "CertificateModalityCertificateComponent",
    props: {
        modality: Object,
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const constancies = ref([]);

        const constancy = ref({
            id: props.modality.cm_id,
            entrance_certificate_id: null,
            reservation_certificate_id: null,
            date_expiry: null,
            is_reserve: props.modality.is_reserve,
        });

        const tableContainer = ref(null);
        const $loading = useLoading();

        const errors = ref([]);

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getEntranceCertificates();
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

        const formatData = (edit, data) => {
            if(edit){
                constancy.value.id = data.id;
                constancy.value.presentation = data.presentation;
                constancy.value.closing = data.closing;
                constancy.value.enrollment_form = data.enrollment_form ? true : false;
                constancy.value.prospect = data.prospect ? true : false;
                constancy.value.sketch = data.sketch ? true : false;
            }else{
                constancy.value.id = null;
                constancy.value.presentation = '';
                constancy.value.closing = '';
                constancy.value.enrollment_form = false;
                constancy.value.prospect = false;
                constancy.value.sketch = false;
            }
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/opening/message/" + props.modality_id + "/modalities/" + props.type)
                .then((response) => {
                    formatData(response.data.edit, response.data.constancy);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getEntranceCertificates = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/entrance-certificates/getDataEnable")
                .then((response) => {
                    constancies.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const storeMessage = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .post("/opening/message/modalities/enrollments", constancy.value)
                .then((response) => {
                    formatData(true, response.data.constancy);
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        }

        return {
            constancies,
            constancy,
            userPermissions,
            tableContainer,
            errors,
            storeMessage
        };
    },
};
</script>
