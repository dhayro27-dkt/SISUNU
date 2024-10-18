<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto" v-if="convocatory">
                <h3><strong>{{ convocatory.process.name + '- ' + convocatory.name + ' /' }} Cepreunu / Postulantes</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-6">
                                <h5 class="card-title mb-0">Postulantes</h5>
                            </div>
                            <div class="col-md-6">
                                <div class="card-actions d-flex justify-content-end">
                                    <div class="d-inline-block">
                                        <select name="exam_place" id="exam_place" v-model="convocatory_index" class="form-select" @change="changeConvocatory()">
                                            <option v-for="(c, i) in convocatories" :value="i" :key="i">{{ c.process.name }} - {{ c.name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-hover table-sm" style="width:100%">
                                <thead>
                                    <tr class="text-center align-middle" style="vertical-align: middle;">
                                        <template  v-for="(h,i) in header" :key="i">
                                            <th rowspan="3" v-if="i === 0" style="width: 150px;">UNU</th>
                                            <th rowspan="3" v-if="i === 0" style="min-width: 500px;">CARRERA PROFESIONAL</th>
                                            <th :colspan="h.places.length + 1">
                                                {{ h.modality_name }}
                                            </th>
                                        </template>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <template v-for="(h, i) in header" :key="i">
                                            <th rowspan="2">VACANTES</th>
                                            <th :colspan="h.places.length">POSTULANTES</th>
                                        </template>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <template v-for="(h, i) in header" :key="i">
                                            <th v-for="(p,j) in h.places" :key="j">{{ p.place_name }}</th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <template v-for="(b, i) in body" :key="i">
                                        <tr v-for="(c, j) in b.careers" :key="j">
                                            <td :rowspan="b.careers.length" v-if="j === 0" class="text-center">{{ b.headquarter_name }}</td>
                                            <td class="text-start">{{ c.career_name }}</td>
                                            <template v-for="(m, k) in dataStudents(c.modalities)" :key="k">
                                                <td>{{ m.vacancy_total }}</td>
                                                <td v-for="(p, w) in m.places" :key="w">{{ p.applicant_count }}</td>
                                            </template>
                                        </tr>
                                    </template>

                                    <tr v-if="body.length != 0" >
                                        <template v-for="(h, i) in header" :key="i">
                                            <th colspan="2" v-if="i == 0">TOTAL</th>
                                            <th>{{ total[h.convocatory_modality_id].vacancy }}</th>
                                            <th v-for="p in h.places" :key="p">
                                                {{ total[h.convocatory_modality_id].place[p.convocatory_modality_place_id] }}
                                            </th>
                                        </template>
                                    </tr>
                                    
                                    <tr v-if="body.length == 0" class="text-center">
                                        <td colspan="14">No se encontraron registros</td>
                                    </tr>
                                </tbody>
                            </table>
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
    name: "CepreunuStatisticComponent",
    setup() {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const header = ref([]);
        const body = ref([]);
        const total = ref([]);
        const enrollments = ref([]);

        const convocatories = ref([]);
        const convocatory = ref(null);
        const convocatory_index = ref(null);
        const tableContainer = ref(null);

        const enrollment = ref({});

        const searchData = ref(null);
        const search_exam_place_id = ref("");

        const $loading = useLoading();
        const pagination = ref({
            current_page: null,
            last_page: null,
            path: null,
            from: null,
            to: null,
            total: null,
        });

        let thisModal = null;
        const formContainer = ref(null);

        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getConvocatories();
        });

        const dataStudents = (participants) => {
            let dataPart = header.value;
            let data = [];

            let dataPlace = {};
            participants.forEach(pa => {
                let plc = {};
                pa.places.forEach(p => {
                    plc[p.convocatory_modality_place_id] = {
                        applicant_count: p.applicant_count
                    };
                });

                dataPlace[pa.convocatory_modality_id] = {
                    convocatory_modality_id: pa.convocatory_modality_id,
                    modality_name: pa.modality_name,
                    vacancy_total: pa.vacancy_total,
                    places: plc,
                };
            });

            dataPart.forEach(dp => {
                
                let place = dataPlace[dp.convocatory_modality_id];
                
                let places = [];

                if(dp.convocatory_modality_id in dataPlace){
                    dp.places.forEach(p => {
                        if(p.convocatory_modality_place_id in place.places){
                            places.push({
                                applicant_count: place.places[p.convocatory_modality_place_id].applicant_count,
                            });
                        }else{
                            places.push({
                                applicant_count: 0,
                            });
                        }
                    });
                }else{
                    places.push({
                        applicant_count: 0,
                    });
                }

                data.push({
                    vacancy_total: place ? place.vacancy_total : 0,
                    modality_name: dp.modality_name,
                    places: places,
                });
            });

            return data;
        }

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

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getConvocatories = () => {
            axios.get("/cepreunu/convocatories")
                .then((response) => {
                    convocatories.value = response.data.convocatories;
                    if(convocatories.value.length){
                        convocatory_index.value = 0;
                        convocatory.value = convocatories.value[0];
                        getDataStatistics();
                    }
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const changeConvocatory = () => {
            convocatory.value = convocatories.value[convocatory_index.value];
            getDataStatistics();
        };

        const getDataStatistics = () => {
            axios.get("/cepreunu/statistics/" + convocatory.value.id + "/getApplicants")
                .then((response) => {
                    header.value = response.data.header;
                    body.value = response.data.body;
                    total.value = response.data.total;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        return {
            userPermissions,
            header,
            body,
            total,
            enrollments,
            enrollment,
            convocatories,
            convocatory,
            convocatory_index,
            search_exam_place_id,
            pagination,
            searchData,
            tableContainer,
            formContainer,
            dataStudents,
            changeConvocatory,
        };
    },
};
</script>
<style>
    .blue-table > thead > tr > th{
        color: #000;
        background-color: #AED6F1 !important;
        border: 1px solid #85C1E9 !important;
    }

    .blue-table > tbody > tr > td{
        border: 1px solid #D6EAF8 !important;
    }

    .green-table > thead > tr > th{
        color: #000;
        background-color: #45B39D !important;
        border: 1px solid #138D75 !important;
    }

    .green-table > tbody > tr > td{
        border: 1px solid #A2D9CE !important;
    }
</style>