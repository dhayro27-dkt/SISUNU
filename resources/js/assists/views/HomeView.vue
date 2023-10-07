<template>
    <div class="row p-4">
      <div class="row">
        <div class="col-md-12">
          <div class="text-center mb-4">
            <strong style="font-size: 20px; color: #0B5345;">CONTROL DE ASISTENCIA DEL POSTULANTE</strong>
          </div>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="mb-3 col-md-9">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="row">
                    <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                        <label for="document_number" class="form-label">Código de examen</label>
                        <div class="input-group">
                          <Field type="text" class="form-control" placeholder="Ingresa el código del examen del postulante" name="document_number" id="document_number" v-model="query.document_number" />
                          <button class="btn btn-secondary" type="button">Registrar</button>
                        </div>
                      </Form>
                    </div>
                  </div>
              </div>
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="text-center">
                        <img src="/74500487.JPG" class="img-thumbnail" style="width: 100%;"/>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="mb-4 titleDataPostulant text-center" style="font-size: 18px; border: 0; background-color: #fff;">
                            <strong>DATOS DEL POSTULANTE</strong>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="dataFramePostulant">
                            <div class="titleDataPostulant">APELLIDOS Y NOMBRES </div>
                            <div class="dataPostulant p-2"> POLO QUISPE, JOSE LUIS </div>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="dataFramePostulant">
                            <div class="titleDataPostulant">CARRERA PROFESIONAL </div>
                            <div class="dataPostulant p-2"> SEDE CORONEL PORTILLO - CALLERIA - EDUC. SEC: MATEMÁTICA, FÍSICA E INFORMÁTICA </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">PABELLÓN </div>
                            <div class="dataPostulant dataAssistant"> I </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">PISO </div>
                            <div class="dataPostulant dataAssistant"> 1 </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">AULA </div>
                            <div class="dataPostulant dataAssistant"> 56 </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">CARPETA </div>
                            <div class="dataPostulant dataAssistant"> 30 </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="mb-3 col-md-3">
              <div class="row">
                <div class="col-md-12 mb-3">
                    <div class="card">
                      <div class="card-body">
                        <div class="row text-center">
                          <label for="" class="col-md-12">
                            <strong>HORA: 08:25:00</strong>
                          </label>
                        </div>
                        <div class="text-center">
                          <img src="/74500487.JPG" class="img-thumbnail" style="width: 170px;"/>
                        </div>
                        <div class="row text-center">
                          <label for="" class="col-md-12">
                            <strong>JOSE LUIS POLO QUISPE</strong>
                          </label>
                          <label for="" style="font-size: 14px;" class="col-md-12">
                            <strong>DNI N° 74500488</strong>
                          </label>
                        </div>
                      </div>
                    </div>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="card">
                      <div class="card-body">
                        <div class="row text-center">
                          <label for="" class="col-md-12">
                            <strong>HORA: 08:25:00</strong>
                          </label>
                        </div>
                        <div class="text-center">
                          <img src="/74500487.JPG" class="img-thumbnail" style="width: 200px;"/>
                        </div>
                        <div class="row text-center">
                          <label for="" class="col-md-12">
                            <strong>JOSE LUIS POLO QUISPE</strong>
                          </label>
                          <label for="" style="font-size: 14px;" class="col-md-12">
                            <strong>DNI N° 74500488</strong>
                          </label>
                        </div>
                      </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="text-center" style="margin-top: 50px; color: #0E6655;">
            <p class="copyright">&copy; 2023 Universidad Nacional de Ucayali. Todos los derechos reservados.</p>
          </div>
        </div>
      </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { Form, Field } from 'vee-validate';
import * as yup from 'yup';

export default {
    name: 'HomeView',
    components: {
        Form,
        Field
    },
    setup(){
      const router = useRouter();

      const document_types = ref([]);
      const query = ref({
        document_type_id: '',
        document_number: ''
      });

      const btnLoading = ref(false);

      onMounted(() => {
        getDocumentTypes();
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

      const schema = yup.object({
        document_type_id: yup.string().required('El tipo de documento es obligatorio'),
        document_number: yup.string().required('El número de documento es obligatorio'),
      });

      const getDocumentTypes = () => {
        axios.get("/api/document-types/getDataEnable")
        .then((response) => {
          document_types.value = response.data;
        }).catch((error) => {
          console.log(error);
        });
      };

      const onSubmit = () => {
        btnLoading.value = true;
        axios.post("/api/consulta/verify/enrollments", query.value)
          .then((response) => {
            if(response.data.state){
              btnLoading.value = false;
              router.push({ name: 'admission'});
            }else{
              btnLoading.value = false;
              Swal.fire({
                icon: 'error',
                title: 'Postulante no registrado!',
                text: 'Usted no se encuentra registrado en esta convocatoria',
                confirmButtonColor: '#138D75',
                confirmButtonText: 'Cerrar'
              })
            }
          })
          .catch((error) => {
            notyfError();
            btnLoading.value = false;
          });
      }

      return {
        document_types,
        query,
        schema,
        btnLoading,
        onSubmit
      }
    }
}
</script>

<style>
  .text-intense-green{
    color: #044839;
  }
</style>

<style scoped>
  .dataFramePostulant{
    margin-bottom: 25px;
    border: 2px solid #A2D9CE;
  }
  .titleDataPostulant{
    font-weight: bold;
    font-size: 18px;
    background-color: #D0ECE7;
    color: #0B5345;
    padding-left: 5px;
    border-bottom: 2px solid #A2D9CE;
  }

  .dataPostulant{
    font-size: 17px;
    padding-left: 5px;
    color: #0B5345;
  }

  .dataAssistant{
    padding: 10px 0px;
    font-size: 20px;
    font-weight: bold;
  }

  label{
    color: #044839;
  }
  .card{
    border: 1px solid #73C6B6;
    border-radius: 4px;
    box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
      background: #73C6B6;
    }
</style>
