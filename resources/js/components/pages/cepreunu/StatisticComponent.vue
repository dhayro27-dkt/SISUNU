<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{ convocatory.process.name + '- ' + convocatory.name + ' /' }} Cepreunu / Postulantes</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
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

        <!-- Modal -->
        <div class="modal fade" id="enrollmentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"  aria-labelledby="enrollmentModalLabel" aria-hidden="true" ref="verifyEnrollmentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="confirmEnrollmentStore()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentModalLabel"><strong>PRE-INSCRIPCIÓN DEL POSTULANTE</strong></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Documento de Identidad: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.identification_document }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Nombre Completo: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.fullname }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Contacto: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.contact }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Año de egreso (I.E.): </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.graduation_year }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Postula por su: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.studied_university_value }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Modalidad de Admisión: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.modality }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Carrera Profesional: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.career }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Lugar de Examen: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.exam_place }} </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Confirmar</button>
                        </div>
                    </form>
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
    props: {
        convocatory: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const header = ref([]);
        const body = ref([]);
        const total = ref([]);

        const enrollments = ref([]);
        const exam_places = ref([]);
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
        const verifyEnrollmentModal = ref(null);
        const formContainer = ref(null);

        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getDataStatistics();
            thisModal = new Modal(verifyEnrollmentModal.value);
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

        const confirmEnrollment = (e) => {
            enrollment.value = e;
            thisModal.show();
        };

        const getDataStatistics = () => {
            axios.get("/cepreunu/statistics/" + props.convocatory.id + "/getApplicants")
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
            exam_places,
            search_exam_place_id,
            pagination,
            searchData,
            tableContainer,
            verifyEnrollmentModal,
            formContainer,
            dataStudents,
            confirmEnrollment,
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