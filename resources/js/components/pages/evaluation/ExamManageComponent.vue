<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{exam.convocatory.process.name + ' - ' + exam.convocatory.name + ' - ' + exam.exam_place.name }} ({{ dateFormat(exam.exam_date, 'DD/MM/YYYY') }})</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-xl-3">

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Configuración</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#classroom_location" role="tab" @click="menu = 1">
                            ubicación de aulas
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#postulants" role="tab" @click="menu = 2">
                            Postulantes
                        </a>
                        <!-- <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#pavilions" role="tab" @click="menu = 2">
                            Pabellones
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#floors" role="tab" @click="menu = 3">
                            Pisos
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#classrooms" role="tab" @click="menu = 4">
                            Aulas
                        </a> -->
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#opticSheet" role="tab" @click="menu = 5">
                            Fichas ópticas
                        </a>
                        <!-- <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#hojaIdent" role="tab" @click="menu = 5">
                            Hojas de Identificación
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#hojaResp" role="tab" @click="menu = 6">
                            Hojas de Respuestas
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#claves" role="tab" @click="menu = 7">
                            Claves
                        </a> -->
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="classroom_location" role="tabpanel">
                        <exam-classroom-location-component :exam_id="exam.id" v-if="menu == 1"> </exam-classroom-location-component>
                    </div>
                    <div class="tab-pane fade" id="postulants" role="tabpanel">

                    </div>
                    <!-- <div class="tab-pane fade" id="pavilions" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="floors" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="classrooms" role="tabpanel">
                    </div> -->
                    <div class="tab-pane fade" id="opticSheet" role="tabpanel">
                        <exam-optic-sheet-component :exam_id="exam.id" v-if="menu == 5"></exam-optic-sheet-component>
                    </div>
                    <!-- <div class="tab-pane fade" id="hojaIdent" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="hojaResp" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="claves" role="tabpanel">
                    </div> -->
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import moment from 'moment';
import ExamClassroomLocationComponent from './ExamClassroomLocationComponent.vue';
import ExamOpticSheetComponent from './ExamOpticSheetComponent.vue'

export default {
    name: "ExamManageComponent",
    components: {
        ExamClassroomLocationComponent,
        ExamOpticSheetComponent,
    },
    props: {
        exam: Object
    },
    setup(props) {
        const stateConfig = ref(false);
        const menu = ref(1);

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        return {
            stateConfig,
            menu,
            dateFormat,
        };
    },
};
</script>


