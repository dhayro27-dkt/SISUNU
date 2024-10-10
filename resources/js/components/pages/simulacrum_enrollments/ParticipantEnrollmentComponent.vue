<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="tableContainer">
                    <form @submit.prevent="update()" v-if="userPermissions.includes('update_enrollments_postulants')">
                        <div class="card-header pb-0">
                            <h5 class="card-title mb-0">Inscripción</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="mt-3 col-md-6">
                                    <label class="form-label" for="exam_code">Código de examen <span style="font-style: italic">(8 digitos)</span></label>
                                    <input type="text" v-model="data.exam_code" class="form-control" id="exam_code" :class="{ 'is-invalid': errors.exam_code }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_code">
                                        {{ errors.exam_code[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-6">
                                    <label class="form-label" for="simulacrum_place_id">Lugar de Examen</label>
                                    <select class="form-select" id="simulacrum_place_id" v-model="data.simulacrum_place_id" :class="{ 'is-invalid': errors.simulacrum_place_id }">
                                        <template v-for="(p, i) in places" :key="i">
                                            <option :value="p.id">{{ p.exam_place.name }}</option>
                                        </template>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.simulacrum_place_id">
                                        {{ errors.simulacrum_place_id[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">Modificar</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-12" v-if="userPermissions.includes('update_careers_postulants')">
                <ParticipantChangeCareerComponent v-if="showCareer" 
                    :convocatory="convocatory"
                    :enrollment_id="enrollment_id"
                    :convocatory_modality_id="data.convocatory_modality_id"
                ></ParticipantChangeCareerComponent>
                <div class="col-md-12" v-else>
                    <div class="card">
                        <div class="card-header pb-0">
                            <h5 class="card-title mb-0">Carrera Profesional</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-center">
                                <div class="spinner-border text-primary me-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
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
import ParticipantChangeCareerComponent from "./ParticipantChangeCareerComponent.vue";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "ParticipantEnrollmentComponent",
    components: {
        ParticipantChangeCareerComponent
    },
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const places = ref([]);

        const data = ref({});

        const tableContainer = ref(null);

        const $loading = useLoading();
        const errors = ref({});
        const showCareer = ref(false);

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            userPermissions.value = await fetchUserPermissions();
            await getData();
            await getPlaces();
            loader.hide();
        });

        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "dots",
                color: "#4965F1",
                container: fullpage ? null : container,
                height: 50,
                width: 50,
                canCancel: false,
            });
        };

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

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getPlaces = async () => {
            await axios.get("/opening/convocatories/simulacrums/" + data.value.simulacrum_id + "/places/alldata")
            .then((response) => {
                places.value = response.data;
            }).catch((error) => {
                console.log(error);
            });
        }

        const update = () => {
            let enrollment = data.value;

            const loader = loading(false, tableContainer.value);

            errors.value = {};
            
            axios.post("/enrollments/participants/update-enrollment", enrollment)
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else if(error.response.status == 500){
                        console.log(error);
                        Swal.fire({
                            icon: 'error',
                            text: error.response.data.message,
                        })
                    }else notyfError();

                    loader.hide();
                });
        };

        const getData = async () => {
            showCareer.value = false;
            await axios
                .get("/enrollments/participants/" + props.enrollment_id + "/show-enrollment")
                .then((response) => {
                    data.value = response.data;
                    showCareer.value = true;
                }).catch((error) => {
                    notyfError();
                });
        };

        return {
            userPermissions,
            data,
            places,
            errors,
            tableContainer,
            showCareer,
            update
        };
    },
};
</script>
