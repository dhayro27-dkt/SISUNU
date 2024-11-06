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
                                            <template v-for="(h,i) in header" :key="i">
                                                <th rowspan="3" v-if="i === 0" style="width: 150px;">UNU</th>
                                                <th rowspan="3" v-if="i === 0" style="min-width: 450px;">CARRERA PROFESIONAL</th>
                                                <th colspan="6"> {{ h.modality_name }}<br><span style="font-weight: normal; font-size: 13px;">({{ h.place_name }})</span> </th>
                                            </template>
                                        </tr>
                                        <tr class="text-center" style="vertical-align: middle;">
                                            <template v-for="(h, i) in header" :key="i">
                                                <th rowspan="2">P</th>
                                                <th colspan="5">VACANTES</th>
                                            </template>
                                        </tr>
                                        <tr class="text-center" style="vertical-align: middle;">
                                            <template v-for="(h, i) in header" :key="i">
                                                <th>T</th>
                                                <th>C</th>
                                                <th>E</th>
                                                <th>NC</th>
                                                <th>RA</th>
                                            </template>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <template v-for="(b, i) in body" :key="i">
                                            <tr v-for="(c, j) in b.careers" class="selectTableRows" :key="j">
                                                <td :rowspan="b.careers.length" v-if="j === 0" class="text-center">{{ b.headquarter_name }}</td>
                                                <td class="text-start">{{ c.career_name }}</td>
                                                <template v-for="(h, w) in header" :key="w">
                                                    <td style="min-width: 34px;" :class="{'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 1) }}</td>
                                                    <td style="min-width: 34px;" :class="{'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 2) }}</td>
                                                    <td style="min-width: 34px;" :class="{'cover-table': getDataNumber(c, h, 3), 'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 3) }}</td>
                                                    <td style="min-width: 34px;" :class="{'die-table': getDataNumber(c, h, 4), 'table-light': getDataNumber(c, h, 2) === ''}">{{ getDataNumber(c, h, 4) }}</td>
                                                    <td style="min-width: 34px;" class="table-success" :class="{'green-table' : getDataNumber(c, h, 5) }">{{ getDataNumber(c, h, 5) }}</td>
                                                    <td style="min-width: 34px;" class="table-warning" :class="{'yellow-table' : getDataNumber(c, h, 6) }" @click="showDropoutsQuitters(getDataNumber(c, h, 6), c, h)">{{ getDataNumber(c, h, 6) }}</td>
                                                </template>
                                            </tr>
                                        </template>

                                        <tr v-if="body.length != 0" >
                                            <template v-for="(h, i) in header" :key="i">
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

                            <div class="mt-3">
                                <div><strong>LEYENDA</strong></div>
                                <ul>
                                    <li><strong>P =></strong> POSTULANTES</li>
                                    <li><strong>T =></strong> VACANTE TOTAL</li>
                                    <li><strong>C =></strong> VACANTE CUBIERTA</li>
                                    <li><strong>E =></strong> VACANTE EMPATE</li>
                                    <li><strong>NC => </strong> VACANTE NO CUBIERTA</li>
                                    <li><strong>RA => </strong> VACANTE RENUNCIÓ / ABANDONÓ / ANULADO</li>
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
        convocatory: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const header = ref([]);
        const body = ref([]);
        const total = ref([]);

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
        cursor: pointer;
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

    .cover-table{
        background-color: #D6EAF8 !important;
        border: 1px solid #AED6F1 !important;
        color: #000;
        /* cursor: pointer; */
    }

    .die-table{
        background-color: #FADBD8 !important;
        border: 1px solid #F5B7B1 !important;
        color: #000;
        /* cursor: pointer; */
    }
</style>