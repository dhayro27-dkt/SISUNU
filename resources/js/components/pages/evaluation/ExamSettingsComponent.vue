<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>EVALUACIÓN</strong></h3>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="d-block col-md-3 col-xl-2">

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Configuración</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#modalities" role="tab" @click="changeMenu(1)">
                            Modalidades
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#petitioners" role="tab" @click="changeMenu(2)">
                            Peticionarios
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#vacants" role="tab" @click="changeMenu(3)">
                            Vacantes
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#places" role="tab" @click="changeMenu(4)">
                            Lugares de inscripción
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-9 col-xl-10">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="modalities" role="tabpanel">
                        
                    </div>
                    <div class="tab-pane fade" id="petitioners" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="vacants" role="tabpanel">
                    </div>
                    <div class="tab-pane fade" id="places" role="tabpanel">
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "ExamSettingsComponent",
    components: {
    },
    props: {
    },
    setup(props) {
        // const stateConfig = ref(false);
        const menu = ref(1);
        const modality = ref({
            cm_id: null,
            modality_id: null,
            name: null
        });

        const changeMenu = (m) => {
            menu.value = m;
        };

        return {
            modality,
            menu,
            changeMenu,
        };
    },
};
</script>


