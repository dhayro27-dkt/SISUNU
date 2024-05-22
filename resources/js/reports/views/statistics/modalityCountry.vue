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
        TOTAL DE {{ type === 'applicants' ? 'POSTULANTES' : 'INGRESANTES' }} POR PAÍS
      </div>
      <div class="d-flex justify-content-center">
        <table>
          <thead>
            <tr>
              <th rowspan="3" style="width: 90px;">UNU</th>
              <th rowspan="3" style="width: 50px;">CÓDIGO</th>
              <th rowspan="3" style="width: 350px;">CARRERA PROFESIONAL</th>
              <th :colspan="paisesColspan[0]">PAISES</th>
              <th rowspan="3" v-if="paisesColspan[1] > 1">TOTAL</th>
            </tr>
            <tr>
              <th v-for="(t, i) in totales"
                :key="i" style="min-width: 30px;"
                :colspan="t.departments_total > 1 ? t.departments_total + 1 : 1"
                :rowspan="(t.departments_total > 1) ? 1 : 2"
              >
                {{ t.country_name }}
              </th>
            </tr>
            <tr>
              <template v-for="(t, i) in totales" :key="i" >
                <th style="width: 30px;" v-for="(d, j) in t.departments" :key="j">
                  {{ d.department_code }}
                </th>
                <th v-if="t.departments_total > 1">TOTAL</th>
              </template>
            </tr>
          </thead>
          <tbody>
            <template v-for="(h, i) in countries" :key="i">
              <template v-for="(c, j) in h.careers" :key="j">
                <tr v-if="j === 0">
                  <td :rowspan="h.careers_total + 1">{{ h.headquarter_name }}</td>
                </tr>
                <tr>
                  <td>{{ c.career_code }}</td>
                  <td style="text-align: left;">{{ c.career_name }}</td>
                  
                  <template v-for="(t, w) in totales" :key="w">
                    <template v-if="t.departments_total > 1">
                      <th style="width: 30px;" v-for="(d, z) in t.departments" :key="z">
                        {{ c.countries[w].departments[z].total }}
                      </th>
                      <th style="width: 30px;" v-if="paisesColspan[1] > 1">{{ c.countries[t.country_id].total }}</th>
                    </template>
                    <template v-else>
                      <th style="width: 30px;">
                        {{ c.countries[t.country_id].total }}
                      </th>
                    </template>
                  </template>
                  
                  <th style="width: 40px;">{{ c.total }}</th>
                </tr>
              </template>
            </template>
            <tr>
              <th colspan="3">TOTAL</th>
              <template v-for="(t, i) in totales" :key="i">
                <template v-if="t.departments_total > 1">
                  <th style="width: 30px;" v-for="(d, j) in t.departments" :key="j">
                    {{ d.total }}
                  </th>
                  <th style="width: 30px;">{{ t.total }}</th>
                </template>
                <template v-else>
                  <th style="width: 30px;">
                    {{ t.total }}
                  </th>
                </template>
              </template>
              <!-- <th v-for="(t, w) in totales" :key="w">{{ t.total }}</th> -->
              <th v-if="paisesColspan[1] > 1">{{ totalCountry }}</th>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="">
        <div class="my-2" style="font-size: 14px;">
          LEYENDA
        </div>
        <div class="grid-container" style="font-size: 14px;">
          <template v-for="(t, i) in totales" :key="i">
              <div class="grid-item" v-for="(d, j) in t.departments" :key="j">
                {{ d.department_code }} - {{ d.department_name }}
              </div>
          </template>
        </div>
      </div>
      <!-- <div class="d-flex justify-content-center mt-5">
        <div :style="{'width': (totales.length * 30 + 490) + 'px'}">
          <ColumnApexChartIndicesComponent 
            :yTitle="dataGraphics['yTitle']"
            :xTitle="dataGraphics['xTitle']"
            :categories="dataGraphics['categories']"
            :series="dataGraphics['series']"
            :showData="false"
          ></ColumnApexChartIndicesComponent>
        </div>
      </div> -->

    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import ColumnApexChartIndicesComponent from "../../components/graphics/ColumnApexChartComponent.vue";

export default {
    name: 'modalityCountry',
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
      const countries = ref([]);
      const totalCountry = ref(0);
      const dataGraphics = ref([]);
      const boolGraphic = ref(false);

      onMounted(() => {        
        getData();
      });

      const paisesColspan = computed(() => {
        let t = 0;
        let bool = false;
        let total_countries = 0;
        for(let k in totales.value){
          total_countries++;
          t += totales.value[k]['departments_total'];
          if(totales.value[k]['departments_total'] > 1) bool = true;
        }

        if(bool) t++;

        return [t, total_countries];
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
        axios.get("/statistics/" + props.type + "/" + props.cm_id + "/convocatories/modalities/for-country/getdata")
                .then((response) => {
                  let data = response.data;
                  convocatory_modality.value = data.convocatory_modality;
                  countries.value = data.countries;
                  totalCountry.value = data.total;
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
        countries,
        totalCountry,
        totales,
        dataGraphics,
        boolGraphic,
        paisesColspan,
      }
    }
}
</script>

<style scoped>
  .grid{
    display: grid;
    grid-template-columns: 22% 70%;
  }

  .grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  }

  .grid-item {
    list-style-type: none;
    padding: 0;
  }

  .contenido{
    width: 34.7cm !important;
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
