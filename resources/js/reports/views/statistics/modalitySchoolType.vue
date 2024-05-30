<template>
  <div class="contenido">
    <div class="d-flex justify-content-center align-items-center vh-100" v-if="!boolGraphic">
      <div class="spinner-border text-primary me-2" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
    <div v-else>
      <div class="title mb-0" style="">
        UNIVERSIDAD NACIONAL DE UCAYALI
      </div>
      <div class="title">
        {{ convocatory_modality.pc_name }}
      </div>
      <div class="subtitle">
        {{ convocatory_modality.modality_name }}
      </div>
      <div class="subtitle">
        <span>{{ convocatory_modality.exam_places }}</span>
      </div>

      <div class="title-square">
        TOTAL DE {{ type === 'applicants' ? 'POSTULANTES' : 'INGRESANTES' }} POR EDAD
      </div>
      <div class="d-flex justify-content-center">
        <table>
          <thead>
            <tr>
              <th rowspan="3" style="width: 90px;">UNU</th>
              <th rowspan="3" style="width: 50px;">CÓDIGO</th>
              <th rowspan="3" style="width: 350px;">CARRERA PROFESIONAL</th>
              <th :colspan="totales.length * 2 + 1">TIPOS DE COLEGIO</th>
            </tr>
            <tr>
              <th :colspan="totales.length + 1">N° POSTULANTES</th>
              <th :colspan="totales.length">% POSTULANTES</th>
            </tr>
            <tr>
              <th style="width: 50px;">TOTAL</th>
              <th v-for="(t, i) in totales" :key="i" style="width: 70px;">{{ t.school_type_name }}</th>
              <th v-for="(t, i) in totales" :key="i" style="width: 70px;">{{ t.school_type_name }}</th>
            </tr>
          </thead>
          <tbody>
            <template v-for="(h, i) in schoolTypes" :key="i">
              <template v-for="(c, j) in h.careers" :key="j">
                <tr v-if="j === 0">
                  <td :rowspan="h.careers_total + 1">{{ h.headquarter_name }}</td>
                </tr>
                <tr>
                  <td>{{ c.career_code }}</td>
                  <td style="text-align: left;">{{ c.career_name }}</td>
                  <td style="width: 40px;">{{ c.total }}</td>
                  <td v-for="(t, w) in totales" :key="w">{{ c.numbers[t.school_type_id] }}</td>
                  <td v-for="(t, w) in totales" :key="w">{{ c.porcentages[t.school_type_id] }}</td>
                </tr>
              </template>
            </template>
            <tr>
              <th colspan="3">TOTAL</th>
              <th>{{ totalSchoolType }}</th>
              <th v-for="(t, w) in totales" :key="w">{{ t.total }}</th>
              <th v-for="(t, w) in totales" :key="w">100.00%</th>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-center mt-5">
        <div :style="{'width': (totales.length * 30 + 490) + 'px'}">
          <ColumnApexChartIndicesComponent 
            :yTitle="dataGraphics['yTitle']"
            :xTitle="dataGraphics['xTitle']"
            :categories="dataGraphics['categories']"
            :series="dataGraphics['series']"
            :showData="false"
          ></ColumnApexChartIndicesComponent>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from "vue";
import ColumnApexChartIndicesComponent from "../../components/graphics/ColumnApexChartComponent.vue";

export default {
    name: 'modalityAge',
    components: {
      ColumnApexChartIndicesComponent
    },
    props: {
      type: String,
      cm_id: Number
    },
    setup(props){
      const convocatory_modality = ref({});
      const totales = ref({});
      const schoolTypes = ref([]);
      const totalSchoolType = ref(0);
      const dataGraphics = ref([]);
      const boolGraphic = ref(false);

      onMounted(() => {        
        getData();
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

      const getData = () => {
        axios.get("/statistics/" + props.type + "/" + props.cm_id + "/convocatories/modalities/for-school-types/getdata")
                .then((response) => {
                  let data = response.data;
                  convocatory_modality.value = data.convocatory_modality;
                  schoolTypes.value = data.schoolTypes;
                  totalSchoolType.value = data.total;
                  dataGraphics.value = data.dataGraphics;
                  totales.value = data.totales;
                  boolGraphic.value = true;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
      }

      return {
        convocatory_modality,
        schoolTypes,
        totalSchoolType,
        totales,
        dataGraphics,
        boolGraphic,
      }
    }
}
</script>

<style scoped>
  .grid{
    display: grid;
    grid-template-columns: 22% 70%;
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

  table {
    border-collapse: collapse;
    font-size: 10.3px !important;
  }

  table, th, td {
    border: 1px solid black;
  }

  th, td {
    padding: 2px !important;
    text-align: center;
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

  .title-square{
    margin: 15px 0px;
    font-weight: bold;
    font-size: 14px;
    text-align: center;
  }
</style>
