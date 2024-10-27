<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{simulacrum.convocatory.process.name + ' - ' + simulacrum.convocatory.name + ' - ' + simulacrum.description }} ({{ dateFormat(simulacrum.exam_date, 'DD/MM/YYYY') }})</strong></h3>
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
                        <!-- <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#upload_final_evaluation" role="tab" @click="menu = 1">
                            Subir Evaluación Final
                        </a> -->
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="final_evaluation" role="tabpanel">
                        <simulacrum-evaluation-component :simulacrum_id="simulacrum.id" :state="simulacrum.state[1].culminated"  v-if="menu == 1"> </simulacrum-evaluation-component>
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
import SimulacrumEvaluationComponent from "./SimulacrumEvaluationComponent.vue";

export default {
    name: "ModalityManageComponent",
    components: {
        SimulacrumEvaluationComponent,
    },
    props: {
        simulacrum: Object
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


