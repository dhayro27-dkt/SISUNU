<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{convocatory.process.name + ' - ' + convocatory.name}} {{ stateConfig ? '/ ' + modality.name : ''}}</strong></h3>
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
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#queries" role="tab" @click="changeMenu(2)">
                            Mensaje de Consulta
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#certificates" role="tab" @click="changeMenu(3)">
                            Constancia de Ingreso
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#variable" role="tab" @click="changeMenu(4)">
                            Variables
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#petitioners" role="tab" @click="changeMenu(5)">
                            Peticionarios
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#vacants" role="tab" @click="changeMenu(6)">
                            Vacantes
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#places" role="tab" @click="changeMenu(7)">
                            Lugares de inscripción
                        </a>
                    </div>
                </div>
            </div>

            <div :class="{'col-md-9 col-xl-10': stateConfig, 'col-md-12': !stateConfig}">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="modalities" role="tabpanel">
                        <convocatory-modality-component :convocatory="convocatory" :modality="modality" @changeStateConfig="changeStateConfig" :stateConfig="stateConfig" v-if="menu == 1"> </convocatory-modality-component>
                    </div>
                    <div class="tab-pane fade" id="queries" role="tabpanel">
                        <message-component :modality="modality" v-if="menu == 2 && stateConfig"> </message-component>
                    </div>
                    <div class="tab-pane fade" id="certificates" role="tabpanel">
                        <convocatory-modality-certificate-component :modality="modality" v-if="menu == 3 && stateConfig"> </convocatory-modality-certificate-component>
                    </div>
                    <div class="tab-pane fade" id="variable" role="tabpanel">
                        <convocatory-modality-variable-component :modality="modality" v-if="menu == 4 && stateConfig"> </convocatory-modality-variable-component>
                    </div>
                    <div class="tab-pane fade" id="petitioners" role="tabpanel">
                        <convocatory-modality-petitioner-component :modality="modality" v-if="menu == 5 && stateConfig"> </convocatory-modality-petitioner-component>
                    </div>
                    <div class="tab-pane fade" id="vacants" role="tabpanel">
                        <convocatory-modality-vacancy-component :modality="modality" v-if="menu == 6 && stateConfig"> </convocatory-modality-vacancy-component>
                    </div>
                    <div class="tab-pane fade" id="places" role="tabpanel">
                        <convocatory-modality-place-component :cmId="modality.cm_id" v-if="menu == 7 && stateConfig"> </convocatory-modality-place-component>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import ConvocatoryModalityComponent from "./ConvocatoryModalityComponent.vue";
import ConvocatoryModalityPlaceComponent from "./ConvocatoryModalityPlaceComponent.vue";
import ConvocatoryModalityVacancyComponent from './ConvocatoryModalityVacancyComponent.vue';
import ConvocatoryModalityPetitionerComponent from './ConvocatoryModalityPetitionerComponent.vue';
import ConvocatoryModalityVariableComponent from './ConvocatoryModalityVariableComponent.vue';
import MessageComponent from "../queries/MessageComponent.vue";
import ConvocatoryModalityCertificateComponent from "./ConvocatoryModalityCertificateComponent.vue";

export default {
    name: "ConvocatorySettingsComponent",
    components: {
        ConvocatoryModalityComponent,
        ConvocatoryModalityPlaceComponent,
        ConvocatoryModalityVacancyComponent,
        ConvocatoryModalityPetitionerComponent,
        ConvocatoryModalityVariableComponent,
        ConvocatoryModalityCertificateComponent,
        MessageComponent
    },
    props: {
        convocatory: Object
    },
    setup(props) {
        const stateConfig = ref(false);
        const menu = ref(1);
        const modality = ref({
            cm_id: null,
            modality_id: null,
            process_id: props.convocatory.process.id,
            name: null
        });

        const changeMenu = (m) => {
            menu.value = m;
        };

        const changeStateConfig = (data) => {
            if(modality.value.cm_id == data.cm_id) {
                stateConfig.value = !stateConfig.value;
                modality.value.cm_id = null;
                modality.value.modality_id = null;
                modality.value.name = null;
            }else{
                stateConfig.value = true;
                modality.value.cm_id = data.cm_id;
                modality.value.modality_id = data.modality_id;
                modality.value.name = data.name;
            }
            // console.log(modality.value);
        }

        return {
            stateConfig,
            modality,
            menu,
            changeMenu,
            changeStateConfig,
        };
    },
};
</script>


