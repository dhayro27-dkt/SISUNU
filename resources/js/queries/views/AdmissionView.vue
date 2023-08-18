<template>
  <div>
      <p><strong class="text-intense-green">ADMISIÓN / ESTADO DE INSCRIPCIÓN</strong></p>
      <div class="card">
          <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
              <div class="card-body">
                  <div class="row">
                      <div class="col-md-12">
                        <p>
                          Estimado postulante <strong>Jose Luis Polo Quispe</strong>,<br/>

                          Le informamos que su inscripción ha sido exitosa para la carrera profesional de <strong>Ingeniería de Sistemas</strong> en la <strong>Sede Central</strong>. 
                          Esta inscripción corresponde a la modalidad de <strong>Examen Ordinario</strong>. El lugar designado para su examen es <strong>Pucallpa</strong>.
                        
                        </p>
                        <p>
                          Agradecemos su interés en nuestra institución y le deseamos mucho éxito en su proceso de admisión.
                        </p>
                      </div>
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
          cmp_id: yup.string().required('El Lugar de examen es obligatorio'),
      });

      let thisModal = null;

      onMounted(() => {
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

      const getPaymentTypePlaces = async (modality_id = null) => {

          if(!modality_id) modality_id = data.value.modality_id;

          await store.dispatch("getPaymentTypesPlaces", modality_id);
      };

      const getDataDocumentType = () => {
          data.value.document_type_id = document_types.value[dt_index.value].id;
          data.value.document_type_abbreviation = document_types.value[dt_index.value].abbreviation;
      };

      const onSubmit = () => {
          btnLoading.value = true;
          axios.post("/api/inscriptions/verify/payments", data.value)
              .then((response) => {
                  if(response.data.state){
                      let stepOne = {
                          deposits: response.data.deposits,
                          person: response.data.person,
                          data: data.value,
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
