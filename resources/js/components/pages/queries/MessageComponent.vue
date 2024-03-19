<template>
    <div>
        <div class="row">
            <div class="col-md-12 col-xl-3">
                <div class="card order-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Mensajes</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 1}" data-bs-toggle="list" href="#successful_enrollment" role="tab" @click="menu = 1">
                            Inscripción exitosa
                        </a>
                        <!-- <a class="list-group-item list-group-item-action" :class="{'active': menu == 2}" data-bs-toggle="list" href="#observation_enrollment" role="tab" @click="menu = 2">
                            Inscripción observada
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 3}" data-bs-toggle="list" href="#classroom_location" role="tab" @click="menu = 3">
                            Ubicación de aula
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 3}" data-bs-toggle="list" href="#final_score" role="tab" @click="menu = 3">
                            Resultado final
                        </a> -->
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade" :class="{'show active': menu == 1}" id="successful_enrollment" role="tabpanel" v-if="userPermissions.includes('update_postulants')">
                        <Successful-enrollment-component :modality_id="modality.modality_id" :modality="modality" :type="'successful'"></Successful-enrollment-component>
                    </div>
                    <!-- <div class="tab-pane fade" :class="{'show active': menu == 2}" id="observation_enrollment" role="tabpanel" v-if="userPermissions.includes('view_deposits_postulants')">
                        
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 3}" id="classroom_location" role="tabpanel" v-if="userPermissions.includes('update_enrollments_postulants') || userPermissions.includes('update_careers_postulants')">
                        
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 4}" id="final_score" role="tabpanel" v-if="userPermissions.includes('update_enrollments_postulants') || userPermissions.includes('update_careers_postulants')">
                        
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>

import SuccessfulEnrollmentComponent from './messages/SuccessfulEnrollmentComponent.vue'
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "PostulantComponent",
    components: {
        SuccessfulEnrollmentComponent,
    },
    props: {
        modality: Object,
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const menu = ref(1);

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            menu.value = 1;
        });

        
        return {
            menu,
            userPermissions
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