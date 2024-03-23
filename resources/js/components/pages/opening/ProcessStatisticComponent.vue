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
                    <h3><strong>PROCESO DE ADMISIÓN {{ process.name + ' /' }} Estadistica</strong></h3>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" style="width:100%;">
                                    <thead>
                                        <tr class="text-center align-middle">
                                            <th rowspan="3" style="width: 150px;">UNU</th>
                                            <th rowspan="3" style="min-width: 450px;">CARRERA PROFESIONAL</th>
                                            <th colspan="7" style="background-color: #E5E7E9; border: 1px solid #F2F3F4;">TOTAL</th>
                                            <template v-for="(h,i) in header" :key="i">
                                                <th colspan="7"> {{ h.modality_name }}</th>
                                            </template>
                                        </tr>
                                        <tr class="text-center" style="vertical-align: middle;">
                                            <th colspan="3" class="blue-table">POSTULANTES</th>
                                            <th rowspan="2" class="green-table" style="writing-mode: vertical-lr; transform: rotate(180deg);">VACANTES</th>
                                            <th colspan="3" class="orange-table">INGRESANTES</th>
                                            <template v-for="(h, i) in header" :key="i">
                                                <th colspan="3" class="blue-table">POSTULANTES</th>
                                                <th rowspan="2" class="green-table" style="writing-mode: vertical-lr; transform: rotate(180deg);">VACANTES</th>
                                                <th colspan="3" class="orange-table">INGRESANTES</th>
                                            </template>
                                        </tr>
                                        <tr class="text-center" style="vertical-align: middle;">
                                                <th class="blue-table">T</th>
                                                <th>M</th>
                                                <th>F</th>
                                                <th class="orange-table">T</th>
                                                <th>M</th>
                                                <th>F</th>
                                            <template v-for="(h, i) in header" :key="i">
                                                <th class="blue-table">T</th>
                                                <th>M</th>
                                                <th>F</th>
                                                <th class="orange-table">T</th>
                                                <th>M</th>
                                                <th>F</th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <template v-for="(b, i) in body" :key="i">
                                            <tr v-for="(c, j) in b.careers" class="selectTableRows" :key="j">
                                                <td :rowspan="b.careers.length" v-if="j === 0" class="text-center">{{ b.headquarter_name }}</td>
                                                <td class="text-start">{{ c.career_name }}</td>
                                                <td class="blue-light-table">{{ totalCareers[b.headquarter_id][c.career_id]['postulant_total'] }}</td>
                                                <td>{{ totalCareers[b.headquarter_id][c.career_id]['postulant_female'] }}</td>
                                                <td>{{ totalCareers[b.headquarter_id][c.career_id]['postulant_male'] }}</td>
                                                <td class="green-light-table">{{ totalCareers[b.headquarter_id][c.career_id]['vacancy_total'] }}</td>
                                                <td class="orange-light-table">{{ totalCareers[b.headquarter_id][c.career_id]['entering_total'] }}</td>
                                                <td>{{ totalCareers[b.headquarter_id][c.career_id]['entering_female'] }}</td>
                                                <td>{{ totalCareers[b.headquarter_id][c.career_id]['entering_male'] }}</td>
                                                <template v-for="(h, w) in header" :key="w">
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4), 'blue-light-table': getDataNumber(c, h, 1)}">{{ getDataNumber(c, h, 1) }}</td>
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4)}">{{ getDataNumber(c, h, 2) }}</td>
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4)}">{{ getDataNumber(c, h, 3) }}</td>
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4), 'green-light-table': getDataNumber(c, h, 4)}">{{ getDataNumber(c, h, 4) }}</td>
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4), 'orange-light-table': getDataNumber(c, h, 5)}">{{ getDataNumber(c, h, 5) }}</td>
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4)}">{{ getDataNumber(c, h, 6) }}</td>
                                                    <td :class="{'table-light': !getDataNumber(c, h, 4)}">{{ getDataNumber(c, h, 7) }}</td>
                                                </template>
                                            </tr>
                                        </template>

                                        
                                        <tr v-if="body.length != 0" >
                                                <th colspan="2">TOTAL</th>
                                                <th class="blue-table">{{ totalGeneral['total'] }}</th>
                                                <th>{{ totalGeneral['M'] }}</th>
                                                <th>{{ totalGeneral['F'] }}</th>
                                                <th class="green-table">{{ totalGeneral['tvacancy'] }}</th>
                                                <th class="orange-table">{{ totalGeneral['etotal'] }}</th>
                                                <th>{{ totalGeneral['eM'] }}</th>
                                                <th>{{ totalGeneral['eF'] }}</th>
                                            <template v-for="(h, i) in header" :key="i">
                                                <th class="blue-table">{{ total[h.modality_id].postulant_total }}</th>
                                                <th>{{ total[h.modality_id].postulant_female }}</th>
                                                <th>{{ total[h.modality_id].postulant_male }}</th>
                                                <th class="green-table">{{ total[h.modality_id].vacancy_total }}</th>
                                                <th class="orange-table">{{ total[h.modality_id].entering_total }}</th>
                                                <th>{{ total[h.modality_id].entering_female }}</th>
                                                <th>{{ total[h.modality_id].entering_male }}</th>
                                            </template>
                                        </tr>
                                        
                                        <tr v-if="body.length == 0" class="text-center">
                                            <td colspan="14">No se encontraron registros</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <div><strong>LEYENDA</strong></div>
                                <ul>
                                    <li><strong>T =></strong> TOTAL</li>
                                    <li><strong>M =></strong> MASCULINO</li>
                                    <li><strong>F =></strong> FEMENINO</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="showDataDQModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="showDataDQModalTittle" ref="dataDQModal">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #FAD7A0">
                        <h5 class="modal-title" id="dqModalTittle">
                            <strong>{{ data_cmv.modality_name }} / {{ data_cmv.places }}</strong>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="career_style">
                                    {{ data_cmv.headquarter_name }} {{ data_cmv.career_name }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr class="">
                                                <th class="text-center">DOCUMENTO DE IDENTIDAD</th>
                                                <th class="">APELLIDOS Y NOMBRES</th>
                                                <th class="text-center">ARCHIVO</th>
                                                <th class="text-center">ESTADO</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(d, i) in droputsQuitters" :key="i">
                                                <td class="text-center">{{ d.document_type }} N° {{ d.document_number }}</td>
                                                <td>{{ d.fullname }}</td>
                                                <td class="text-center">
                                                    <a :href="'/incoming-students/' + d.fsId +'/show-document'" target="_blank" v-if="d.state_regulation !== 0">
                                                        <i class="fas fa-file-pdf" style="color: #E74C3C; font-size: 23px;"></i>
                                                    </a>

                                                    <!-- <a href="#" @click.prevent="showFile(d)" v-if="d.state_regulation !== 0">
                                                        <i class="fas fa-file-pdf" style="color: #E74C3C; font-size: 23px;"></i>
                                                    </a> -->
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-secondary-light" style="background: #E5E8E8; color: #000;" v-if="d.state_regulation === 0">{{ d.state_regulation_value }}</span>
                                                    <span class="badge badge-warning-light" style="background: #F7DC6F; color: #000;" v-if="d.state_regulation === 3">{{ d.state_regulation_value }}</span>
                                                    <span class="badge badge-warning-light" style="background: #F7DC6F; color: #000;" v-if="d.state_regulation === 4">{{ d.state_regulation_value }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PDF EMBEBIDO  -->
        <div class="modal fade" id="showFileModal" tabindex="-1" role="dialog" aria-labelledby="showFileModalTittle" ref="fileModal">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content vh-100">
                    <div class="modal-header">
                        <h5 class="modal-title" id="showFileModalTittle">Documento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <embed height="100%" width="100%" name="embed_content" id="embed_file" src="" type="application/pdf"/>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
        process: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const header = ref([]);
        const body = ref([]);
        const total = ref([]);
        const totalCareers = ref([]);
        const totalGeneral = ref([]);

        const droputsQuitters = ref([]);
        const data_cmv = ref([]);

        const boolShowStatistic = ref(false);

        const $loading = useLoading();

        const errors = ref({});

        const dataDQModal = ref(null);
        let showFileModal = null;
        const fileModal = ref(null);
        let showDataDQModal = null;

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getDataStatistics();
            showDataDQModal = new Modal(dataDQModal.value);
            showFileModal = new Modal(fileModal.value);
        });

        const getDataNumber = (c, h, tipo) => {
            if(tipo === 1) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].postulant_total : '';
            if(tipo === 2) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].postulant_female : '';
            if(tipo === 3) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].postulant_male : '';
            if(tipo === 4) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].vacancy_total : '';
            if(tipo === 5) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].entering_total : '';
            if(tipo === 6) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].entering_female : '';
            if(tipo === 7) return c.modalities[h.modality_id] ? c.modalities[h.modality_id].entering_male : '';
        }

        const getDataStatistics = () => {
            boolShowStatistic.value = false;
            axios.get("/opening/processes/" + props.process.id + "/get-data-statistics-vacancies")
                .then((response) => {
                    header.value = response.data.header;
                    body.value = response.data.body;
                    total.value = response.data.total;
                    totalCareers.value = response.data.totalCareers;
                    totalGeneral.value = response.data.totalGeneral;
                    boolShowStatistic.value = true;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const showDropoutsQuitters = (show, c, h) => {
            if(!show) return;

            let m = c.modalities[h.convocatory_modality_id];

            let cm_id = m.convocatory_modality_id;
            let cmv_id = m.cmv_id;
            
            axios.get("/opening/convocatories/" + cm_id + "/" + cmv_id + "/get-data-dropouts-quitters")
                .then((response) => {
                    droputsQuitters.value = response.data.dataDropoutsQuitters;
                    data_cmv.value = response.data.data_cmv;
                    showDataDQModal.show();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const showFile = (fs) => {
            // this.form.path_resolution_vacants = fs.path_resolution_vacants;
            let oldEmbed = document.getElementById('embed_file');
            let newEmbed = oldEmbed.cloneNode(true);
            newEmbed.src = fs.file_url;
            oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
            showFileModal.show();
        };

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
            droputsQuitters,
            data_cmv,
            dataDQModal,
            fileModal,
            totalCareers,
            totalGeneral,
            getDataNumber,
            showDropoutsQuitters,
            showFile,
        };
    },
};
</script>
<style scoped>
    .career_style{
        text-align: center;
        font-weight: bold;
        color: #000;
        padding: 10px 10px;
        margin-bottom: 15px;
        border-bottom: 5px solid #FDEBD0;
    }
    .table{
        color: #000;
    }
    .blue-table{
        background-color: #AED6F1 !important;
        border: 1px solid #85C1E9 !important;
    }

    .blue-light-table{
        background-color: #EBF5FB !important;
        border: 1px solid #D6EAF8 !important;
    }

    .green-table{
        background-color: #A3E4D7 !important;
        border: 1px solid #76D7C4 !important;
    }

    .orange-table{
        background-color: #F5CBA7 !important;
        border: 1px solid #F8C471 !important;
    }

    .orange-light-table{
        background-color: #FDF2E9 !important;
        border: 1px solid #FAE5D3 !important;
    }

    .yellow-table{
        background-color: #F7DC6F !important;
        border: 1px solid #F4D03F !important;
        cursor: pointer;
    }

    .green-light-table{
        background-color: #E8F8F5 !important;
        border-color: 1px #D1F2EB !important;
    }

    .gray-table{
        color: #000;
        background-color: #ECF0F1 !important;
        /* border: 1px solid #A2D9CE !important; */
    }
</style>