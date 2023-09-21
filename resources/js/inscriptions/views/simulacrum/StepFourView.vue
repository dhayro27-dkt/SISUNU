<template>
    <div>
        <p><strong class="text-intense-green">DATOS DE POSTULACIÓN</strong></p>
        <div class="card">
            <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="career_id" class="form-label">Carrera Profesional <span class="isrequired">*</span></label>
                            <Field as="select"
                                    class="form-select"
                                    :class="{'is-invalid': errors.career_id}"
                                    v-model="data.career_id" id="career_id"
                                    name="career_id"
                            >
                                <option v-for="(c, i) in careers" :value="c.id" :key="i">{{ c.name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.career_id }}</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'simulacrum-step-three'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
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
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode
        });

        const careers = computed(() => store.state.careers);
        const data_stepfour = computed(() => store.state.data_stepfour);

        const dataRequired = ref(false);
        const data = ref({
            career_id: null,
        });

        onMounted(() => {
            data.value = data_stepfour.value;
            store.dispatch("getStepNow", 4);
        });

        const schema = yup.object().shape({
            career_id: yup.string().required('Seleccione una carrera profesional.'),
        });

        const onSubmit = () => {
            store.dispatch('getNextStepFive', {data: data.value});
            router.push({ name: 'simulacrum-step-five', params: { mode: modeParam.value.mode } });
        };

        return {
            data,
            dataRequired,
            schema,
            careers,
            onSubmit,
        };
    }
}
</script>

<style scoped>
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
