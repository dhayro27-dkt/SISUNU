<template>
    <div class="row p-5">
        <div class="col-md-6 col-lg-5 col-xl-4 mb-3 text-intense-green">
            <p><strong>PERFIL DEL POSTULANTE</strong></p>
            <div class="card">
                <div class="card-body">
                    <strong style="color: #044839">Progreso de Inscripción</strong>
                    <hr />
                    <div class="progreso mb-4">
                        <div class="progress">
                            <div class="progress-bar barra-de-progreso" role="progressbar" :style="{ 'width': percentage, 'background': '#138D75' }" aria-valuemin="0" aria-valuemax="100">{{ percentage }}</div>
                        </div>
                    </div>
                    <div class="d-none d-md-block">
                        <strong style="color: #044839">Pasos de Inscripción</strong>
                        <ul class="list-group mt-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center" v-for="(d, i) in data" :key="i"
                                :class="{'d-none': (d.step != 1 && step == 1),
                                        'list-group-item-warning': (step == d.step),
                                        'list-group-item-success': (d.step == step_now),
                                        'text-success': (d.step < step),
                                        'bg-next-step': (d.step > 1 && step != d.step && d.step <= step),
                                        'cursor-next-step': (d.step > 1 && d.step <= step),
                                        }"
                                @click="nextStep(d)"
                            >
                                <span><strong>Paso {{ d.step }}</strong> <br/>{{ d.description }}</span>
                                <i class="fa fa-exclamation-triangle" v-if="(step == d.step)"></i>
                                <i class="fa fa-check" v-else-if="d.step <= step"></i>
                            </li>
                        </ul>

                        <div class="mt-3" v-if="step != 1">
                            <div class="close-inscription" @click="closeInscription()">
                                <span> <i class="far fa-fw fa-times-circle"></i>Cancelar Inscripción</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-7 col-xl-8">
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
                description: 'Verficación de pago',
                route_name:''
            },
            {
                step: 2,
                description: 'Datos personales',
                route_name:'admission-step-two'
            },
            {
                step: 3,
                description: 'Datos de educación',
                route_name:'admission-step-three'
            },
            {
                step: 4,
                description: modeParam.value.type === 'cepreunu' ? 'Datos de ingreso' : 'Datos de postulación',
                route_name:'admission-step-four'
            },
            {
                step: 5,
                description: 'Datos complementarios',
                route_name:'admission-step-five'
            },
            {
                step: 6,
                description: 'Documentos digitales',
                route_name:'admission-step-six'
            },
            {
                step: 7,
                description: 'Previsualización de datos',
                route_name:'admission-step-seven'
            },
            {
                step: 8,
                description: 'Declaración jurada',
                route_name:'admission-step-eight'
            },
        ]);

        const nextStep = (d) => {
            if(d.step <= step.value){
                router.push({ name: d.route_name, params: { mode: modeParam.value.mode, type: modeParam.value.type } });
            }
        }

        onMounted(() => {

        });

        const closeInscription = () => {
            Swal.fire({
			  	title: 'Seguro que deseas cancelar la inscripción?',
			  	text: "No podrás revertir esto!",
			  	icon: 'warning',
			  	showCancelButton: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Confirmar",
                reverseButtons: true,
	  		}).then((result) => {
	  		  	if (result.value){
                    store.dispatch("resetState");

                    if(sessionStorage.getItem("mode") === 'private'){
                        router.push({ name: 'step-one-private', params: { mode: modeParam.value.mode, 
                                                                            type: modeParam.value.type,
                                                                            cmp: sessionStorage.getItem("cmp"),
                                                                            modality: sessionStorage.getItem("modality"),
                                                                        } });
                    }else{
                        router.push({ name: 'admission-step-one', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
                    }
                }
			})
        };

        return {
            step,
            step_now,
            percentage,
            data,
            nextStep,
            closeInscription,
        };
  }
}
</script>

<style scoped>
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
        height: 25px;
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

    .close-inscription{
        border: 1px solid #EC7063;
        padding: 8px;
        color: #fff;
        background: #E74C3C;
        opacity: .9;
        text-align: center;
        cursor: pointer;
    }

    .close-inscription:hover{
        opacity: 1;
        background: #E74C3C;
    }
</style>
