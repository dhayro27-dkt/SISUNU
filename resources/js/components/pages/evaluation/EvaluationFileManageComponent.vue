<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{evaluation_file.convocatory.process.name + ' - ' + evaluation_file.convocatory.name }}</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-xl-3">

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Modalidades</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action" 
                            v-for="(m, i) in evaluation_file.evaluation_file_modalities" :key="i"
                            :class="{'active': menu === m.convocatory_modality_id}"
                            data-bs-toggle="list"
                            :href="'#modality' + m.convocatory_modality_id"
                            role="tab"
                            @click="menu = m.convocatory_modality_id"
                        >
                            {{ m.convocatory_modality.modality.abbreviature }}
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade" 
                        :class="{'show active': menu === m.convocatory_modality_id}" 
                        :id="'modality' + m.convocatory_modality_id" 
                        role="tabpanel" 
                        v-for="(m, i) in evaluation_file.evaluation_file_modalities" 
                        :key="i"
                    >
                        <evaluation-file-scores-component 
                            :cm_id="m.convocatory_modality_id" 
                            :ef_id="evaluation_file.id" 
                            :efm_id="m.id"
                            :state="m.state_evaluation"
                            :state_ef="evaluation_file.state"
                            v-if="menu == m.convocatory_modality_id"
                        > </evaluation-file-scores-component>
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
import EvaluationFileScoresComponent from './EvaluationFileScoresComponent.vue';

export default {
    name: "ExamManageComponent",
    components: {
        EvaluationFileScoresComponent,
    },
    props: {
        evaluation_file: Object
    },
    setup(props) {
        const stateConfig = ref(false);
        const menu = ref(null);
        
        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        onMounted(async () => {
            menu.value = props.evaluation_file.evaluation_file_modalities[0].convocatory_modality_id;
            console.log(menu.value);
        });

        return {
            stateConfig,
            menu,
            dateFormat,
        };
    },
};
</script>


