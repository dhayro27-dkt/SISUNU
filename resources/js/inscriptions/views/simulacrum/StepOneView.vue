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
                        <div class="mb-3 col-md-12">
                            <label for="place_id" class="form-label">Lugar de examen</label>
                            <Field as="select" class="form-select" :class="{ 'is-invalid': errors.sp_id }" name="sp_id" id="sp_id" v-model="sp_index" :disabled="btnLoading" @change="getDataSimulacrumPlace()">
                                <option v-for="(p, i) in places" :value="i" :key="i">{{ p.sp_name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.sp_id }}</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <template v-if="!btnLoading">
                            <router-link class="btn btn-secondary" :to="{name: 'home', params: {mode: $route.params.mode}}">
                                <i class="fas fa-arrow-circle-left"></i> Anterior
                            </router-link>
                        </template>
                        <div v-else></div>
                        <button class="btn btn-success" type="button" v-if="btnLoading" disabled>
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Cargando...
                        </button>
                        <button type="submit" class="btn btn-success" v-else>
                            Continuar <i class="fas fa-arrow-circle-right"></i>
                        </button>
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
        const places = computed(() => store.state.places);
        const convocatory = computed(() => store.state.convocatory);

        const dt_index = ref('');
        const sp_index = ref('');
        const data = ref({
            document_type_id: '',
            document_type_abbreviation: '',
            document_number: '',
            sp_id: '',
            sp_name: '',
            sp_simulacrum_id: '',
            sp_requirements: ''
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
            sp_id: yup.string().required('El Lugar de examen es obligatorio'),
        });

        let thisModal = null;

        onMounted(() => {
            getDocumentTypes();
            modeParam.value = route.params;
            store.dispatch("getExamPlaceSimulacrum", {convocatory_id: convocatory.value.convocatory_id, mode: modeParam.value.mode});

            thisModal = new Modal(messageModal.value);
            sessionStorage.setItem("mode", modeParam.value.mode);
            sessionStorage.setItem("type", 'simulacrum');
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

        const getDataDocumentType = () => {
            data.value.document_type_id = document_types.value[dt_index.value].id;
            data.value.document_type_abbreviation = document_types.value[dt_index.value].abbreviation;
        };

        const getDataSimulacrumPlace = () => {
            data.value.sp_id = places.value[sp_index.value].sp_id;
            data.value.sp_name = places.value[sp_index.value].sp_name;
            data.value.sp_simulacrum_id = places.value[sp_index.value].sp_simulacrum_id;
            data.value.sp_requirements = places.value[sp_index.value].requirements;
        };

        const onSubmit = () => {
            // console.log("ingreso...");
            btnLoading.value = true;
            axios.post("/api/inscriptions/verify/payment-simulacrum", data.value)
                .then((response) => {
                    if(response.data.state){
                        let stepOne = {
                            deposits: response.data.deposits,
                            person: response.data.person,
                            data: data.value,
                            simulacrum: 1
                        };
                        store.dispatch('getNextStepTwo', stepOne);
                        router.push({ name: 'simulacrum-step-two', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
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
            places,
            places,
            data,
            dt_index,
            sp_index,
            schema,
            btnLoading,
            modeParam,
            messageModal,
            message_header,
            message_body,
            getDocumentTypes,
            getDataDocumentType,
            getDataSimulacrumPlace,
            onSubmit,
        };
    }
}
</script>

<style scoped>
    .bg-blue{
        background: #2471A3;
        color: #fff;
    }

    .bg-blue:hover{
        background: #2980B9;
        color: #fff;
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
