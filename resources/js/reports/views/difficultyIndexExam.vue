<template>
        <div class="contenido">
          <div class="d-flex justify-content-center align-items-center vh-100" v-if="!boolGraphic">
            <div class="spinner-border text-primary me-2" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
          <div v-else>
            <div class="title mb-0">UNIVERSIDAD NACIONAL DE UCAYALI</div>
            <div class="title">PROCESO DE ADMISIÓN {{ dataExam.process }} - {{ dataExam.convocatory }}</div>
            <div class="subtitle">ÍNDICE DE DIFICULTAD DEL {{ dataExam.description }} ({{ dataExam.exam_date }})</div>
            <div class="subtitle">{{ dataExam.modalities_text }}</div>
            <div class="exam_place">{{ dataExam.exam_place }}</div>
            <template v-for="(area, i) in dataAreas" :key="i">
            <div class="area elementId">{{ area.name }}: {{ area.denomination }}</div>
              <template v-for="(ah, j) in courses[area.area_id]" :key="j">
                  <div class="table">
                      <table class="text-center">
                          <thead>
                              <tr style="vertical-align: middle;">
                                  <th rowspan="2"></th>
                                  <th class="table-blue" v-for="h in courses[area.area_id][j]" :colspan="h.total_questions" :key="h">{{ h.curricular_area_nombre }}</th>
                              </tr>
                              <tr style="vertical-align: middle;">
                                  <template v-for="h in courses[area.area_id][j]">
                                    <th v-for="c in h.courses" :colspan="c.total_questions" :key="c">{{ c.course_name }}</th>
                                  </template>
                              </tr>
                              <tr style="vertical-align: middle;">
                                  <th class="table-gray">NÚMERO DE PREGUNTA</th>
                                  <template v-for="h in courses[area.area_id][j]">
                                    <template v-for="c in h.courses">
                                      <th class="table-gray" v-for="q in c.questions" :key="q">{{ q.question_number }}</th>
                                    </template>
                                  </template>
                              </tr>
                          </thead>
                          <tbody>
                              <tr style="vertical-align: middle;">
                                  <th>RESPONDIERON CORRECTAMENTE</th>
                                  <template v-for="h in courses[area.area_id][j]">
                                    <template v-for="c in h.courses">
                                      <th v-for="q in c.questions" :key="q">{{ questions[area.area_id].questions[q.question_number].correct_enrollments }}</th>
                                    </template>
                                  </template>
                              </tr>
                              <tr style="vertical-align: middle;">
                                  <th>RESPONDIERON INCORRECTAMENTE</th>
                                  <template v-for="h in courses[area.area_id][j]">
                                    <template v-for="c in h.courses">
                                      <th v-for="q in c.questions" :key="q">{{ questions[area.area_id].questions[q.question_number].incorrect_enrollments }}</th>
                                    </template>
                                  </template>
                              </tr>
                              <tr style="vertical-align: middle;">
                                  <th>ÍNDICE DE DIFICULTAD</th>
                                  <template v-for="h in courses[area.area_id][j]">
                                    <template v-for="c in h.courses">
                                      <th v-for="q in c.questions" :key="q">{{ questions[area.area_id].questions[q.question_number].difficulty_index_value }}</th>
                                    </template>
                                  </template>
                              </tr>
                          </tbody>
                      </table>
                  </div>
              </template>
              <div class="grid">
                <div>
                  <div class="formula_index_by_questions mb-2">
                    <div class="title-formula-header">FÓRMULA</div>

                    <div class="text-center my-2">
                      <img src="/img/indice_dificultad.png" width="100" alt="">
                    </div>
                    <!-- <math-jax :latex="'ID=\frac{Rc}{Rc + Ri}'" style="font-size: 13px;" :block="true"></math-jax> -->
                    
                    <div><strong>DONDE:</strong></div>

                    <div class="formula-legend">
                        <div class="legend-header">
                          <div class="text-end"><strong>ID :</strong></div>
                          <div>Índice de Dificultad de la Pregunta</div>
                        </div>
                        <div class="legend-header">
                          <div class="text-end"><strong>Rc :</strong></div>
                          <div>Postulantes que Respondieron Correctamente</div>
                        </div>
                        <div class="legend-header">
                          <div class="text-end"><strong>Ri :</strong></div>
                          <div>Postulantes que Respondieron Incorrectamente</div>
                        </div>
                    </div>
                  </div>
                  <div class="formula_index_by_questions mb-2">
                    <div class="title-formula-header">INTERVALOS DEL INDICE DE DIFICULTAD</div>
                    <div>
                      <div class="intervalo-header">
                        <div class="text-end"><strong>[ 0, 0.25 )</strong></div>
                        <div class="d-flex align-items-center">
                          <div class="circle-difficulty-index-color" style="background-color: #E74C3C;"></div>
                          <div>MUY DIFÍCIL</div>
                        </div>
                      </div>
                      <div class="intervalo-header">
                        <div class="text-end"><strong>[ 0.25, 0.45 )</strong></div>
                        <div class="d-flex align-items-center">
                          <div class="circle-difficulty-index-color" style="background-color: #F1948A;"></div>
                          <div>DIFÍCIL</div>
                        </div>
                      </div>
                      <div class="intervalo-header">
                        <div class="text-end"><strong>[ 0.45, 0.55 )</strong></div>
                        <div class="d-flex align-items-center">
                          <div class="circle-difficulty-index-color" style="background-color: #FFD700;"></div>
                          <div>INTERMEDIO</div>
                        </div>
                      </div>
                      <div class="intervalo-header">
                        <div class="text-end"><strong>[ 0.55, 0.75 )</strong></div>
                        <div class="d-flex align-items-center">
                          <div class="circle-difficulty-index-color" style="background-color: #73C6B6;"></div>
                          <div>FACIL</div>
                        </div>
                      </div>
                      <div class="intervalo-header">
                        <div class="text-end"><strong>[ 0.75, 1 ]</strong></div>
                        <div class="d-flex align-items-center">
                          <div class="circle-difficulty-index-color" style="background-color: #138D75;"></div>
                          <div>MUY FACIL</div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="graphics-pie mb-2">
                    <div class="text-center m-1" style="font-size: 12px;"><strong>PORCENTAJE DEL TOTAL DE PREGUNTAS SEGÚN SU ÍNDICE DE DIFICULTAD</strong></div>
                    <PieChartBasicComponent :dataLabel="difficultyIndexGraphic[area.area_id]['labels']" :dataSeries="difficultyIndexGraphic[area.area_id]['series']"></PieChartBasicComponent>
                  </div>
                  
                </div>
                <div>
                  <div class="difficulty-index-exam">
                    <div class="text-center my-1" style="font-size: 12px;"><strong>ÍNDICE DE DIFICULTAD DEL EXAMEN</strong></div>
                    <div class="mx-3 mb-3" style="display: flex;">
                      <div class="text-center diffulty-index-exam-style me-4" style="width: 30%;" :style="{'background-color': questions[area.area_id].difficulty_index_exam_color}">
                        <span class="difficulty-index-exam-text">{{ questions[area.area_id].difficulty_index_exam }}</span>
                      </div>
                      <div class="text-center diffulty-index-exam-style" style="width: 70%;" :style="{'background-color': questions[area.area_id].difficulty_index_exam_color}">
                        <span class="difficulty-index-exam-text">{{ questions[area.area_id].difficulty_index_exam_value }}</span>
                      </div>
                    </div>
                  </div>
                  <div class="graphics-columns">
                    <div class="tittle-column-chart-indices">ÍNDICE DE DIFICULTAD DE LAS PREGUNTAS DEL EXAMEN</div>
                    <ColumnApexChartIndicesComponent 
                      :columnName="'Índice de dificultad'" 
                      :dataLabels="difficultyIndexQuestions[area.area_id]['labels']" 
                      :dataValues="difficultyIndexQuestions[area.area_id]['series']['data']"
                      :dataDifficultyIndex="difficultyIndexQuestions[area.area_id]['series']['dataDifficultyIndex']"
                    ></ColumnApexChartIndicesComponent>
                  </div>
                </div>
              </div>
              <div class="nueva-pagina" v-if="i <= dataAreas.length - 2">
                <div class="title">PROCESO DE ADMISIÓN {{ dataExam.process }} - {{ dataExam.convocatory }}</div>
                <div class="subtitle">ÍNDICE DE DIFICULTAD DEL {{ dataExam.description }}</div>
                <div class="subtitle">{{ dataExam.modalities_text }}</div>
                <div class="exam_place">{{ dataExam.exam_place }}</div>
              </div>
            </template>
          </div>
        </div>
