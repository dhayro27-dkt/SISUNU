<template>
    <div>
        <p><strong class="text-intense-green">DATOS COMPLEMENTARIOS</strong></p>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 form-group mb-3"  v-if="questions.length !== 0">
                        <div class="col-md-12 form-group mb-3" v-for="(q, i) in dataQuestions" :key="i">
                            <label for="">
                                {{ i + 1 }}.- {{ q.ask }}  <span class="isrequired"> {{ q.type_alternative ? '' : '*' }} </span>
                            </label>
                            <div class="ms-3">
                                <div v-if="q.type == 1">
                                    <input type="text" class="form-control my-2" v-model="q.answer_description" id="answer_description" name="answer_description"/>
                                </div>
                                <div v-else-if="q.type_alternative == 0">
                                <div class="mt-2 form-check" :class="{'form-check-inline': q.orientation}" v-for="(a, j) in q.alternatives" :key="j">
                                    <input class="form-check-input mouse_pointer" v-model="q.answer_id" type="radio" :name="'radio'+i" :id="'radio'+a.id" :value="a.id" @change="getOtherQuestion(q.id, q.type_alternative)">
                                    <label class="form-check-label mouse_pointer" :for="'radio'+a.id">
                                        {{ a.choice }}
                                    </label>
                                </div>
                                </div>
                                <div v-else>
                                <div class="mt-2 form-check" :class="{'form-check-inline': q.orientation}" v-for="(a, j) in q.alternatives" :key="j">
                                    <input class="form-check-input mouse_pointer" v-model="a.checked" type="checkbox" :name="'check'+a.id" :id="'check'+a.id" value="false" @change="getOtherQuestion(q.id, q.type_alternative)">
                                    <label class="form-check-label mouse_pointer" :for="'check'+a.id">
                                        {{ a.choice }}
                                    </label>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="d-flex justify-content-center pt-3 pb-2">
                        <p>No se encontraron datos complementarios</p>
                    </div>
                </div>

                <div class="text-center" v-if="showError">
                    <p style="color: red;">Ingrese todos los datos solicitados</p>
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
        const questions = ref([]);
        const showError = ref(false);

        onMounted(() => {
            store.dispatch("getStepNow", 5);
            let data_step_five = data_stepfive.value;
            if(data_step_five.length) questions.value = data_step_five;
            else questions.value = store.state.questions;
        });

        const dataQuestions = computed(() => {
            const activeQuestions = questions.value.filter(item => item.active === true);
            return activeQuestions;
        });

        const getOtherQuestion = (question_id, type_alternative) => {
            if(type_alternative){
                const question = questions.value.find(item => item.id === question_id);
                const alternatives = question.alternatives;

                alternatives.forEach(item => {
                    if(item.checked === false && item.other_question_id){
                        const questionA = questions.value.find(q => q.id === item.other_question_id);
                        questionA.active = false;
                        questionA.answer_id = null;
                        questionA.answer_description = null;
                        getOtherQuestion(questionA.id, questionA.type_alternative);
                    }
                });

                alternatives.forEach(item => {
                    if(item.checked === true && item.other_question_id){
                        const questionA = questions.value.find(q => q.id === item.other_question_id);
                        questionA.active = true;
                        getOtherQuestion(questionA.id, questionA.type_alternative);
                    }
                });
            }else{
                const question = questions.value.find(item => item.id === question_id);
                const alternatives = question.alternatives;

                alternatives.forEach(item => {
                    if(item.id !== question.answer_id && item.other_question_id){
                        const questionA = questions.value.find(q => q.id === item.other_question_id);
                        questionA.active = false;
                        questionA.answer_id = null;
                        questionA.answer_description = null;
                        getOtherQuestion(questionA.id, questionA.type_alternative);
                    }
                });

                alternatives.forEach(item => {
                    if(item.id === question.answer_id && item.other_question_id){
                        const questionA = questions.value.find(q => q.id === item.other_question_id);
                        questionA.active = true;
                        getOtherQuestion(questionA.id, questionA.type_alternative);
                    }
                });

                // console.log(questions.value);
            }
        }
    
        const getInputType = (typeAlternative) => {
            return typeAlternative === 'multiple' ? 'checkbox' : 'radio';
        };

        const onSubmit = () => {
            let quest = questions.value;
            showError.value = false;

            for(let i in quest){
                if(quest[i].active){
                    if(quest[i].type && !quest[i].answer_description) {
                        showError.value = true;
                        break;
                    }

                    if(!quest[i].type && !quest[i].type_alternative && !quest[i].answer_id) {
                        showError.value = true;
                        break;
                    }
                }
            }

            if(!showError.value){
                store.dispatch('getNextStepSix', {data: questions.value});
                router.push({ name: 'admission-step-six', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
            }
        }

        return {
            questions,
            showError,
            dataQuestions,
            onSubmit,
            getInputType,
            getOtherQuestion,
        };
    }
}
</script>

<style scoped>
    label{
        color: #044839;
    }
    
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
        border: 1px solid #73C6B6;
        border-radius: 4px;
        box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
        background: #73C6B6;
    }

    .birthplace{
        cursor: pointer;
    }
</style>
