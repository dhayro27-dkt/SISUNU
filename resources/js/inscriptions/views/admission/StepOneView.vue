<template>
    <div>
        <p><strong class="text-intense-green">VERIFICACIÓN DE PAGO</strong></p>
        <div class="card">
            <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="document_type_id" class="form-label">Tipo de documento</label>
                            <Field as="select" class="form-select" :class="{ 'is-invalid': errors.document_type_id }" id="document_type_id" name="document_type_id" v-model="dt_index" :disabled="btnLoading" @change="getDataDocumentType()">
                                <option v-for="(dt, i) in document_types" :key="i" :value="i">{{ dt.abbreviation }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.document_type_id }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="document_number" class="form-label">Número de documento</label>
                            <Field type="text" class="form-control" :class="{ 'is-invalid': errors.document_number }" name="document_number" id="document_number" v-model="data.document_number" :disabled="btnLoading"/>
                            <span class="invalid-feedback">{{ errors.document_number }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="modality_id" class="form-label">Modalidad de admisión</label>
                            <Field as="select" class="form-select" :class="{ 'is-invalid': errors.modality_id }" name="modality_id" id="modality_id" v-model="data.modality_id" @change="getPaymentTypePlaces()" :disabled="btnLoading">
                                <option v-for="(m, i) in modalities" :value="i" :key="i">{{ m.name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.modality_id }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="payment_type_id" class="form-label">Tipo de pago</label>
                            <Field as="select" class="form-select" :class="{ 'is-invalid': errors.payment_type_id }" name="payment_type_id" id="payment_type_id" v-model="data.payment_type_id" :disabled="btnLoading">
                                <option v-for="(pt, i) in payment_types" :value="pt.pt_id" :key="i">{{ pt.name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.payment_type_id }}</span>
                        </div>
                        <div class="mb-3 col-md-12" v-if="modeParam.type === 'admission'">
                            <label for="place_id" class="form-label">Lugar de examen</label>
                            <Field as="select" class="form-select" :class="{ 'is-invalid': errors.cmp_id }" name="cmp_id" id="cmp_id" v-model="data.cmp_id" :disabled="btnLoading" @change="getConvocatoryModalityId()">
                                <option v-for="(p, i) in places" :value="p.cmp_id" :key="i">{{ p.name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.cmp_id }}</span>
                        </div>
                    </div>
                    <div class="d-flex" :class="{'justify-content-between': modeParam.mode != 'private', 'justify-content-end': modeParam.mode == 'private'}">
                        <template v-if="!btnLoading">
                            <router-link class="btn btn-secondary" :to="{name: 'home', params: {mode: $route.params.mode}}" v-if="modeParam.mode != 'private'">
                                <i class="fas fa-arrow-circle-left"></i> Anterior
                            </router-link>
                        </template>
                        <div v-else></div>
                        <button class="btn btn-success" type="button" v-if="btnLoading" disabled>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Cargando...
                        </button>
                        <button class="btn btn-success" v-else>Continuar <i class="fas fa-arrow-circle-right"></i></button>
                    </div>
                </div>
            </Form>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="messageIdModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true" ref="messageModal">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="message_header">
                            {{ message_header }}
                        </div>
                        <div class="message_body">
                            {{ message_body }}
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { Modal } from "bootstrap";
import { Form, Field } from 'vee-validate';
import * as yup from 'yup';
import { useRoute, useRouter } from "vue-router";
import { useStore } from "vuex";

export default {
    name: 'StepOneView',
    components: {
        Form,
        Field
    },
    setup(){
        const document_types = computed(() => store.state.document_types);
        const modalities = computed(() => store.state.modalities);
        const payment_types = computed(() => store.state.payment_types);
        const places = computed(() => store.state.places);
        const dt_index = ref('');
        const data = ref({
            document_type_id: '',
            document_type_abbreviation: '',
            document_number: '',
            modality_id: '',
            is_reserve: '',
            university_origin: '',
            payment_type_id: '',
            cmp_id: '',
            cm_id: '',
        });

        const messageModal = ref(null);
        const message_header = ref(null);
        const message_body = ref(null);

        const btnLoading = ref(false);

        const modeParam = ref({
            mode: null,
            type: null
        });
        const route = useRoute();
        const router = useRouter();
        const store = useStore();

        const schema = yup.object({
            document_type_id: yup.string().required('El tipo de documento es obligatorio'),
            document_number: yup.string().required('El número de documento es obligatorio'),
            modality_id: yup.string().required('La modalidad es obligatoria'),
            payment_type_id: yup.string().required('El tipo depago es obligatorio'),
            cmp_id: modeParam.value.mode === 'admission' ? yup.string().required('El Lugar de examen es obligatorio') : yup.string(),
        });

        let thisModal = null;

        onMounted(() => {
            getDocumentTypes();
            getModalities();
            thisModal = new Modal(messageModal.value);
            modeParam.value = route.params;
            sessionStorage.setItem("mode", modeParam.value.mode);
            sessionStorage.setItem("type", modeParam.value.type);
        });

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getDocumentTypes = () => {
            store.dispatch("getDocumentTypes");
        };

        const getModalities = async () => {
            await store.dispatch("getModalities", route.params);
            store.dispatch("getPaymentTypes", {});
            store.dispatch("getPlaces", {});

            sessionStorage.removeItem("cmp");
            sessionStorage.removeItem("modality");

            if(route.params.mode == 'private'){
                const keys = Object.keys(modalities.value);
                let i = keys[0];

                getPaymentTypePlaces(i);
                data.value.cmp_id = route.params.cmp;
                data.value.cm_id = modalities.value[i].cm_id;
                data.value.modality_id = i;

                sessionStorage.setItem("cmp", route.params.cmp);
                sessionStorage.setItem("modality", route.params.modality);
            }
        };

        const getPaymentTypePlaces = async (modality_id = null) => {

            if(!modality_id) modality_id = data.value.modality_id;

            await store.dispatch("getPaymentTypesPlaces", modality_id);
        };

        const getConvocatoryModalityId = () => {
            let cmp_id = data.value.cmp_id;
            let p = places.value.find(item => item.cmp_id === cmp_id);
            data.value.cm_id = p.cm_id;
        }

        const getDataDocumentType = () => {
            data.value.document_type_id = document_types.value[dt_index.value].id;
            data.value.document_type_abbreviation = document_types.value[dt_index.value].abbreviation;
        };

        const onSubmit = () => {
            btnLoading.value = true;
            console.log(modalities.value);
            let modality = modalities.value[data.value.modality_id];
            data.value.is_reserve = modality.is_reserve;

            axios.post("/api/inscriptions/verify/payments", data.value)
                .then((response) => {
                    if(response.data.state){

                        let res = response.data;
                        
                        if(res.cepreunu){
                            data.value.cm_id = res.cepreunu.convocatory_modality_vacancy.convocatory_modality_id;
                            data.value.cmp_id = res.cepreunu.convocatory_modality_place_id;
                        }

                        let stepOne = {
                            deposits: response.data.deposits,
                            person: response.data.person,
                            cepreunu: response.data.cepreunu,
                            data: data.value,
                            type: modeParam.type,
                            simulacrum: 0
                        };
                        store.dispatch('getNextStepTwo', stepOne);
                        router.push({ name: 'admission-step-two', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
                    }else{
                        btnLoading.value = false;
                        notyfError();
                    }
                })
                .catch((error) => {
                    if(error.response.status){
                        message_header.value = error.response.data.message_header;
                        message_body.value = error.response.data.message_body;
                        thisModal.show();
                        btnLoading.value = false;
                    }else{
                        notyfError();
                        btnLoading.value = false;
                    }
                });
        };

        return {
            document_types,
            modalities,
            payment_types,
            places,
            data,
            dt_index,
            schema,
            btnLoading,
            modeParam,
            messageModal,
            message_header,
            message_body,
            getConvocatoryModalityId,
            getDocumentTypes,
            getPaymentTypePlaces,
            getDataDocumentType,
            onSubmit,
        };
    }
}
</script>

<style scoped>

    label{
        color: #044839;
    }
    .bg-blue{
        background: #2471A3;
        color: #fff;
    }

    .bg-blue:hover{
        background: #2980B9;
        color: #fff;
    }

    .card, .card-header{
        border-radius: 0;
    }

    .card{
        border: 1px solid #73C6B6;
        border-radius: 4px;
        box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
        background: #73C6B6;
    }

    .message_header{
        margin: 17px 0;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        color: red;
    }

    .message_body{
        font-size: 17px;
        text-align: justify;
        color: #0B5345;
        font-weight: bold;
    }
</style>
