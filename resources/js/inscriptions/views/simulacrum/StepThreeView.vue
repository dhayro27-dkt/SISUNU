<template>
    <div>
        <p><strong class="text-intense-green">DATOS DE EDUCACIÓN</strong></p>
        <div class="card">
            <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                <div class="card-body">
                    <fieldset class="mb-4 px-3 py-2">
                        <legend class="float-none w-auto p-2">Educación Secundaria</legend>
                        <div class="row control-group">
                            <div class="mb-3 col-md-6">
                                <label for="country_school_id" class="form-label">Pais del colegio <span class="isrequired">*</span></label>
                                <Field as="select"
                                        class="form-select"
                                        :class="{'is-invalid': errors.country_school_id}"
                                        v-model="data.country_school_id" id="country_school_id"
                                        name="country_school_id"
                                        @change="(() => {data.school_name = ''; data.school_id = ''} )"
                                >
                                    <option v-for="(c, i) in countries" :value="c.id" :key="i">{{ c.name }}</option>
                                </Field>
                                <span class="invalid-feedback">{{ errors.country_school_id }}</span>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="school_type_id" class="form-label">Tipo de colegio <span class="isrequired">*</span></label>
                                <Field as="select"
                                        class="form-select"
                                        :class="{'is-invalid': errors.school_type_id}"
                                        v-model="data.school_type_id"
                                        id="school_type_id"
                                        name="school_type_id"
                                        @change="(() => {data.school_name = ''; data.school_id = ''} )"
                                >
                                    <option v-for="(st, i) in school_types" :value="st.id" :key="i">{{ st.name }}</option>
                                </Field>
                                <span class="invalid-feedback">{{ errors.school_type_id }}</span>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="school_name" class="form-label"> {{ data.country_school_id == 1 ? 'Selecciona tu colegio' : 'Nombre de tu colegio' }} <span class="isrequired">*</span></label>
                                <Field type="text"
                                        class="form-control"
                                        :class="{'is-invalid': errors.school_name, 'show-modal': data.country_school_id == 1}"
                                        v-model="data.school_name"
                                        name="school_name"
                                        id="school_name" placeholder=""
                                        :readonly="data.country_school_id == 1"
                                        @click="showModal"
                                />
                                <span class="invalid-feedback">{{ errors.school_name }}</span>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="graduation_year" class="form-label">Ingresa el año en que terminaste o terminarás el colegio <span class="isrequired">*</span></label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.graduation_year}" v-model="data.graduation_year" name="graduation_year" id="graduation_year" placeholder="" />
                                <span class="invalid-feedback">{{ errors.graduation_year }}</span>
                            </div>
                        </div>
                    </fieldset>

                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'simulacrum-step-two'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
                        <button class="btn bg-green">Continuar <i class="fas fa-arrow-circle-right"></i></button>
                    </div>
                </div>
            </Form>
        </div>

        <div class="modal fade" id="schoolIdModal" tabindex="-1" aria-labelledby="schoolModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="schoolModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: #2874A6; color: #fff;">
                        <h6 class="modal-title" id="schoolModalLabel">Colegios</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="searchSchool()">
                            <div class="row">
                                <div class="col-m-12">
                                    <label style="color: #154360;">Buscar por cualquiera de los siguientes campos:</label>
                                    <hr>
                                </div>
                                <!-- <div class="mb-3 col-md-4">
                                    <input type="text" class="form-control" id="school_code" v-model="school.code" placeholder="Código modular" />
                                </div> -->
                                <div class="mb-3 col-md-6">
                                    <label for="" class="mb-2" style="color: #154360;">Nombre del colegio</label>
                                    <input type="text" class="form-control" id="school_name" v-model="school.name" placeholder="Nombre del colegio" />
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label for="" class="mb-2" style="color: #154360;">Departamento</label>
                                    <select class="form-select" id="department_id" v-model="school.department_index" @change="getProvinces()">
                                        <option value="">ELIGE</option>
                                        <option v-for="(dep, i) in departments" :value="i" :key="i">{{dep.name}}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label for="" class="mb-2" style="color: #154360;">Provincia</label>
                                    <select class="form-select" id="province_id" v-model="school.province_index" @change="getDistricts()">
                                        <option value="">ELIGE</option>
                                        <option v-for="(province, j) in provinces.provinces" :value="j" :key="j">{{ province.name }}</option>
                                    </select>
                                </div>
                                <!-- <div class="col-md-4">
                                    <select class="form-select" id="district_id" v-model="school.district_id">
                                        <option value="">ELIGE</option>
                                        <option v-for="(district, k) in districts.districts" :value="district.id" :key="k">{{ district.name }}</option>
                                    </select>
                                </div> -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn bg-blue mt-3"><i class="fas fa-search"></i> Buscar</button>
                                </div>

                                <div class="mt-3 text-center" style="color: #154360" v-if="schools.length">
                                    Haga click en el colegio para seleccionar
                                </div>

                                <div class="table-responsive mt-4">
                                    <table class="table table-bordered table-sm" style="vertical-align: middle; font-size: 15px">
                                        <thead>
                                            <tr class="text-center table-primary" style="vertical-align: middle;">
                                                <th>CÓDIGO MODULAR</th>
                                                <th>NOMBRE DEL COLEGIO</th>
                                                <th>NIVEL / MODALIDAD</th>
                                                <th>UBICACIÓN GEOGRÁFICA</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(s, i) in schools" :key="i" @click="selectSchool(s)" class="select_school">
                                                <td class="text-center">{{ s.code }}</td>
                                                <td>{{ s.name }}</td>
                                                <td class="text-center">{{ s.level.toUpperCase() }}</td>
                                                <td class="text-center">{{ s.ubigeo.department + " / " + s.ubigeo.province + " / " + s.ubigeo.district }}</td>
                                            </tr>
                                            <tr class="text-center" v-if="schools.length == 0">
                                                <td colspan="4">No hay ningun registro</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                        <button type="submit" class="btn btn-primary d-none">Continuar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { Modal } from "bootstrap";
