<template>
    <div>
        <div class="d-flex justify-content-center align-items-center vh-100" v-if="!boolShowStatistic">
            <div class="spinner-border text-primary me-2" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <div v-else>
            <div class="row mb-2 mb-xl-3">
                <div class="col-md-auto">
                    <h3><strong>{{ convocatory.process.name + '- ' + convocatory.name + ' /' }} Estadistica</strong></h3>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" style="width:100%">
                                    <thead>
                                        <tr class="text-center align-middle">
                                            <template  v-for="(h,i) in header">
                                                <th rowspan="3" v-if="i === 0" style="width: 150px;">UNU</th>
                                                <th rowspan="3" v-if="i === 0">CARRERA PROFESIONAL</th>
                                                <th colspan="6"> {{ h.modality_name }}<br><span style="font-weight: normal; font-size: 13px;">({{ h.place_name }})</span> </th>
                                            </template>
                                        </tr>
                                        <tr class="text-center" style="vertical-align: middle;">
                                            <template v-for="(h, i) in header">
                                                <th rowspan="2">P</th>
                                                <th colspan="5">VACANTES</th>
                                            </template>
                                        </tr>
                                        <tr class="text-center" style="vertical-align: middle;">
                                            <template v-for="(h, i) in header">
                                                <th>T</th>
                                                <th>C</th>
                                                <th>E</th>
                                                <th>NC</th>
                                                <th>RA</th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <template v-for="(b, i) in body">
                                            <tr v-for="(c, j) in b.careers">
                                                <td :rowspan="b.careers.length" v-if="j === 0" class="text-center">{{ b.headquarter_name }}</td>
                                                <td class="text-start">{{ c.career_name }}</td>
                                                <template v-for="(h, i) in header">
                                                    <td :class="{'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 1) }}</td>
                                                    <td :class="{'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 2) }}</td>
                                                    <td :class="{'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 3) }}</td>
                                                    <td :class="{'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 4) }}</td>
                                                    <td class="table-success" :class="{'green-table' : getDataNumber(c, h, 5) }">{{ getDataNumber(c, h, 5) }}</td>
                                                    <td class="table-warning" :class="{'yellow-table' : getDataNumber(c, h, 6) }">{{ getDataNumber(c, h, 6) }}</td>
                                                </template>
                                            </tr>
                                        </template>

                                        <tr v-if="body.length != 0" >
                                            <template v-for="(h, i) in header">
                                                <th colspan="2" v-if="i == 0">TOTAL</th>
                                                <th>{{ total[h.convocatory_modality_id].applicants_total }}</th>
                                                <th>{{ total[h.convocatory_modality_id].vacancy_total }}</th>
                                                <th>{{ total[h.convocatory_modality_id].vacancy_cover }}</th>
                                                <th>{{ total[h.convocatory_modality_id].vacancy_tie }}</th>
                                                <th :class="{'green-table': total[h.convocatory_modality_id].vacancy_available > 0}">{{ total[h.convocatory_modality_id].vacancy_available }}</th>
                                                <th :class="{'yellow-table': total[h.convocatory_modality_id].vacancy_dropouts_quitters > 0}">{{ total[h.convocatory_modality_id].vacancy_dropouts_quitters }}</th>
                                            </template>
                                        </tr>
                                        
                                        <tr v-if="body.length == 0" class="text-center">
                                            <td colspan="14">No se encontraron registros</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div>
                                <div><strong>LEYENDA</strong></div>
                                <ul>
                                    <li><strong>P =></strong> POSTULANTES</li>
                                    <li><strong>T =></strong> VACANTE TOTAL</li>
                                    <li><strong>C =></strong> VACANTE CUBIERTA</li>
                                    <li><strong>E =></strong> VACANTE EMPATE</li>
                                    <li><strong>NC => </strong> VACANTE NO CUBIERTA</li>
                                    <li><strong>RA => </strong> VACANTE RENUNCIÓ / ABANDONÓ</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "ConvocatoryStatisticComponent",
    props: {
        convocatory: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const header = ref([]);
        const body = ref([]);
        const total = ref([]);

        const boolShowStatistic = ref(true);

        const $loading = useLoading();

        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getDataStatistics();
        });

        const getDataNumber = (c, h, tipo) => {
            if(tipo === 1) return c.modalities[h.convocatory_modality_id] ? c.modalities[h.convocatory_modality_id].applicant_count : '';
            if(tipo === 2) return c.modalities[h.convocatory_modality_id] ? c.modalities[h.convocatory_modality_id].vacancy_total : '';
            if(tipo === 3) return c.modalities[h.convocatory_modality_id] ? c.modalities[h.convocatory_modality_id].vacancy_cover : '';
            if(tipo === 4) return c.modalities[h.convocatory_modality_id] ? c.modalities[h.convocatory_modality_id].vacancy_tie : '';
            if(tipo === 5) return c.modalities[h.convocatory_modality_id] ? c.modalities[h.convocatory_modality_id].vacancy_available : '';
            if(tipo === 6) return c.modalities[h.convocatory_modality_id] ? c.modalities[h.convocatory_modality_id].vacancy_dropouts_quitters : '';
        }

        const getDataStatistics = () => {
            boolShowStatistic.value = false;
            axios.get("/opening/convocatories/" + props.convocatory.id + "/get-data-statistics-vacancies")
                .then((response) => {
                    header.value = response.data.header;
                    body.value = response.data.body;
                    total.value = response.data.total;
                    boolShowStatistic.value = true;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "dots",
                color: "#4965F1",
                container: fullpage ? null : container,
                height: 50,
                width: 50,
                canCancel: false,
            });
        };

        const notyfSuccess = (text) => {
            notyf.success({
                message: text,
                position: {
                    x: "right",
                    y: "top",
                },
                type: "success",
            });
        }

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        return {
            userPermissions,
            header,
            body,
            total,
            boolShowStatistic,
            getDataNumber,
        };
    },
};
</script>
<style scoped>
    .table{
        color: #000;
    }
    .blue-table{
        color: #000;
        background-color: #AED6F1 !important;
        border: 1px solid #85C1E9 !important;
    }

    .green-table{
        color: #fff;
        background-color: #45B39D !important;
        border: 1px solid #16A085 !important;
    }

    .yellow-table{
        color: #000;
        background-color: #F7DC6F !important;
        border: 1px solid #F4D03F !important;
    }

    .green-light-table{
        color: #000;
        background-color: #D1F2EB !important;
        border-color: 1px #A2D9CE !important;
    }

    .gray-table{
        color: #000;
        background-color: #ECF0F1 !important;
        /* border: 1px solid #A2D9CE !important; */
    }
</style>