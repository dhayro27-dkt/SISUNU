<template>
    <div class="row">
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
  </template>
  
  <script>
  
  import { ref, onMounted, computed } from 'vue';
  import axios from 'axios';
  
  export default {
    name: 'QuestionSimulatedComponent',
    props: {
      questions: Object
    },
    setup(props) {
      const dataQuestions = computed(() => {
        const activeQuestions = props.questions.filter(item => item.active === true);
        return activeQuestions;
      });

      const getOtherQuestion = (question_id, type_alternative) => {
        if(type_alternative){
          const question = props.questions.find(item => item.id === question_id);
          const alternatives = question.alternatives;

          alternatives.forEach(item => {
            if(item.checked === false && item.other_question_id){
              const questionA = props.questions.find(q => q.id === item.other_question_id);
              questionA.active = false;
              questionA.answer_id = null;
              questionA.answer_description = null;
              getOtherQuestion(questionA.id, questionA.type_alternative);
            }
          });

          alternatives.forEach(item => {
            if(item.checked === true && item.other_question_id){
              const questionA = props.questions.find(q => q.id === item.other_question_id);
              questionA.active = true;
              getOtherQuestion(questionA.id, questionA.type_alternative);
            }
          });
        }else{
          const question = props.questions.find(item => item.id === question_id);
          const alternatives = question.alternatives;

          alternatives.forEach(item => {
            if(item.id !== question.answer_id && item.other_question_id){
              const questionA = props.questions.find(q => q.id === item.other_question_id);
              questionA.active = false;
              questionA.answer_id = null;
              questionA.answer_description = null;
              getOtherQuestion(questionA.id, questionA.type_alternative);
            }
          });

          alternatives.forEach(item => {
            if(item.id === question.answer_id && item.other_question_id){
              const questionA = props.questions.find(q => q.id === item.other_question_id);
              questionA.active = true;
              getOtherQuestion(questionA.id, questionA.type_alternative);
            }
          });

          console.log(props.questions);
        }
      }
  
      const getInputType = (typeAlternative) => {
        return typeAlternative === 'multiple' ? 'checkbox' : 'radio';
      };
  
      return {
        dataQuestions,
        getInputType,
        getOtherQuestion
      };
    }
  };
  </script>