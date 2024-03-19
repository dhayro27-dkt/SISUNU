<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{convocatory.process.name + ' - ' + convocatory.name}} / SIMULACRO DE ADMISIÓN</strong></h3>
            </div>
        </div>

        <div class="row">
            <div :class="{'d-block col-md-3 col-xl-2': stateConfig, 'd-none': !stateConfig}">

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Configuración</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#modalities" role="tab" @click="changeMenu(1)">
                            Modalidades
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#variables" role="tab" @click="changeMenu(2)">
                            Variables
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#places" role="tab" @click="changeMenu(3)">
                            Lugares de inscripción
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#requirements" role="tab" @click="changeMenu(4)">
                            Requisitos
                        </a>
                    </div>
                </div>
            </div>

            <div :class="{'col-md-9 col-xl-10': stateConfig, 'col-md-12': !stateConfig}">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="modalities" role="tabpanel">
                        <convocatory-simulacrum-component :convocatory="convocatory" :simulacrum="simulacrum" @changeStateConfig="changeStateConfig" :stateConfig="stateConfig" v-if="menu == 1"> </convocatory-simulacrum-component>
                    </div>
                    <div class="tab-pane fade" id="variables" role="tabpanel">
                        <convocatory-simulacrum-variable-component :simulacrum="simulacrum" :simulacrum_id="simulacrum.id" v-if="menu == 2 && stateConfig"> </convocatory-simulacrum-variable-component>
                    </div>
                    <div class="tab-pane fade" id="places" role="tabpanel">
                        <convocatory-simulacrum-place-component :simulacrum="simulacrum" :simulacrum_id="simulacrum.id" v-if="menu == 3 && stateConfig"> </convocatory-simulacrum-place-component>
                    </div>
                    <div class="tab-pane fade" id="requirements" role="tabpanel">
                        <convocatory-simulacrum-requirement-component :simulacrum="simulacrum" :simulacrum_id="simulacrum.id" v-if="menu == 4 && stateConfig"> </convocatory-simulacrum-requirement-component>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import ConvocatorySimulacrumComponent from "./ConvocatorySimulacrumComponent.vue";
import ConvocatorySimulacrumPlaceComponent from "./ConvocatorySimulacrumPlaceComponent.vue";
import ConvocatorySimulacrumRequirementComponent from "./ConvocatorySimulacrumRequirementComponent.vue";
import ConvocatorySimulacrumVariableComponent from "./ConvocatorySimulacrumVariableComponent.vue";

export default {
    name: "ConvocatorySettingsComponent",
    components: {
        ConvocatorySimulacrumComponent,
        ConvocatorySimulacrumPlaceComponent,
        ConvocatorySimulacrumRequirementComponent,
        ConvocatorySimulacrumVariableComponent,
    },
    props: {
        convocatory: Object
    },
    setup(props) {
        const stateConfig = ref(false);
        const menu = ref(1);
        const simulacrum = ref({
            id: null,
            process_id: props.convocatory.process.id,
            description: null
        });

        const changeMenu = (m) => {
            menu.value = m;
        };

        const changeStateConfig = (data) => {
            if(simulacrum.value.id == data.id) {
                stateConfig.value = !stateConfig.value;
                simulacrum.value.id = null;
                simulacrum.value.description = null;
                simulacrum.value.state = null;
            }else{
                stateConfig.value = true;
                simulacrum.value.id = data.id;
                simulacrum.value.description = data.description;
                simulacrum.value.state = data.state[1].culminated;
            }
            // console.log(simulacrum.value);
        }

        return {
            stateConfig,
            simulacrum,
            menu,
            changeMenu,
            changeStateConfig,
        };
    },
};
</script>


