<template>
  <div class="row p-5">
      <div class="col-md-6 col-lg-4 col-xl-3 mb-3 text-intense-green">
          <p style="color: #044839"><strong>PERFIL DEL POSTULANTE</strong></p>
          <div class="card">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <div class="text-center">
                      <img data-v-e0a07c16="" class="img-fluid rounded-circle mb-2" width="128" height="128" src="/opening/photos/14960/show" alt="DNI">
                    </div>
                    <div class="text-center" style="font-size: 14px;">
                      <strong style="color: #044839">ESTRADA LOPEZ, VICTOR DANIEL</strong><br />
                      <strong style="color: #044839">DNI N° 60854691</strong>
                    </div>
                    <hr />
                  </div>
                  <div class="col-md-12 d-block d-md-none">
                    <div class="row">
                        <div class="col text-center">
                          <div class="progress-enrollments enrollments-active">
                            Admisión
                          </div>
                        </div>
                        <div class="col text-center d-none">
                          <div class="progress-enrollments">
                            Cepreunu
                          </div>
                        </div>
                        <div class="col text-center d-none">
                          <div class="progress-enrollments">
                            Simulacro
                          </div>
                        </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="d-none d-md-block">
                        <div class="mb-2" style="color: #044839">
                          <!-- <strong>Proceso de Inscripción</strong> -->
                        </div>
                        
                        <div class="list-group-process-enrollments enrollments-active">
                          <div class="title-enrollments">
                            <strong>Admisión</strong>
                          </div>
                          <div class="progreso">
                            <div class="progress">
                                <div class="progress-bar barra-de-progreso" role="progressbar" :style="{ 'width': '100%', 'background': '#138D75' }" aria-valuemin="0" aria-valuemax="100">{{ '100%' }}</div>
                            </div>
                          </div>
                        </div>

                        <div class="list-group-process-enrollments d-none">
                          <div class="title-enrollments">
                            <strong>Cepreunu</strong>
                          </div>
                          <div class="progreso">
                            <div class="progress">
                                <div class="progress-bar barra-de-progreso" role="progressbar" :style="{ 'width': '75%', 'background': '#138D75' }" aria-valuemin="0" aria-valuemax="100">{{ '75%' }}</div>
                            </div>
                          </div>
                        </div>

                        <div class="list-group-process-enrollments d-none">
                          <div class="title-enrollments">
                            <strong>Simulacro</strong>
                          </div>
                          <div class="progreso">
                            <div class="progress">
                                <div class="progress-bar barra-de-progreso" role="progressbar" :style="{ 'width': '100%', 'background': '#138D75' }" aria-valuemin="0" aria-valuemax="100">{{ '100%' }}</div>
                            </div>
                          </div>
                        </div>

                        <div class="mt-3" v-if="step != 1">
                            <div class="new-query" @click="newQueryEnrollment()">
                                <span> <i class="fas fa-arrow-circle-left"></i> Nueva consulta</span>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
      </div>
      <div class="col-md-6 col-lg-8 col-xl-9">
          <router-view></router-view>
      </div>
    </div>
</template>

<script>

import { ref, onMounted, computed } from "vue";
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";

export default {
  name: 'AdmissionView',
  setup(){
      const store = useStore();
      const route = useRoute();
      const router = useRouter();

      const modeParam = ref({
          mode: route.params.mode,
          type: route.params.type
      });

      const step = computed(() => store.state.step);
      const percentage = computed(() => store.state.percentage);
      const step_now = computed(() => store.state.step_now);

      const data = ref([
          {
              step: 1,
              description: 'Admisión',
              route_name:''
          },
          {
              step: 2,
              description: 'Cepreunu',
              route_name:'admission-step-two'
          },
          {
              step: 3,
              description: 'Simulacro',
              route_name:'admission-step-three'
          }
      ]);

      const nextStep = (d) => {
          if(d.step <= step.value){
              router.push({ name: d.route_name, params: { mode: modeParam.value.mode, type: modeParam.value.type } });
          }
      }

      onMounted(() => {

      });

      const newQueryEnrollment = () => {
        store.dispatch("resetState");
                        router.push({ name: 'home' });
      };

      return {
          step,
          step_now,
          percentage,
          data,
          nextStep,
          newQueryEnrollment,
      };
}
}
</script>

<style scoped>
  .progress-enrollments{
    padding: 4px;
    border: 1px solid #E8F6F3;
    margin-bottom: 3px;
    border-radius: 3px;
    cursor: pointer;
  }

  .progress-enrollments:hover{
    opacity: .8;
    cursor: pointer;
  }
  .list-group-process-enrollments{
    padding: 10px;
    border: 1px solid #A2D9CE;
    border-radius: 2px;
    margin-bottom: 15px;
  }

  .enrollments-active{
    background-color: #E8F6F3;
  }

  .list-group-process-enrollments:hover{
    cursor: pointer;
    opacity: .8;
  }

  .title-enrollments{
    color: #0E6655;
    margin-bottom: 5px;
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

  .progreso .progress{
      background: #A3E4D7;
      border-radius: 3px;
      height: 20px;
  }

  .progreso .progress .barra-de-progreso-green{
      background: #0B5345;
      line-height: 25px;
  }

  .cursor-next-step{
      cursor: pointer;
  }

  .bg-next-step:hover{
      background: #d1e7dd;
  }

  .new-query{
      border: 1px solid #EB984E;
      padding: 8px;
      color: #fff;
      background: #EB984E;
      opacity: .9;
      text-align: center;
      cursor: pointer;
      border-radius: 1px;
  }

  .new-query:hover{
      opacity: 1;
      background: #EB984E;
  }
</style>
