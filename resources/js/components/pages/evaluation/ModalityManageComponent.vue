<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{convocatory_modality.convocatory.process.name + ' - ' + convocatory_modality.convocatory.name + ' - ' + convocatory_modality.modality.name }} ({{ dateFormat(convocatory_modality.exam_date, 'DD/MM/YYYY') }})</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-xl-3">

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Configuración</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#final_evaluation" role="tab" @click="menu = 1">
                            Evaluación Final
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#factor" role="tab" @click="menu = 2">
                            Factor
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#vacancies" role="tab" @click="menu = 3">
                            Vacantes
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#automaticEnrollment" role="tab" @click="menu = 4" v-if="convocatory_modality.modality.automatic_registration">
                            Inscripción Automática
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#competences" role="tab" @click="menu = 5">
                            Evaluar competencias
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
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="final_evaluation" role="tabpanel">
                        <modality-evaluation-component :convocatory_modality_id="convocatory_modality.id" :state="convocatory_modality.state[1].culminated" v-if="menu == 1"> </modality-evaluation-component>
                    </div>
                    <div class="tab-pane fade show" id="factor" role="tabpanel">
                        <modality-factor-component :convocatory_modality_id="convocatory_modality.id" :state="convocatory_modality.state[1].culminated" v-if="menu == 2"> </modality-factor-component>
                    </div>
                    <div class="tab-pane fade show" id="vacancies" role="tabpanel">
                        <modality-vacancy-component :convocatory_modality_id="convocatory_modality.id" v-if="menu == 3"> </modality-vacancy-component>
                    </div>
                    <div class="tab-pane fade show" id="automaticEnrollment" role="tabpanel" v-if="convocatory_modality.modality.automatic_registration">
                        <modality-automatic-enrollment-component :convocatory_modality_id="convocatory_modality.id" :convocatory_id="convocatory_modality.convocatory_id" v-if="menu == 4"> </modality-automatic-enrollment-component>
                    </div>
                    <div class="tab-pane fade show" id="competences" role="tabpanel">
                        <modality-competence-component :convocatory_modality_id="convocatory_modality.id" :state="convocatory_modality.convocatory.process.state" :competence_model_id="convocatory_modality.convocatory.process.competence_model_id" v-if="menu == 5"> </modality-competence-component>
                    </div>
                    
                    <!-- <div class="tab-pane fade" id="pavilions" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="floors" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="classrooms" role="tabpanel">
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
import ModalityEvaluationComponent from "./ModalityEvaluationComponent.vue";
import ModalityFactorComponent from "./ModalityFactorComponent.vue";
import ModalityVacancyComponent from "./ModalityVacancyComponent.vue";
import ModalityAutomaticEnrollmentComponent from "./ModalityAutomaticEnrollmentComponent.vue";
import ModalityCompetenceComponent from "./ModalityCompetenceComponent.vue";

export default {
    name: "ModalityManageComponent",
    components: {
        ModalityEvaluationComponent,
        ModalityFactorComponent,
        ModalityVacancyComponent,
        ModalityAutomaticEnrollmentComponent,
        ModalityCompetenceComponent,
    },
    props: {
        convocatory_modality: Object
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


