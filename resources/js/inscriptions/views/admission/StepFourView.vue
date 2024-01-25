<template>
    <div>
        <p><strong class="text-intense-green">DATOS DE {{ modeParam.type === 'cepreunu' ? 'INGRESO' : 'POSTULACIÓN' }}</strong></p>
        <div class="card">
            <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                <div class="card-body">
                    <div class="row">
                        <template v-if="modeParam.type === 'cepreunu'">
                            <div class="mb-3 col-md-12">
                                <label for="headquarter_name" class="form-label">Sede / Filial <span class="isrequired">*</span></label>
                                <input type="text" id="headquarter_name" name="headquarter_name" class="form-control" :value="headquarter_name" readonly>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="career_name" class="form-label">Carrera Profesional <span class="isrequired">*</span></label>
                                <input type="text" class="form-control" id="career_name" name="career_name" :value="career_name" readonly>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="preparation_value" class="form-label">Preparación <span class="isrequired">*</span></label>
                                <input type="text" class="form-control" id="preparation_value" name="preparation_value" :value="data.preparation" readonly>
                            </div>
                        </template>
                        <template v-else>
                            <div class="mb-3 col-md-6">
                                <label for="headquarter_id" class="form-label">Sede / Filial <span class="isrequired">*</span></label>
                                <Field as="select"
                                        class="form-select"
                                        :class="{'is-invalid': errors.headquarter_id}"
                                        v-model="data.headquarter_id" id="headquarter_id"
                                        name="headquarter_id"
                                        @change="getCareers"
                                >
                                    <option v-for="(c, i) in headquarters" :value="c.id" :key="i">{{ c.name }}</option>
                                </Field>
                                <span class="invalid-feedback">{{ errors.headquarter_id }}</span>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="cmv_id" class="form-label">Carrera Profesional <span class="isrequired">*</span></label>
                                <Field as="select"
                                        class="form-select"
                                        :class="{'is-invalid': errors.cmv_id}"
                                        v-model="data.cmv_id" id="cmv_id"
                                        name="cmv_id"
                                >
                                    <option v-for="(c, i) in careers" :value="c.id" :key="i">{{ c.name }}</option>
                                </Field>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="preparation" class="form-label">Preparación <span class="isrequired">*</span></label>
                                <Field as="select"
                                        class="form-select"
                                        :class="{'is-invalid': errors.preparation}"
                                        v-model="data.preparation" id="preparation"
                                        name="preparation"
                                        @change="getCareers"
                                >
                                    <option value="PROFESOR PARTICULAR">PROFESOR PARTICULAR</option>
                                    <option value="ACADEMIA">ACADEMIA</option>
                                    <option value="CEPREUNU">CEPREUNU</option>
                                    <option value="AUTODIDACTA">AUTODIDACTA</option>
                                    <option value="OTROS">OTROS</option>
                                </Field>
                                <span class="invalid-feedback">{{ errors.preparation }}</span>
                            </div>
                        </template>

                        <div class="mb-3 col-md-6">
                            <label for="post_unu" class="form-label">Veces que postuló a la UNU <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.post_unu}" v-model="data.post_unu" name="post_unu" id="post_unu" placeholder="" />
                            <span class="invalid-feedback">{{ errors.post_unu }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="post_others" class="form-label">Veces que postuló a otras universidades <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.post_others}" v-model="data.post_others" name="post_others" id="post_others" placeholder="" />
                            <span class="invalid-feedback">{{ errors.post_others }}</span>
                        </div>
                        <div class="mb-3 col-md-12">
                            <label for="studied_university" class="form-label">Esta carrera profesional es su: <span class="isrequired">*</span></label>
                            <Field as="select"
                                    class="form-select"
                                    :class="{'is-invalid': errors.studied_university}"
                                    v-model="data.studied_university" id="studied_university"
                                    name="studied_university"
                            >
                                <option value="1">PRIMERA CARRERA UNIVERSITARIA</option>
                                <option value="2">SEGUNDA CARRERA UNIVERSITARIA</option>
                                <option value="3">TERCERA CARRERA UNIVERSITARIA</option>
                                <option value="4">CUARTA CARRERA UNIVERSITARIA</option>
                                <option value="5">QUINTA CARRERA UNIVERSITARIA</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.preparation }}</span>
                        </div>
                        <template v-if="university_origin == 1">
                            <div class="mb-3 col-md-12">
                                <label for="university" class="form-label">Universidad de procedencia <span class="isrequired">*</span></label>
                                <Field type="text" class="form-control" v-model="data.university" :class="{'is-invalid': errors.university}" name="university" id="university" placeholder="" />
                                <span class="invalid-feedback">{{ errors.university }}</span>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="university_type" class="form-label">Tipo de Universidad <span class="isrequired">*</span></label>
                                <Field as="select" class="form-select" name="university_type" id="university_type" :class="{'is-invalid': errors.university_type}" v-model="data.university_type">
                                    <option value="NACIONAL">NACIONAL</option>
                                    <option value="PARTICULAR">PARTICULAR</option>
                                </Field>
                                <span class="invalid-feedback">{{ errors.university_type }}</span>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="cycle" class="form-label">Ciclo Académico Regular <span class="isrequired">*</span></label>
                                <Field as="select" class="form-select" id="cycle" name="cycle" :class="{'is-invalid': errors.cycle}" v-model="data.cycle">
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
                                </Field>
                                <span class="invalid-feedback">{{ errors.cycle }}</span>
                            </div>
                        </template>
                    </div>
                    <div class="mb-3 col-md-12 text-center" style="color: red" v-if="dataRequired">
                        <p>Ingrese todos los datos requeridos</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'admission-step-three'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
                        <button class="btn bg-green">Continuar <i class="fas fa-arrow-circle-right"></i></button>
                    </div>
                </div>
            </Form>
        </div>

    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { Form, Field } from 'vee-validate';
