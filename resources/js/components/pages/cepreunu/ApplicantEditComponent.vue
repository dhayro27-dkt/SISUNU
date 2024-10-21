<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h4><strong>PROCESO {{ convocatory.fullname }} / INSCRIPCIÓN</strong></h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-xl-3">
                <div class="card order-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Modificación</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 1}" data-bs-toggle="list" href="#person" role="tab" @click="menu = 1">
                            Datos del postulante
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 2}" data-bs-toggle="list" href="#enrollment" role="tab" @click="menu = 2">
                            Datos de la inscripción
                        </a>
                    </div>
                </div>
                <div class="order-1">
                    <div class="d-grid mt-5">
                        <a class="btn btn-outline-primary mb-3" href="/enrollments/postulants">
                            <i class="far fa-fw fa-hand-point-left"></i>
                            Regresar
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade" :class="{'show active': menu == 1}" id="person" role="tabpanel">
                        <ApplicantPersonComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 1"></ApplicantPersonComponent>
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 2}" id="enrollment" role="tabpanel">
                        <ApplicantEnrollmentComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 2"></ApplicantEnrollmentComponent>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

import { ref, onMounted } from "vue";
import ApplicantPersonComponent from "./ApplicantPersonComponent.vue";
import ApplicantEnrollmentComponent from "./ApplicantEnrollmentComponent.vue";

export default {
    name: "ApplicantSettingEditComponent",
    components: {
        ApplicantPersonComponent,
        ApplicantEnrollmentComponent,
    },
    props: {
        convocatory: Object,
        enrollment_id: Number,
        state: Number
    },
    setup() {
        const menu = ref(1);

        onMounted(async () => {
            menu.value = 1;
        });
        
        return {
            menu,
        };
    },
};
</script>

<style scoped>
    .btn-outline-primary:hover{
        background-color: #F5F6FA;
        color: #3B7DDD;
    }

    .btn-outline-primary:hover:not(:disabled):not(.disabled), .btn-outline-primary.hover:not(:disabled):not(.disabled){
        color: #3B7DDD;
        opacity: .6;
    }
</style>