import { Form, Field } from 'vee-validate';
import * as yup from 'yup';
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";

export default {
    name: 'StepThreeView',
    components: {
        Form,
        Field
    },
    setup(){
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({mode: route.params.mode});

        const countries = computed(() => store.state.countries);
        const school_types = computed(() => store.state.school_types);

        const departments = ref({});
        const provinces = ref({});
        const districts = ref({});

        const schools = ref([]);
        const school = ref({
            department_index: '',
            province_index: '',
            department_code: '',
            province_code: '',
            district_id: '',
            code: '',
            name: '',
            school_type_id: '',
            // apply_for_you: '',
        });

        const department_index = ref('');
        const province_index = ref('');
        const district_id = ref('');

        const data = ref({
            country_school_id: '',
            school_type_id: '',
            school_id: '',
            school_name: '',
            graduation_year: '',
        });

        const schoolModal = ref(null);
        let thisModal = null;

        onMounted(() => {
            data.value = store.state.data_stepthree;
            thisModal = new Modal(schoolModal.value);
            getDepartments();
            store.dispatch("getStepNow", 3);
        });

        const schema = yup.object().shape({
            country_school_id: yup.string().required('Seleccione país del colegio.'),
            school_type_id: yup.string().required('Seleccione tipo del colegio.'),
            school_name: yup.string().required('El nombre del colegio es obligatorio.'),
            graduation_year: yup.string().matches(/^[0-9]{4}$/, 'Ingrese un año valido.').required('El año de graduación es obligatorio.'),
        });

        const showModal = () => {
            school.value.code = '';
            school.value.name = '';
            school.value.department_index = '';
            school.value.province_index = '';
            school.value.department_code = '';
            school.value.province_code = '';
            school.value.district_id = '';
            school.value.school_type_id = data.value.school_type_id;
            schools.value = [];
            if(data.value.country_school_id == 1 && data.value.school_type_id) thisModal.show();
            else if(data.value.country_school_id == 1) notyfError("Seleccione tipo de pago");
        };

        const getDepartments = () => {
            axios.get("/api/ubigeos/inei/relations")
                .then((response) => {
                    departments.value = response.data;
                }).catch((error) => {
                    console.log(error);
                });
        };

        const notyfError = (text) => {
            notyf.error({
                message: text,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getProvinces = () => {
            let i = parseInt(school.value.department_index);
            school.value.department_code = '';
            school.value.province_code = '';
            school.value.province_index = '';
            school.value.district_id = '';
            provinces.value = [];
            districts.value = [];
            if(i >= 0){
                // console.log("provinces: ", departments.value[i].code);
                school.value.department_code = departments.value[i].code;
                provinces.value = departments.value[i];
            }
        }

        const getDistricts = () => {
            let i = parseInt(school.value.department_index);
            let j = parseInt(school.value.province_index);
            school.value.province_code = '';
            school.value.district_id = '';
            districts.value = [];
            if(i >= 0 && j >= 0){
                // console.log("districts: ", departments.value[i].provinces[j].code);
                school.value.province_code = departments.value[i].provinces[j].code;
                districts.value = departments.value[i].provinces[j];
            }
        }

        const selectSchool = (s) => {
            data.value.school_id = s.id;
            data.value.school_name = s.name;
            schools.value = [];
            thisModal.hide();
        }

        const searchSchool = () => {
            axios.post("/api/schools/search", school.value)
                .then((response) => {
                    schools.value = response.data;
                }).catch((error) => {
                    console.log(error);
                });
        };

        const onSubmit = () => {
            store.dispatch('getNextStepFour', {data: data.value});
            router.push({ name: 'simulacrum-step-four', params: { mode: modeParam.value.mode } });
        };

        return {
            data,
            countries,
            departments,
            provinces,
            districts,
            department_index,
            province_index,
            district_id,
            schools,
            school,
            school_types,
            schoolModal,
            thisModal,
            schema,
            showModal,
            getProvinces,
            getDistricts,
            searchSchool,
            selectSchool,
            onSubmit,
        };
    }
}
</script>

<style scoped>
    fieldset{
        border: 1px solid #ccc;
        border-radius: 2px;
    }

    fieldset > legend {
        font-size: 15px;
        padding: 2px;
        border: 1px solid #A3E4D7;
        background: #D1F2EB;
        border-radius: 2px;
    }
    .show-modal{
        cursor: pointer;
    }

    .bg-blue{
        background: #2980B9;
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

    .select_school:hover{
        background: #EAF2F8;
        cursor: pointer;
    }
</style>
