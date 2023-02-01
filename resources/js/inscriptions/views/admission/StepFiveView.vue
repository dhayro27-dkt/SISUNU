<template>
    <div>
        <p><strong class="text-white">DATOS COMPLEMENTARIOS</strong></p>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 form-group mb-3" v-for="(q, i) in data" :key="i">
                        <label for="">
                            {{ i + 1 }}.- {{ q.ask }}  <span class="isrequired"> {{ q.type_alternative ? '' : '*' }} </span>
                        </label>
                        <div class="ms-3">
                            <template v-if="q.type == 1">
                                <input type="text" class="form-control my-2" v-model="q.answer_description" id="answer_description" name="answer_description"/>
                            </template>
                            <template v-else-if="q.type_alternative == 0">
                            <div class="mt-2 form-check" :class="{'form-check-inline': q.orientation}" v-for="(a, j) in q.alternatives" :key="j">
                                <input class="form-check-input mouse_pointer" v-model="q.answer_id" type="radio" :name="'radio'+i" :id="'radio'+a.id" :value="a.id">
                                <label class="form-check-label mouse_pointer" :for="'radio'+a.id">
                                    {{ a.choice }}
                                </label>
                            </div>
                            </template>
                            <template v-else>
                            <div class="mt-2 form-check" :class="{'form-check-inline': q.orientation}" v-for="(a, j) in q.alternatives" :key="j">
                                <input class="form-check-input mouse_pointer" v-model="a.checked" type="checkbox" :name="'check'+a.id" :id="'check'+a.id" value="false">
                                <label class="form-check-label mouse_pointer" :for="'check'+a.id">
                                    {{ a.choice }}
                                </label>
                            </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="text-center" v-if="showError">
                    <p style="color: red;">Ingresa todos los datos solicitados</p>
                </div>

                <div class="d-flex justify-content-between">
                    <router-link class="btn btn-secondary" :to="{name: 'admission-step-four'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
                    <button class="btn bg-green" @click="onSubmit">Continuar <i class="fas fa-arrow-circle-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";

export default {
    name: 'StepFiveView',
    setup(){
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode,
            type: route.params.type
        });

        const data_stepfive = computed(() => store.state.data_stepfive);
        const data = ref([]);
        const showError = ref(false);

        onMounted(() => {
            store.dispatch("getStepNow", 5);
            let data_step_five = data_stepfive.value;
            if(data_step_five.length) data.value = data_step_five;
            else data.value = store.state.questions;
        });

        const onSubmit = () => {
            let quest = data.value;
            showError.value = false;

            for(let i in quest){
                if(quest[i].type && !quest[i].answer_description) {
                    showError.value = true;
                    break;
                }

                if(!quest[i].type && !quest[i].type_alternative && !quest[i].answer_id) {
                    showError.value = true;
                    break;
                }
            }

            if(!showError.value){
                store.dispatch('getNextStepSix', {data: data.value});
                router.push({ name: 'admission-step-six', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
            }
        }

        return {
            data,
            showError,
            onSubmit,
        };
    }
}
</script>

<style scoped>

    .mouse_pointer{
        cursor: pointer;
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
        border: 2px solid #000;
    }

    .card .card-header{
        background: #000;
    }

    .birthplace{
        cursor: pointer;
    }
</style>
