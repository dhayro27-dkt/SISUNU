<template>
    <div class="row p-5">
      <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
          <div class="text-center mb-4">
            <strong style="font-size: 20px; color: #0B5345;">CONSULTA EL ESTADO DE TU INSCRIPCIÓN Y EVALUACIÓN</strong>
          </div>
          <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
            <div class="card">
              <div class="card-body">
                  <div class="row">
                    <div class="mb-3 col-md-5">
                      <label for="document_type_id" class="form-label">Tipo de documento</label>
                      <Field as="select" class="form-select" :class="{ 'is-invalid': errors.document_type_id }" id="document_type_id" name="document_type_id" v-model="query.document_type_id">
                          <option v-for="(dt, i) in document_types" :key="i" :value="dt.id">{{ dt.abbreviation }}</option>
                      </Field>
                      <span class="invalid-feedback">{{ errors.document_type_id }}</span>
                    </div>
                    <div class="mb-3 col-md-7">
                      <label for="document_number" class="form-label">Número de documento</label>
                      <Field type="text" class="form-control" :class="{ 'is-invalid': errors.document_number }" name="document_number" id="document_number" v-model="query.document_number"/>
                      <span class="invalid-feedback">{{ errors.document_number }}</span>
                    </div>
                  </div>
              </div>
              <div class="card-footer text-end">
                <button class="btn btn-secondary" type="button" v-if="btnLoading" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Cargando...
                </button>
                <button type="submit" class="btn btn-success" v-else>Continuar</button>
              </div>
            </div>
          </Form>
          <div class="text-center" style="margin-top: 50px; color: #0E6655;">
            <p class="copyright">&copy; 2023 Universidad Nacional de Ucayali. Todos los derechos reservados.</p>
          </div>
        </div>
        <div class="col-md-2"></div>
      </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { Form, Field } from 'vee-validate';
import * as yup from 'yup';
// import { useStore } from "vuex";

export default {
    name: 'HomeView',
    components: {
        Form,
        Field
    },
    setup(){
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
              Swal.fire({
                icon: 'warning',
                title: 'Postulante registrado!',
                text: 'En estos momentos nos encontramos en mantenimiento, por favor vuelva a consultar en otro momento!',
                confirmButtonColor: '#138D75',
                confirmButtonText: 'Cerrar'
              });
              btnLoading.value = false;
              // let data = {
              //     enrollments: response.data.enrollments,
              //     document_type_id: query.value.document_type_id,
              //     document_type_number: query.value.document_number,
              // };
              // store.dispatch('getNextStatusEnrollments', data);
              // router.push({ name: 'consulta-postulant'});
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

<style scoped>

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
