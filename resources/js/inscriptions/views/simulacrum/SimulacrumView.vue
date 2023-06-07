<template>
    <div class="row p-5">
        <div class="col-md-6 col-lg-5 col-xl-4 mb-3 text-white">
            <p><strong>PERFIL DEL PARTICIPANTE</strong></p>
            <div class="card">
                <div class="card-body">
                    <strong style="color: #000">Progreso de Inscripción</strong>
                    <hr />
                    <div class="progreso mb-4">
                        <div class="progress">
                            <div class="progress-bar barra-de-progreso" role="progressbar" :style="{ 'width': percentage, 'background': '#138D75' }" aria-valuemin="0" aria-valuemax="100">{{ percentage }}</div>
                        </div>
                    </div>
                    <div class="d-none d-md-block">
                        <strong style="color: #000">Pasos de Inscripción</strong>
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
                                <span> <i class="far fa-fw fa-times-circle"></i> <strong>Cancelar Inscripción</strong></span>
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
                description: 'Datos Personales',
                route_name:'simulacrum-step-two'
            },
            {
                step: 3,
                description: 'Datos de Educación',
                route_name:'simulacrum-step-three'
            },
            {
                step: 4,
                description: 'Datos de Postulación',
                route_name:'simulacrum-step-four'
            },
            {
                step: 5,
                description: 'Datos Complementarios',
                route_name:'simulacrum-step-five'
            },
            {
                step: 6,
                description: 'Entrega de documentos',
                route_name:'simulacrum-step-six'
            },
            {
                step: 7,
                description: 'Declaración Jurada',
                route_name:'simulacrum-step-seven'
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
                confirmButtonColor: "#17A589",
                confirmButtonText: "Confirmar",
                reverseButtons: true,
	  		}).then((result) => {
	  		  	if (result.value){
                    store.dispatch("resetState");
                    router.push({ name: 'admission-step-one', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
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
        border: 2px solid #000;
    }

    .card .card-header{
        background: #000;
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
        border: 1px solid #ccc;
        padding: 8px;
        background: #E74C3C;
        text-align: center;
        cursor: pointer;
    }
</style>
