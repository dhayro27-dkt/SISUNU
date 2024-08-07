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
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 1}" data-bs-toggle="list" href="#person" role="tab" @click="menu = 1" v-if="userPermissions.includes('update_postulants')">
                            Datos del postulante
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 2}" data-bs-toggle="list" href="#deposits" role="tab" @click="menu = 2" v-if="userPermissions.includes('view_deposits_postulants')">
                            Pagos del postulante
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 3}" data-bs-toggle="list" href="#enrollment" role="tab" @click="menu = 3" v-if="!state && (userPermissions.includes('update_enrollments_postulants') || userPermissions.includes('update_careers_postulants'))">
                            Datos de la inscripción
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 4}" data-bs-toggle="list" href="#document" role="tab" @click="menu = 4">
                            Documentos
                        </a>
                    </div>
                </div>
                <div class="order-1">
                    <div class="d-grid" v-if="userPermissions.includes('renounce_postulants') && !state">
                        <a class="btn btn-danger mb-3" href="#" @click.prevent="showModalRenounce()">
                            <i class="far fa-fw fa-handshake"></i>
                            Renunciar
                        </a>
                    </div>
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
                    <div class="tab-pane fade" :class="{'show active': menu == 1}" id="person" role="tabpanel" v-if="userPermissions.includes('update_postulants')">
                        <PostulantPersonComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 1"></PostulantPersonComponent>
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 2}" id="deposits" role="tabpanel" v-if="userPermissions.includes('view_deposits_postulants')">
                        <PostulantDepositsComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 2"></PostulantDepositsComponent>
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 3}" id="enrollment" role="tabpanel" v-if="userPermissions.includes('update_enrollments_postulants') || userPermissions.includes('update_careers_postulants')">
                        <PostulantEnrollmentComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 3"></PostulantEnrollmentComponent>
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 4}" id="document" role="tabpanel">
                        <PostulantDocumentComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 4"></PostulantDocumentComponent>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="enrollmentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"  aria-labelledby="enrollmentModalLabel" aria-hidden="true" ref="verifyEnrollmentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="storeRenounce()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentModalLabel"><strong>RENUNCIAR</strong></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label">Documento de renuncia</label>
                                    <input type="file" @change="fileChanged" class="form-control" id="file" accept="application/pdf" :class="{ 'is-invalid': errors.file_renounce }"/>
                                    <div class="invalid-feedback" v-if="errors.file_renounce">
                                        {{ errors.file_renounce[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Confirmar</button>
                        </div>
                    </form>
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
import PostulantDocumentComponent from "./PostulantDocumentComponent.vue";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "PostulantSettingEditComponent",
    components: {
        PostulantPersonComponent,
        PostulantDepositsComponent,
        PostulantEnrollmentComponent,
        PostulantDocumentComponent
    },
    props: {
        convocatory: Object,
        enrollment_id: Number,
        state: Boolean
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const file_renounce = ref(null);

        const menu = ref(1);

        const errors = ref([]);

        let thisModal = null;
        const verifyEnrollmentModal = ref(null);

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            if(userPermissions.value.includes('update_postulants')) menu.value = 1;
            else if(userPermissions.value.includes('view_deposits_postulants')) menu.value = 2;
            else menu.value = 3;

            thisModal = new Modal(verifyEnrollmentModal.value);
        });

        const notyfSuccess = (text) => {
            notyf.success({
                message: text,
                position: {
                    x: "right",
                    y: "top",
                },
                type: "success",
            });
        }

        const notyfError = (msg = "Sucedió un error...") => {
            notyf.error({
                message: msg,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const fileChanged = (e) => {
            file_renounce.value = e.target.files[0];
        };

        const showModalRenounce = () => {
            thisModal.show();
        }

        const storeRenounce = () => {
            let data = {
                enrollment_id: props.enrollment_id,
                file_renounce: file_renounce.value
            };

            axios.post("/enrollments/postulants/renounce", data, {headers : {'content-type': 'multipart/form-data'}})
                .then((response) => {
                    notyfSuccess(response.data.message);
                    thisModal.hide();
                    window.location.href = "/enrollments/postulants";
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                });
        }
        
        return {
            menu,
            errors,
            userPermissions,
            verifyEnrollmentModal,
            showModalRenounce,
            fileChanged,
            storeRenounce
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