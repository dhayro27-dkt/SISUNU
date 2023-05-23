<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h4><strong>PROCESO {{ convocatory.fullname }} / INSCRIPCIÓN</strong></h4>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="col-md-12 col-xl-3">
                <div class="card order-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Modificación</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#person" role="tab" @click="menu = 1">
                            Datos del postulante
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#deposits" role="tab" @click="menu = 2">
                            Pagos del postulante
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#enrollment" role="tab" @click="menu = 3">
                            Datos de la inscripción
                        </a>
                    </div>
                </div>
                <div class="order-1 d-grid">
                    <a class="btn btn-outline-primary mb-3" href="/enrollments/postulants">
                        <i class="far fa-fw fa-hand-point-left"></i>
                        Regresar
                    </a>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="person" role="tabpanel">
                        <PostulantPersonComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 1"></PostulantPersonComponent>
                    </div>
                    <div class="tab-pane fade show" id="deposits" role="tabpanel">
                        <PostulantDepositsComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 2"></PostulantDepositsComponent>
                    </div>
                    <div class="tab-pane fade" id="enrollment" role="tabpanel">
                        <PostulantEnrollmentComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 3"></PostulantEnrollmentComponent>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import PostulantPersonComponent from "./PostulantPersonComponent.vue";
import PostulantDepositsComponent from "./PostulantDepositsComponent.vue";
import PostulantEnrollmentComponent from "./PostulantEnrollmentComponent.vue";

export default {
    name: "PostulantComponent",
    components: {
    PostulantPersonComponent,
    PostulantDepositsComponent,
    PostulantEnrollmentComponent
},
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const menu = ref(1);

        onMounted(() => {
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