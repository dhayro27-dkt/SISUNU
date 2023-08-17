<template>
    <div class="row p-5">
        <!-- POSTULANTE POR ADMISION -->
        <div class="col-md-6 mb-3 p-3" v-if="mode_inscription.admission">
            <div class="card admision h-100" @click="nextInscription(1)">
                <div class="card-header">
                    <h3 class="titulo text-center">
                        Postulantes por admisión
                    </h3>
                </div>
                <div class="card-body">
                <!-- IMAGEN -->
                </div>
            </div>
        </div>

        <!-- INGRESANTE POR CEPREUNU -->
        <div class="col-md-6 mb-3 p-3" v-if="mode_inscription.cepreunu">
            <div class="card cepreunu h-100" @click="nextInscription(2)">
                <div class="card-header">
                    <h3 class="titulo text-center">
                        Ingresantes por cepreunu
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        
                    </div>
                </div>
            </div>
        </div>

        <!-- PARTICIPANTE POR SIMULACRO -->
        <div class="col-md-6 mb-3 p-3" v-if="mode_inscription.simulacrum">
            <div class="card simulacro h-100" @click="nextInscription(3)">
                <div class="card-header">
                    <h3 class="titulo text-center">
                        Participantes al simulacro
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        
                    </div>
                </div>
            </div>
        </div>

        <!-- AGREGAR MAS -->
        <div class="col-md-6 mb-3 p-3">
            <div class="card consulta h-100" @click="nextInscription(4)">
                <div class="card-header">
                    <h3 class="titulo text-center">
                        Consulta tu inscripción
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
// import { useStore } from "vuex";

export default {
    name: 'HomeView',
    setup(){
        const modeParam = ref(null);
        const route = useRoute();
        const router = useRouter();
        const mode_inscription = ref([]);

        const dayNames = {
          'Monday': 'Lunes',
          'Tuesday': 'Martes',
          'Wednesday': 'Miércoles',
          'Thursday': 'Jueves',
          'Friday': 'Viernes',
          'Saturday': 'Sábado',
          'Sunday': 'Domingo'
        };
        // const store = useStore();

        onMounted (() => {
          modeParam.value = route.params;
          showModeInscription();
          if(modeParam.value.mode != 'virtual' && modeParam.value.mode != 'presentially'){
              router.push({name: 'NotFound'});
          }
          sessionStorage.setItem("mode", modeParam.value.mode);
        });

        const showModeInscription = () => {
          axios.post("/api/inscriptions/getAllModeInscription", {mode: modeParam.value.mode})
            .then((response) => {
                mode_inscription.value = response.data;
            }).catch((error) => {
                console.log(error);
            });
        }

        const nextInscription = (i) => {
            if(i == 1){
                router.push({ name: 'admission-step-one', params: { mode: modeParam.value.mode, type: 'admission' } });
            }else if(i == 2){
                router.push({ name: 'admission-step-one', params: { mode: modeParam.value.mode, type: 'cepreunu' } });
            }else if(i == 3){
              router.push({ name: 'simulacrum-step-one', params: { mode: modeParam.value.mode, type: 'simulacrum' } });
            }else if(i == 4){
              window.open('/consulta', '_blank');
            }
        }

        return {
            nextInscription,
            mode_inscription,
        }
    }
}
</script>

<style scoped>
  header {
    box-shadow: 0 0 30px 0 rgba(0,0,0,.2);
    background: #138D75;
  }

  .institute, .direction, .convocatory{
    font-family: 'Roboto', Arial, Sans-serif;
    font-size: 16px;
    font-weight: bold;
  }


  .institute, .direction{
    color: green;
  }

  .convocatory{
    color: #E74C3C;
  }

  .progreso .progress{
    background: #A3E4D7;
    border-radius: 3px;
    height: 25px;
  }

  .progreso .progress .barra-de-progreso-green{
    background: #0B5345;
    line-height: 25px;
  }

  .cepreunu{
    border: 2px solid #9B59B6;
  }

  .admision{
    border: 2px solid #2E86C1;
  }

  .simulacro{
    border: 2px solid #E74C3C;
  }

  .consulta{
    border: 2px solid #E59866;
  }

  .cepreunu:hover, .admision:hover, .simulacro:hover, .consulta:hover{
    opacity: .6;
    cursor: pointer;
  }

  .cepreunu .card-header, .cepreunu .card-footer{
    background: #9B59B6;
    color: #fff;
  }

  .admision .card-header, .admision .card-footer{
    background: #2E86C1;
    color: #fff;
  }

  .simulacro .card-header, .simulacro .card-footer{
    background: #EC7063;
    color: #fff;
  }

  .consulta .card-header, .consulta .card-footer{
    background: #E59866;
    color: #fff;
  }
</style>
