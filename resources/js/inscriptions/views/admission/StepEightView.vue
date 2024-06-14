<template>
    <div ref="loading_page">
        <p><strong class="text-intense-green">DECLARACIÓN JURADA</strong></p>
        <div class="card">
            <form @submit.prevent="onSubmit()">
                <div class="card-body">
                    <div class="row">
                        <div class="mt-2 mb-3">
                            <strong>Por favor leer y marcar todos los recuadros en blanco.</strong>
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-check">
                            <input class="form-check-input" type="checkbox" v-model="data.dec1" id="dec1">
                            <label class="form-check-label text-justify" style="cursor: pointer"  for="dec1">
                                Declaro bajo juramento que toda la información registrada es auténtica. En caso de faltar a la verdad perderé mis derechos de postulante
                                sometiendome a las sanciones reglamentarias y legales que correspondan.
                            </label>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-check">
                            <input class="form-check-input" type="checkbox" v-model="data.dec2" id="dec2">
                            <label class="form-check-label" style="cursor: pointer" for="dec2">
                                Declaro no haber sido condenado por el delito de terrorismo o apología al terrorismo en cualquiera de sus modalidades.
                            </label>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" v-model="data.dec3" id="dec4">
                                <label class="form-check-label text-justify" style="cursor: pointer" for="dec4">
                                    Autorizo a la Dirección de Admisión (DA) el uso de mis datos personales
                                    que libremente proporciono para los fines que involucran las actividades propias de la OGAD,
                                    y la publicación en todo medio de comunicación de los resultados del examen rendido.
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="text-center" v-if="showError">
                        <p style="color: red;">Selecciona todos los datos solicitados</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'admission-step-seven'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
                        <button type="submit" class="btn bg-green"><i class="far fa-fw fa-save"></i> Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";
import { useLoading } from "vue-loading-overlay";

export default {
    name: 'StepEightView',
    setup(){
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode,
            type: route.params.type
        });

        const data = ref({
            dec1: false,
            dec2: false,
            dec3: false,
        });

        const deposits = computed(() => store.state.deposits);
        const convocatory_modality_id = computed(() => store.state.convocatory_modality_id);
        const step_one = computed(() => store.state.data_stepone);
        const step_two = computed(() => store.state.data_steptwo);
        const step_three = computed(() => store.state.data_stepthree);
        const step_four = computed(() => store.state.data_stepfour);
        const step_five = computed(() => store.state.data_stepfive);
        const step_six = computed(() => store.state.data_stepsix);

        const showError = ref(false);
        const $loading = useLoading();
        const loading_page = ref(null);

        onMounted(() => {
            store.dispatch("getStepNow", 8);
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

        const showErrorMessage = (message) => {
            notyf.error({
                message: message,
                position: {
                    x: 'right',
                    y: 'top',
                },
            });
        };

        const onSubmit = () => {
            showError.value = true;
            if(data.value.dec1 && data.value.dec2 && data.value.dec3){

                showError.value = false;

                const loader = loading(false, loading_page.value);
                // store.dispatch('getNextStepSeven', {data: data.value});
                // router.push({ name: 'admission-step-seven', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
                let inscription_type = {presentially: 1, virtual: 2, private: 1};

                let person = {
                    document_type_id: step_one.value.document_type_id,
                    document_number: step_one.value.document_number,
                    only_one_lastname: step_two.value.only_one_lastname ? 1 : 0,
                    first_surname: step_two.value.first_surname,
                    second_surname: step_two.value.second_surname,
                    name: step_two.value.name,
                    civil_status: step_two.value.civil_status,
                    married_name: step_two.value.married_name,
                    gender: step_two.value.gender,
                    country_birth_id: step_two.value.country_birth_id,
                    nationality_id: step_two.value.nationality_id,
                    ubigeo_birth_id: step_two.value.ubigeo_birth_id,
                    birthdate: step_two.value.birthdate,
                    mother_tongue: step_two.value.mother_tongue,
                    ethnic_identity: step_two.value.ethnic_identity,
                    native_language_id: step_two.value.native_language_id,
                    foreign_language_id: step_two.value.foreign_language_id,
                };

                let postulant = {
                    disabling_condition: step_two.value.disabling_condition,
                    disability_id: step_two.value.disability_id,
                    cellphone: step_two.value.cellphone,
                    phone: step_two.value.phone,
                    email: step_two.value.email,
                    ubigeo_address_id: step_two.value.ubigeo_address_id,
                    address: step_two.value.address,
                    graduation_year: step_three.value.graduation_year,
                    country_school_id: step_three.value.country_school_id,
                    school_id: step_three.value.school_id,
                    school_type_id: step_three.value.school_type_id,
                    school_name: step_three.value.school_name,
                    post_unu: step_four.value.post_unu,
                    post_others: step_four.value.post_others,
                    person_id: step_two.value.person_id,
                };

                let person_alternatives = step_five.value;

                let enrollment = {
                    convocatory_modality_id: convocatory_modality_id.value,
                    convocatory_modality_place_id: step_one.value.cmp_id,
                    convocatory_modality_vacancy_id: step_four.value.cmv_id,
                    payment_type_id: step_one.value.payment_type_id,
                    preparation: step_four.value.preparation,
                    university: step_four.value.university,
                    university_type: step_four.value.university_type,
                    cycle: step_four.value.cycle,
                    studied_university: step_four.value.studied_university,
                    inscription_type: inscription_type[modeParam.value.mode],
                    postulant_id: step_two.value.postulant_id,
                };

                let dataDeposits = deposits.value;
                let requirements = step_six.value;

                let data = {
                    person_id: step_two.value.person_id,
                    postulant_id: step_two.value.postulant_id,
                    person: person,
                    postulant: postulant,
                    person_alternatives: person_alternatives,
                    enrollment: enrollment,
                    deposits: dataDeposits,
                    requirements: requirements
                };

                axios.post("/api/inscriptions/store", data).then((response) => {
                    if(response.data.state){
                        Swal.fire({
                            title: '¡Listo!',
                            text: "Su registro se realizó con éxito.",
                            icon: 'success',
                            showCancelButton: false,
                            allowOutsideClick: false,
                            confirmButtonColor: "#17A589",
                            confirmButtonText: "Salir",
                        }).then((result) => {
                            if (result.value) {
                                store.dispatch("resetState");
                                router.push({ name: 'home', params: { mode: modeParam.value.mode } });
                            }
                        });
                    }
                    loader.hide();
                })
                .catch((error) => {
                    showErrorMessage('Sucedió un error, contactese con la entidad');
                    loader.hide();
                });
            }
        }

        return {
            data,
            showError,
            loading_page,
            loading,
            onSubmit,
            showErrorMessage
        };
    }
}
</script>

<style scoped>
    label{
        color: #044839;
    }

    .form-check-input:checked {
      background-color: #138D75; /* Cambia el color a tu preferencia */
      border: 1px solid #138D75;
    }

    
    
    .bg-blue{
        background: #2471A3;
        color: #fff;
    }

    .bg-blue:hover{
        background: #2980B9;
        color: #fff;
    }

    .card, .card-header{
        border-radius: 0;
    }

    .card{
        border: 1px solid #73C6B6;
        border-radius: 4px;
        box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
        background: #73C6B6;
    }

    .birthplace{
        cursor: pointer;
    }
</style>