</template>

<script>
import { ref, onMounted } from "vue";
import PieChartBasicComponent from "../components/graphics/PieChartBasicIndicesComponent.vue";
import ColumnApexChartIndicesComponent from "../components/graphics/ColumnApexChartIndicesComponent.vue";

export default {
    name: 'DifficultyIndexExam',
    components: {
      PieChartBasicComponent,
      ColumnApexChartIndicesComponent
    },
    props: {
      code_exam: String,
    },
    setup(props){
      const courses = ref([]);
      const questions = ref([]);
      const dataExam = ref([]);
      const dataAreas = ref([]);
      const difficultyIndexGraphic = ref([]);
      const difficultyIndexQuestions = ref([]);
      const boolGraphic = ref(false);

      onMounted(() => {
        getData();
      });

      const getData = () => {
        axios.get("/reports/difficulty_index/" + props.code_exam + "/getData")
                .then((response) => {
                  let data = response.data;
                  courses.value = data.courses;
                  questions.value = data.questions;
                  dataExam.value = data.dataExam;
                  dataAreas.value = data.dataAreas;
                  difficultyIndexGraphic.value = data.difficultyIndexGraphic;
                  difficultyIndexQuestions.value = data.difficultyIndexQuestions;
                  boolGraphic.value = true;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
      }

      return {
        courses,
        questions,
        dataExam,
        dataAreas,
        boolGraphic,
        difficultyIndexGraphic,
        difficultyIndexQuestions
      }
    }
}
</script>

<style scoped>
  .grid{
    display: grid;
    grid-template-columns: 22% 70%;
  }

  .contenido{
    width: 50cm !important;
  }

  .formula_index_by_questions{
    border: 1px solid #000;
    width: 10cm;
    padding: 15.5px;
    border-radius: 7px;
    font-size: 12px;
  }

  .title-formula-header {
    text-align: center;
    font-weight: bold;
  }

  .graphics-pie{
    border: 1px solid #000;
    border-radius: 5px;
    width: 10cm;
  }

  .graphics-columns{
    border: 1px solid #000;
    border-radius: 5px;
    padding-top: 10px;
    padding-right: 10px;
    padding-left: 10px;
    margin-bottom: 10px;
  }

  .tittle-column-chart-indices{
    text-align: center;
    font-weight: bold;
    font-size: 12px;
  }

  .difficulty-index-exam{
    border: 1px solid #000;
    border-radius: 5px;
    margin-bottom: 10px;
  }

  .diffulty-index-exam-style{
    border: 1px solid #000;
    border-radius: 5px;
    font-size: 15px;
    font-weight: bold;
    /* text-shadow: 2px 2px 2px rgba(0, 0, 0, 1); */
  }

  .difficulty-index-exam-text{
    color: #000;
  }

  .title{
    font-size: 16px;
    text-align: center;
    margin-bottom: 5px;
    font-weight: bold;
  }
  .subtitle{
    text-align: center;
    font-weight: bold;
    font-size: 12px;
  }

  .exam_place{
    text-align: center;
    font-weight: bold;
    font-size: 12px;
    margin-bottom: 0.2cm;
  }

  .circle-difficulty-index-color{
    border-radius: 12px;
    width: 12px; 
    height: 12px;
    margin-right: 5px;
  }

  .area{
    text-align: center;
    padding: 5px;
    font-weight: bold;
  }

  table {
    border-collapse: collapse;
    font-size: 10.3px !important;
  }

  table, th, td {
    border: 1px solid black;
  }

  th, td {
    padding: 2px !important;
    text-align: center !important;
  }

  .table{
    margin-bottom: 0.3cm !important;
  }

  .table-gray{
    background-color: #D0D3D4 !important;
    color: #000;
  }

  .table-blue{
    background-color: #2980B9 !important;
    color: #fff;
  }

  .nueva-pagina {
    page-break-before: always;
  }

  .legend-header {
    display: grid;
    grid-template-columns: 10% 90%;
    gap: 1em;
  }

  .intervalo-header{
    display: grid;
    grid-template-columns: 50% 50%;
    gap: 1em;
  }
</style>
