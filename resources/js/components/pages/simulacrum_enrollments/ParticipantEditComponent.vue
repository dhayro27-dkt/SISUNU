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
                            Datos del participante
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 2}" data-bs-toggle="list" href="#deposits" role="tab" @click="menu = 2" v-if="convocatory.state">
                            Pagos del participante
                        </a>
                        <a class="list-group-item list-group-item-action" :class="{'active': menu == 3}" data-bs-toggle="list" href="#enrollment" role="tab" @click="menu = 3" v-if="convocatory.state">
                            Datos de la inscripción
                        </a>
                    </div>
                </div>
                <div class="order-1 d-grid">
                    <div class="d-grid" v-if="userPermissions.includes('renounce_postulants') && convocatory.state">
                        <a class="btn btn-danger mb-3" href="#" @click.prevent="storeRenounce()"><!--showModalRenounce-->
                            <i class="far fa-fw fa-handshake"></i>
                            Renunciar
                        </a>
                    </div>
                    <div class="d-grid mt-5">
                        <a class="btn btn-outline-primary mb-3" href="/enrollments/participants">
                            <i class="far fa-fw fa-hand-point-left"></i>
                            Regresar
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade" :class="{'show active': menu == 1}" id="person" role="tabpanel">
                        <ParticipantPersonComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 1"></ParticipantPersonComponent>
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 2}" id="deposits" role="tabpanel" v-if="convocatory.state">
                        <ParticipantDepositsComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 2"></ParticipantDepositsComponent>
                    </div>
                    <div class="tab-pane fade" :class="{'show active': menu == 3}" id="enrollment" role="tabpanel" v-if="convocatory.state">
                        <ParticipantEnrollmentComponent :convocatory="convocatory" :enrollment_id="enrollment_id" v-if="menu == 3"></ParticipantEnrollmentComponent>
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
import ParticipantPersonComponent from "./ParticipantPersonComponent.vue";
import ParticipantDepositsComponent from "./ParticipantDepositsComponent.vue";
import ParticipantEnrollmentComponent from "./ParticipantEnrollmentComponent.vue";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "ParticipantEditComponent",
    components: {
        ParticipantPersonComponent,
        ParticipantDepositsComponent,
        ParticipantEnrollmentComponent
    },
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const menu = ref(1);

        const file_renounce = ref(null);

        const errors = ref([]);

        let thisModal = null;
        const verifyEnrollmentModal = ref(null);

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            menu.value = 1;
            thisModal = new Modal(verifyEnrollmentModal.value);
        });

        const fileChanged = (e) => {
            file_renounce.value = e.target.files[0];
        };

        const showModalRenounce = () => {
            thisModal.show();
        }

        const storeRenounce = () => {
            // let data = {
            //     enrollment_id: props.enrollment_id,
            //     file_renounce: file_renounce.value
            // };

            // axios.post("/enrollments/participants/renounce", data, {headers : {'content-type': 'multipart/form-data'}})
            //     .then((response) => {
            //         notyfSuccess(response.data.message);
            //         thisModal.hide();
            //         window.location.href = "/enrollments/participants";
            //     })
            //     .catch((error) => {
            //         if (error.response.status === 422) errors.value = error.response.data.errors;
            //         else notyfError();
            //     });

            Swal.fire({
                icon: "warning",
                title: "Seguro que desea renunciar?",
                text: "Ingresa el motivo de la renuncia",
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                showLoaderOnConfirm: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Confirmar",
                reverseButtons: true,
                preConfirm: (reason) => {
                    
                    let data = {
                        reason: reason,
                        enrollment_id: props.enrollment_id,
                    }

                    return axios.post(`/enrollments/participants/renounce`, data)
                    .then(response => {
                        if (!response.data.ok) {
                            throw new Error(response.statusText)
                        }
                        return response.data;
                    })
                    .catch(error => {
                        if(error.response.status == 400){
                            Swal.showValidationMessage(
                            `Ingresa un motivo para continuar`);
                        }else{
                            Swal.showValidationMessage(
                            `Sucedió un error`);
                        }
                    })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                console.log("result: " + result);
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'La renuncia se realizó correctamente.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    window.location.href = "/enrollments/participants";
                }
            })
        }
        
        return {
            menu,
            userPermissions,
            verifyEnrollmentModal,
            showModalRenounce,
            fileChanged,
            storeRenounce,
            errors,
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