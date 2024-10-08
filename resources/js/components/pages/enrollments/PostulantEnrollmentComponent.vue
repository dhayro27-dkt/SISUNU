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
                                <div class="mt-3 col-md-12">
                                    <label class="form-label" for="exam_code">Código de examen <span style="font-style: italic">(8 digitos)</span></label>
                                    <input type="text" v-model="data.exam_code" class="form-control" id="exam_code" :class="{ 'is-invalid': errors.exam_code }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_code">
                                        {{ errors.exam_code[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="modality_id">Modalidad</label>
                                    <select class="form-select" v-model="data.modality_id" :class="{ 'is-invalid': errors.modality_id }" @change="getPaymentTypesAndPlaces(1)"> <!--@change="getPaymentTypesAndPlaces(1)"-->
                                        <option v-for="(m, i) in modalities" :key="i" :value="m.m_id">{{ m.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.modality_id">
                                        {{ errors.modality_id[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="payment_type_id">Tipo de pago</label>
                                    <select class="form-select" v-model="data.payment_type_id" :class="{ 'is-invalid': errors.payment_type_id }">
                                        <option v-for="(p, i) in payment_types" :key="i" :value="p.pt_id">{{ p.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.payment_type_id">
                                        {{ errors.payment_type_id[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="convocatory_modality_place_id">Lugar de Examen</label>
                                    <select class="form-select" v-model="data.convocatory_modality_place_id" :class="{ 'is-invalid': errors.convocatory_modality_place_id }" @change="changeConvocatoryModality()">
                                        <template v-for="(p, i) in places" :key="i">
                                            <optgroup :label="'Lugar de Inscripción: ' + p.p_name">
                                                <option :value="p.cmp_id">{{ p.p_exam_name }}</option>
                                            </optgroup>
                                        </template>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.convocatory_modality_place_id">
                                        {{ errors.convocatory_modality_place_id[0] }}
                                    </div>
                                </div>
                            </div>
                            <div class="row" v-if="data.university_origin == 1">
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="university_type">Tipo de universidad</label>
                                    <select class="form-select" v-model="data.university_type" :class="{ 'is-invalid': errors.university_type }">
                                        <option value="NACIONAL">NACIONAL</option>
                                        <option value="PARTICULAR">PARTICULAR</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.university_type">
                                        {{ errors.university_type[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="cycle">Ciclo Académico</label>
                                    <select class="form-select" v-model="data.cycle" :class="{ 'is-invalid': errors.cycle }">
                                        <option value="I">I</option>
                                        <option value="II">II</option>
                                        <option value="III">III</option>
                                        <option value="IV">IV</option>
                                        <option value="V">V</option>
                                        <option value="VI">VI</option>
                                        <option value="VII">VII</option>
                                        <option value="VIII">VIII</option>
                                        <option value="IX">IX</option>
                                        <option value="X">X</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.cycle">
                                        {{ errors.cycle[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="university">Universidad de procedencia</label>
                                    <input type="text" v-model="data.university" class="form-control" id="university" :class="{ 'is-invalid': errors.university }"/>
                                    <div class="invalid-feedback" v-if="errors.university">
                                        {{ errors.university[0] }}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="preparation">Preparación</label>
                                    <select class="form-select" v-model="data.preparation" :class="{ 'is-invalid': errors.preparation }">
                                        <option value="PROFESOR PARTICULAR">PROFESOR PARTICULAR</option>
                                        <option value="ACADEMIA">ACADEMIA</option>
                                        <option value="CEPREUNU">CEPREUNU</option>
                                        <option value="AUTODIDACTA">AUTODIDACTA</option>
                                        <option value="OTROS">OTROS</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.preparation">
                                        {{ errors.preparation[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="studied_university">Postula por su:</label>
                                    <select class="form-select" v-model="data.studied_university" :class="{ 'is-invalid': errors.studied_university }">
                                        <option value="1">PRIMERA CARRERA UNIVERSITARIA</option>
                                        <option value="2">SEGUNDA CARRERA UNIVERSITARIA</option>
                                        <option value="3">TERCERA CARRERA UNIVERSITARIA</option>
                                        <option value="4">CUARTA CARRERA UNIVERSITARIA</option>
                                        <option value="5">QUINTA CARRERA UNIVERSITARIA</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.studied_university">
                                        {{ errors.studied_university[0] }}
                                    </div>
                                </div>
                                <div class="mt-3 col-md-4">
                                    <label class="form-label" for="description">Descripción</label>
                                    <input type="text" v-model="data.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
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
                <PostulantChangeCareerComponent v-if="showCareer" 
                    :convocatory="convocatory"
                    :enrollment_id="enrollment_id"
                    :convocatory_modality_id="data.convocatory_modality_id"
                ></PostulantChangeCareerComponent>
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
import PostulantChangeCareerComponent from "./PostulantChangeCareerComponent.vue";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "PostulantEnrollmentComponent",
    components: {
        PostulantChangeCareerComponent
    },
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const modalities = ref([]);
        const payment_types = ref([]);
        const places = ref([]);

        const data = ref({
            modality_id: null,
            university_origin: 0,
            cycle: null,
            university_type: null,
            university: null,
            convocatory_modality_id: null,
            payment_type_id: null,
            convocatory_modality_place_id: null,
            preparation: null,
            studied_university: null,
            description: null,
            headquarter_id: null,
            convocatory_modality_vacancy_id: null
        });

        const tableContainer = ref(null);

        const $loading = useLoading();
        const errors = ref({});
        const showCareer = ref(false);

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            userPermissions.value = await fetchUserPermissions();
            await getModalities();
            await getData();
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

        const getModalities = async () => {
            await axios.get("/opening/convocatories/" + props.convocatory.id + "/getmodalities")
                .then((response) => {
                    modalities.value = Object.values(response.data);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getPaymentTypesAndPlaces = async (bool = 0) => {
            if(bool) {
                data.value.payment_type_id = null;
                data.value.convocatory_modality_place_id = null;
                data.value.headquarter_id = null;
                data.value.convocatory_modality_vacancy_id = null;
            }
            
            let m_id = data.value.modality_id;
            let modality = modalities.value.find((m) => m.m_id === m_id);
            
            data.value.university_origin = modality.university_origin;
            payment_types.value = modality.payment_types;
            places.value = modality.places;

            if(data.value.university_origin == 0){
                data.value.university_type = null;
                data.value.cycle = null;
                data.value.university = null;
            }
        }

        const changeConvocatoryModality = () => {
            let m_id = data.value.modality_id;
            let cmp_id = data.value.convocatory_modality_place_id;
            
            let modality = modalities.value.find((m) => m.m_id === m_id);
            let place = modality.places.find((p) => p.cmp_id === cmp_id);
            // console.log(place);
            data.value.convocatory_modality_id = place.cm_id;
        }

        const update = () => {
            let enrollment = data.value;

            const loader = loading(false, tableContainer.value);
            
            axios.post("/enrollments/postulants/update-enrollment", enrollment)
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
                .get(
                    "/enrollments/postulants/" + props.enrollment_id + "/show-enrollment"
                )
                .then((response) => {
                    data.value = response.data;
                    showCareer.value = true;
                }).catch((error) => {
                    showCareer.value = false;
                    notyfError();
                });
            
            if(showCareer.value){
                await getPaymentTypesAndPlaces();
            }
        };

        return {
            userPermissions,
            data,
            modalities,
            payment_types,
            places,
            errors,
            tableContainer,
            showCareer,
            getPaymentTypesAndPlaces,
            changeConvocatoryModality,
            update
        };
    },
};
</script>
