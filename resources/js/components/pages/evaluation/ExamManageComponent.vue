<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{exam.convocatory.process.name + ' - ' + exam.convocatory.name + ' - ' + exam.exam_place.name }} ({{ dateFormat(exam.exam_date, 'DD/MM/YYYY') }})</strong></h3>
                <h4><strong>{{ exam.description }}</strong></h4>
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
                            Ubicación de aulas
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#distribution_questions" role="tab" @click="menu = 2">
                            Estructura del examen
                        </a>
                        <!-- <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#pavilions" role="tab" @click="menu = 3">
                            Pabellones
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#floors" role="tab" @click="menu = 4">
                            Pisos
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#classrooms" role="tab" @click="menu = 5">
                            Aulas
                        </a> -->
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#opticSheet" role="tab" @click="menu = 6">
                            Fichas ópticas
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#excludeApplicants" role="tab" @click="menu = 7">
                            Postulantes retirados
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#wrongQuestions" role="tab" @click="menu = 8">
                            Preguntas incorrectas
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#evaluationExam" role="tab" @click="menu = 9">
                            Evaluar Examen
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#evaluationEnrollments" role="tab" @click="menu = 10">
                            Postulantes Evaluados
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="classroom_location" role="tabpanel">
                        <exam-classroom-location-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 1"> </exam-classroom-location-component>
                    </div>
                    <div class="tab-pane fade" id="distribution_questions" role="tabpanel">
                        <exam-area-course-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 2"></exam-area-course-component>
                    </div>
                    <!-- <div class="tab-pane fade" id="pavilions" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="floors" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="classrooms" role="tabpanel">
                    </div> -->
                    <div class="tab-pane fade" id="opticSheet" role="tabpanel">
                        <exam-optic-sheet-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 6"></exam-optic-sheet-component>
                    </div>
                    <div class="tab-pane fade" id="excludeApplicants" role="tabpanel">
                        <exclude-applicant-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 7"></exclude-applicant-component>
                    </div>
                    <div class="tab-pane fade" id="wrongQuestions" role="tabpanel">
                        <wrong-question-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 8"></wrong-question-component>
                    </div>
                    <div class="tab-pane fade" id="evaluationExam" role="tabpanel">
                        <exam-evaluation-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 9"></exam-evaluation-component>
                    </div>
                    <div class="tab-pane fade" id="evaluationEnrollments" role="tabpanel">
                        <evaluation-enrollment-component :state="exam.state_attendance" :exam_id="exam.id" v-if="menu == 10"></evaluation-enrollment-component>
                    </div>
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
import ExamAreaCourseComponent from './ExamAreaCourseComponent.vue';
import ExamOpticSheetComponent from './ExamOpticSheetComponent.vue';
import ExamEvaluationComponent from "./ExamEvaluationComponent.vue";
import ExcludeApplicantComponent from "./ExcludeApplicantComponent.vue";
import WrongQuestionComponent from "./WrongQuestionComponent.vue";
import EvaluationEnrollmentComponent from "./EvaluationEnrollmentComponent.vue";

export default {
    name: "ExamManageComponent",
    components: {
        ExamClassroomLocationComponent,
        ExamAreaCourseComponent,
        ExamOpticSheetComponent,
        ExamEvaluationComponent,
        ExcludeApplicantComponent,
        WrongQuestionComponent,
        EvaluationEnrollmentComponent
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


