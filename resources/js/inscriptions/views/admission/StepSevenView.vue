<template>
    <div>
        <p><strong class="text-intense-green">PREVISUALIZACIÓN DE DATOS</strong></p>
        <div class="card">
            <div class="card-body">
                <div class="title-text" style="margin-top: 0px;">
                    <span class="pe-2">DATOS PERSONALES</span> <i class="fas fa-pencil step" @click="goStep('admission-step-two')"></i>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">DOCUMENTO DE IDENTIDAD</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.document_identity }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">APELLIDOS Y NOMBRES</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.fullname }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">ESTADO CIVIL</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.civil_status }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">SEXO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.gender }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">FECHA DE NACIMIENTO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.birthdate }}</div>
                    </div>
                    <!-- Si el pais no es perú, agregar nacionalidad aqui -->
                    <div class="col-md-6">
                        <div class="prev-title-text">PAÍS DE NACIMIENTO <span v-if="dataPostulant.country_birth.id != 1">/ NACIONALIDAD</span></div>
                        <div class="prev-subtitle-text">{{ dataPostulant.country_birth.name }} <span v-if="dataPostulant.country_birth.id != 1">/ {{ dataPostulant.nationality.name }}</span></div>
                    </div>
                </div>

                <!-- En caso el país sea Perú -->
                <div class="row mb-2" v-if="dataPostulant.country_birth.id == 1">
                    <div class="col-md-6">
                        <div class="prev-title-text">LUGAR DE NACIMIENTO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.ubigeo_birth.department }} / {{ dataPostulant.ubigeo_birth.province }} / {{ dataPostulant.ubigeo_birth.district }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">NACIONALIDAD</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.nationality.name }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">LENGUA MATERNA</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.mother_tongue }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">LENGUA EXTRANJERA</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.foreign_language }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">LENGUA NATIVA</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.native_language }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">IDENTIDAD ÉTNICA</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.ethnic_identity }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">TELEFONO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.phone }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">CELULAR</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.cellphone }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">CORREO ELECTRÓNICO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.email }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">DISCAPACIDAD</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.disability }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">UBICACIÓN DE DIRECCIÓN</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.ubigeo_address.department }} / {{ dataPostulant.ubigeo_address.province }} / {{ dataPostulant.ubigeo_address.district }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">DIRECCIÓN ACTUAL</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.address }}</div>
                    </div>
                </div>

                <div class="title-text">
                    <span class="pe-2">DATOS DE EDUCACIÓN</span> <i class="fas fa-pencil step" @click="goStep('admission-step-three')"></i>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">TIPO DE COLEGIO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.school_type.name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">UBICACIÓN DEL COLEGIO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.school_location }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">NOMBRE DEL COLEGIO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.school_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">AÑO QUE <span>{{ dataPostulant.is_reserve ? 'TERMINARÁS' : 'TERMINASTE' }}</span> EL COLEGIO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.graduation_year }}</div>
                    </div>
                </div>

                <div class="title-text">
                    <span class="pe-2">DATOS DE {{ modeParam.type === 'admission' ? 'POSTULACIÓN' : 'INGRESO' }}</span> <i class="fas fa-pencil step" @click="goStep('admission-step-four')"></i>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">MODALIDAD DE ADMISIÓN</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.modality_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">TIPO DE PAGO</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.payment_type_name }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">SEDE / FILIAL</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.headquarter.name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">CARRERA PROFESIONAL</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.career.name }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">PREPARACIÓN PARA EL EXAMEN</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.preparation }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">VECES POSTULÓ A LA UNU</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.post_unu }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-6">
                        <div class="prev-title-text">VECES POSTULÓ OTRAS UNIVERSIDADES</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.post_others }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="prev-title-text">POSTULA POR SU:</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.studied_university }}</div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-12">
                        <div class="prev-title-text">LUGAR DE EXAMEN</div>
                        <div class="prev-subtitle-text">{{ dataPostulant.exam_place }}</div>
                    </div>
                </div>

                <template v-if="dataPostulant.university">
                    <div class="title-text">
                        <span class="pe-2">DATOS DE UNIVERSIDAD DE PROCEDENCIA</span> <i class="fas fa-pencil step" @click="goStep('admission-step-four')"></i>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-6">
                            <div class="prev-title-text">TIPO DE UNIVERSIDAD</div>
                            <div class="prev-subtitle-text">{{ dataPostulant.university_type }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="prev-title-text">CICLO REGULAR</div>
                            <div class="prev-subtitle-text">{{ dataPostulant.cycle }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <div class="prev-title-text">UNIVERSIDAD</div>
                            <div class="prev-subtitle-text">{{ dataPostulant.university }}</div>
                        </div>
                    </div>
                </template>

                <div class="mt-3 d-flex justify-content-between">
                    <router-link class="btn btn-secondary" :to="{name: 'admission-step-six'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
                    <button class="btn bg-green" @click="onSubmit">Confirmar <i class="fas fa-arrow-circle-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";
import moment from 'moment';

export default {
    name: 'StepSevenView',
    setup(){
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode,
            type: route.params.type
        });

        const deposits = computed(() => store.state.deposits);
        const convocatory_modality_id = computed(() => store.state.convocatory_modality_id);
        const step_one = computed(() => store.state.data_stepone);
        const step_two = computed(() => store.state.data_steptwo);
        const step_three = computed(() => store.state.data_stepthree);
        const step_four = computed(() => store.state.data_stepfour);
        const step_five = computed(() => store.state.data_stepfive);
        const step_six = computed(() => store.state.data_stepsix);
        const countries = computed(() => store.state.countries);
        const ubigeos_reniec = computed(() => store.state.ubigeos_reniec);
        const ubigeos_inei = computed(() => store.state.ubigeos_inei);
        const nationalities = computed(() => store.state.nationalities);
        const foreign_languages = computed(() => store.state.foreign_languages);
        const native_languages = computed(() => store.state.native_languages);
        const disabilities = computed(() => store.state.disabilities);
        const school_types = computed(() => store.state.school_types);
        const headquarters = computed(() => store.state.headquarters);
        const careers = computed(() => store.state.careers);
        const modalities = computed(() => store.state.modalities);

        const showError = ref(false);

        onMounted(() => {
            store.dispatch("getStepNow", 7);
        });

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const goStep = (step) => {
            router.push({ name: step, params: { mode: modeParam.value.mode, type: modeParam.value.type } });
        }

        const dataPostulant = computed(() => {

            const studied_universities = ['PRIMERA', 'SEGUNDA', 'TERCERA', 'CUARTA', 'QUINTA',];
            let name = step_two.value.name;
            let last_name = step_two.value.only_one_lastname ? step_two.value.first_surname : step_two.value.first_surname + ' ' + step_two.value.second_surname;
            let gender = step_two.value.gender === 'M' ? 'MASCULINO' : 'FEMENINO';
            let birthdate = dateFormat(step_two.value.birthdate, 'DD/MM/YYYY');
            let country_birth = countries.value.find(c => c.id === step_two.value.country_birth_id);
            let nationality = nationalities.value.find(n => n.id === step_two.value.nationality_id);
            let ubigeo_birth = [];

            if(country_birth.id == 1){
                ubigeo_birth = ubigeos_reniec.value.find(u => u.id == step_two.value.ubigeo_birth_id);
            }
            
            let ubigeo_address = ubigeos_reniec.value.find(u => u.id == step_two.value.ubigeo_address_id);

            let foreign_language = foreign_languages.value.find(fl => fl.id == step_two.value.foreign_language_id);
            let native_language = native_languages.value.find(fl => fl.id == step_two.value.native_language_id);
            let disability = disabilities.value.find(d => d.id == step_two.value.disability_id);

            let school_type = school_types.value.find(d => d.id == step_three.value.school_type_id);
            let country_school = countries.value.find(cs => cs.id == step_three.value.country_school_id);
            let school_location = country_school.name;

            if(country_school.id == 1){
                let data_ubigeo_school = ubigeos_inei.value.find(u => u.id == step_three.value.ubigeo_id);
                school_location = school_location + ' / ' + data_ubigeo_school.department + ' / ' + data_ubigeo_school.province + ' / ' + data_ubigeo_school.district;
            }

            let headquarter = headquarters.value[step_four.value.headquarter_id];
            let career = careers.value.find(c => c.id == step_four.value.cmv_id);

            let modality = modalities.value[step_one.value.modality_id];
            let payment_type = modality.payment_types.find(pt => pt.pt_id == step_one.value.payment_type_id);

            let exam_place = modality.places.find(p => p.cmp_id == step_one.value.cmp_id)

            //me falta agregar pais, nacionalidad...
            let data = {
                document_identity: step_one.value.document_type_abbreviation + ' N° ' + step_one.value.document_number,
                only_one_lastname: step_two.value.only_one_lastname ? 1 : 0,
                fullname: last_name + ', ' + name,
                civil_status: step_two.value.civil_status,
                married_name: step_two.value.married_name,
                gender: gender,
                birthdate: birthdate,
                country_birth: country_birth,
                nationality: nationality,
                ubigeo_birth: ubigeo_birth,
                mother_tongue: step_two.value.mother_tongue,
                foreign_language: foreign_language ? foreign_language.description : 'NINGUNA',
                native_language: native_language ? native_language.description : 'NINGUNA',
                ethnic_identity: step_two.value.ethnic_identity ? step_two.value.ethnic_identity : 'NINGUNA',
                cellphone: step_two.value.cellphone,
                phone: step_two.value.phone,
                email: step_two.value.email,
                disabling_condition: step_two.value.disabling_condition,
                disability: step_two.value.disabling_condition == 1 ? disability.description : 'NINGUNA',
                ubigeo_address: ubigeo_address,
                address: step_two.value.address,
                school_type: school_type,
                country_school: country_school,
                school_location: school_location,
                school_name: step_three.value.school_name,
                graduation_year: step_three.value.graduation_year,
                post_unu: step_four.value.post_unu,
                post_others: step_four.value.post_others,
                is_reserve: step_one.value.is_reserve,
                headquarter: headquarter,
                career: career,
                preparation: step_four.value.preparation,
                studied_university: studied_universities[step_four.value.studied_university - 1] + ' CARRERA UNIVERSITARIA',
                university: step_four.value.university,
                university_type: step_four.value.university_type,
                cycle: step_four.value.cycle,
                modality_name: modality.name,
                payment_type_name: payment_type.name,
                exam_place: exam_place.name,
            };

            let person_alternatives = step_five.value;
            let dataDeposits = deposits.value;
            let requirements = step_six.value;

            return data;
        });

        const onSubmit = () => {
            store.dispatch('getNextStepEight');
            router.push({ name: 'admission-step-eight', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
        }

        return {
            showError,
            dataPostulant,
            modeParam,
            goStep,
            onSubmit,
        };
    }
}
</script>

<style scoped>

    .title-text{
        color: #044839;
        font-weight: bold;
        font-size: 14px;
        background-color: #D1F2EB;
        text-align: center;
        margin: 15px 0px;
        padding: 2px 0px;
    }

    .prev-title-text{
        color: #044839;
        font-weight: bold;
        font-size: 14px;
    }

    .prev-subtitle-text{
        font-size: 14px;
    }

    .card{
        border: 1px solid #73C6B6;
        border-radius: 4px;
        box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
        background: #73C6B6;
    }

    .step{
        cursor: pointer;
    }

</style>
