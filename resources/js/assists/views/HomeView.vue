<template>
    <div class="row pt-4">

      <div v-if="btnDateMissing">
        <div class="mt-5 text-center" style="color: #044839">
          <h4>Control de Asistencia No Disponible!</h4>
          <p class="mt-4">La asistencia aún no está disponible.</p>
        </div>
      </div>

      <div class="row" v-else>
        <div class="col-md-12">
          <div class="text-center mb-4">
            <strong style="font-size: 20px; color: #0B5345;">CONTROL DE ASISTENCIA DEL POSTULANTE</strong>
          </div>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="mb-3 col-md-12 col-lg-9">
              <div class="card mb-3">
                <div class="card-body">
                  <div class="row">
                    <form @submit.prevent="onSubmit">
                      <label for="code" class="form-label">Código de examen</label>
                      <div class="input-group">
                        <input type="text" class="form-control" placeholder="Ingresa el código del examen del postulante" name="code" id="code" v-model="code"/>
                        <button class="btn btn-secondary" type="submit">Registrar</button>
                      </div>
                    </form>
                    </div>
                  </div>
              </div>

              <div class="card" v-if="enrollment.id">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="text-center">
                        <img class="img-thumbnail" style="width: 100%;" :src="enrollment.photo_src" alt="Foto del postulante">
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
                            <div class="titleDataPostulant">APELLIDOS Y NOMBRES</div>
                            <div class="dataPostulant p-2"> {{ enrollment.fullname }} </div>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="dataFramePostulant">
                            <div class="titleDataPostulant">CARRERA PROFESIONAL </div>
                            <div class="dataPostulant p-2"> {{ enrollment.career }} </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">PABELLÓN </div>
                            <div class="dataPostulant dataAssistant"> {{ enrollment.pavilion }} </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">PISO </div>
                            <div class="dataPostulant dataAssistant"> {{ enrollment.floor }} </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">AULA </div>
                            <div class="dataPostulant dataAssistant"> {{ enrollment.classroom }} </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="dataFramePostulant text-center">
                            <div class="titleDataPostulant">CARPETA </div>
                            <div class="dataPostulant dataAssistant"> {{ enrollment.desk }} </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card" v-else-if="btnLoading">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12 text-center">
                      <div class="spinner-border text-success me-2" role="status">
                        <span class="visually-hidden">Cargando...</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            
            <AttendanceComponent :attendances="attendances" v-if="!btnLoadingAttendance"></AttendanceComponent>
          </div>
        </div>
        <div class="col-md-12">
          <div class="text-center" style="margin-top: 20px; color: #0E6655;">
            <p class="copyright">&copy; 2023 Universidad Nacional de Ucayali. Todos los derechos reservados.</p>
          </div>
        </div>
      </div>
    </div>
</template>

<script>
  import { ref, onMounted } from "vue";
  import { useRoute, useRouter } from "vue-router";
  import AttendanceComponent from '../components/AttendanceComponent.vue';

  export default {
    components: { AttendanceComponent },
    name: 'HomeView',
    setup(){
      const route = useRoute();
      const router = useRouter();

      const attendances = ref([]);

      const enrollment = ref({
        id: null,
        exam_code: null,
        fullname: null,
        photo_src: null,
        modality: null,
        career: null,
        pavilion: null,
        floor: null,
        classroom: null,
        desk: null
      });
      const code = ref(null);

      const btnLoading = ref(false);
      const btnDateMissing = ref(true);
      const btnLoadingAttendance = ref(true);

      onMounted(() => {
        getAssistants();
      });

      const assignFocus = () => {
        const codefocus = document.getElementById('code');
        codefocus.focus();
      }

      const swalSuccess = (text) => {
        const Toast = Swal.mixin({
          toast: true,
          position: 'top-end',
          showConfirmButton: false,
          timer: 1500,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        })

        Toast.fire({
          icon: 'success',
          title: text
        })
      }

      const notyfError = (text = "Sucedió un error...") => {
        notyf.error({
            message: text,
            position: {
                x: "right",
                y: "top",
            },
        });
      };

      const clear = () => {
        enrollment.value.id = null;
        enrollment.value.exam_code = null;
        enrollment.value.fullname = null;
        enrollment.value.photo_src = null;
        enrollment.value.modality = null;
        enrollment.value.career = null;
        enrollment.value.pavilion = null;
        enrollment.value.floor = null;
        enrollment.value.classroom = null;
        enrollment.value.desk = null;
      }

      const getAssistants = () => {
        btnLoadingAttendance.value = true;
        axios.post("/api/assists/getData", {codeExam: route.params.code})
        .then((response) => {
          attendances.value = response.data;
          btnLoadingAttendance.value = false;
          btnDateMissing.value = false;
          assignFocus();
        }).catch((error) => {
          if (error.response.status === 422){
            if(error.response.data.state)
            {
              btnDateMissing.value = true;
            }
            else{
              router.push({ name: 'NotFoundIndex' });
            }
          }
          else notyfError();
          btnLoadingAttendance.value = false;
        });
      };

      const onSubmit = () => {
        clear();
        getAssistants();
        btnLoading.value = true;
        axios.post("/api/assists/store", {code: code.value, codeExam: route.params.code})
          .then((response) => {
            if(response.data.exist){
              if(response.data.assist){
                Swal.fire({
                  icon: 'warning',
                  title: response.data.message,
                  showConfirmButton: false,
                  timer: 1500,
                });
              }else{
                enrollment.value = response.data.data;
                swalSuccess(response.data.message);
              }
            }else{
              Swal.fire({
                icon: 'error',
                title: response.data.message,
                showConfirmButton: false,
                timer: 1500,
              });
            }

            btnLoading.value = false;
            assignFocus();
          })
          .catch((error) => {
            notyfError();
            btnLoading.value = false;
          });
        code.value = null;
      }

      return {
        enrollment,
        code,
        btnLoading,
        attendances,
        btnDateMissing,
        btnLoadingAttendance,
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

<style>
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