import * as yup from 'yup';
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";

export default {
    name: 'StepFourView',
    components: {
        Form,
        Field
    },
    setup(){
        let thisModal = null;

        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode,
            type: route.params.type
        });

        const university_origin = computed(() => store.state.university_origin);
        const headquarters = computed(() => store.state.headquarters);
        const careers = computed(() => store.state.careers);
        const data_stepfour = computed(() => store.state.data_stepfour);

        const dataRequired = ref(false);
        const data = ref({
            headquarter_id: '',
            cmv_id: '',
            preparation: '',
            post_unu: '',
            post_others: '',
            university: '',
            university_type: '',
            cycle: '',
            studied_university: '',
        });

        const headquarter_name = ref(null);
        const career_name = ref(null);

        onMounted(async () => {
            data.value = data_stepfour.value;

            if(sessionStorage.getItem("type") === 'cepreunu'){
                await getCareers();

                headquarter_name.value = headquarters.value[data.value.headquarter_id].name;
                career_name.value = careers.value.find(c => c.id == data.value.cmv_id).name;
            }

            store.dispatch("getStepNow", 4);
        });

        const schema = yup.object().shape({
            university_origin: yup.boolean(),
            headquarter_id: modeParam.value.type === 'admission' ? yup.string().required('Seleccione una sede o filial.') : yup.string(),
            cmv_id: modeParam.value.type === 'admission' ? yup.string().required('Seleccione una carrera profesional.') : yup.string(),
            preparation: modeParam.value.type === 'admission' ? yup.string().required('Seleccione una opción.') : yup.string(),
            studied_university: yup.string().required('Seleccione una opción.'),
            post_unu: yup.string().matches(/^[0-9]+$/, 'Ingrese un número valido.')
                        .max(1, 'Ingrese un número valido.')
                        .required('Veces que postuló a la UNU es obligatorio.'),
            post_others: yup.string().matches(/^[0-9]+$/, 'Ingrese un número valido.')
                        .max(1, 'Ingrese un número valido.')
                        .required('Veces que postuló a otras universidades es obligatorio.')
        });

        const showModal = () => {
            thisModal.show();
        };

        const getCareers = async () => {
            let careers = headquarters.value[data.value.headquarter_id]['careers'];
            await store.dispatch("getCareers", careers);
        };

        const onSubmit = () => {
            dataRequired.value = false;

            if(university_origin.value && (!data.value.university || !data.value.university_type || !data.value.cycle)){
                dataRequired.value = true;
            }

            if(!dataRequired.value){
                store.dispatch('getNextStepFive', {data: data.value});
                router.push({ name: 'admission-step-five', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
            }
        };

        return {
            data,
            dataRequired,
            university_origin,
            schema,
            headquarters,
            careers,
            thisModal,
            modeParam,
            headquarter_name,
            career_name,
            showModal,
            getCareers,
            onSubmit,
        };
    }
}
</script>

<style scoped>

    label{
        color: #044839;
    }
    .bg-blue{
        background: #2471A3;
        color: #fff;
    }

    .bg-blue:hover{
        background: #2980B9;
        color: #fff;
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
