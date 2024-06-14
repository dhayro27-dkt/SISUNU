<template>
    <div>
        <p><strong class="text-intense-green">DATOS PERSONALES</strong></p>
        <div class="card">
            <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="document_type" class="form-label">Tipo de documento</label>
                            <input type="text" class="form-control" id="document_type" :value="document_type" placeholder="" disabled />
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="document_number" class="form-label">Número de documento</label>
                            <input type="text" class="form-control" id="document_number" :value="document_number" placeholder="" disabled />
                        </div>
                        <div class="mb-3 col-md-12">
                            <div class="form-check">
                                <Field class="form-check-input" type="checkbox" v-model="data.only_one_surname" name="only_one_surname" id="only_one_surname" value="true"/>
                                <label class="form-check-label" for="only_one_surname">
                                    Sólo tengo un apellido
                                </label>
                            </div>
                        </div>
                        <template v-if="data.only_one_surname">
                            <div class="mb-3 col-md-6">
                                <label for="first_surname" class="form-label">Primer apellido <span class="isrequired">*</span></label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.first_surname}" v-model="data.first_surname" id="first_surname" name="first_surname" placeholder="" @input="data.first_surname = data.first_surname.toUpperCase()" />
                                <span class="invalid-feedback">{{ errors.first_surname }}</span>
                            </div>
                        </template>
                        <template v-else>
                            <div class="mb-3 col-md-4">
                                <label for="first_surname" class="form-label">Primer apellido <span class="isrequired">*</span></label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.first_surname}" v-model="data.first_surname" id="first_surname" name="first_surname" placeholder="" @input="data.first_surname = data.first_surname.toUpperCase()" />
                                <span class="invalid-feedback">{{ errors.first_surname }}</span>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label for="second_surname" class="form-label">Segundo apellido <span class="isrequired">*</span></label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.second_surname}" v-model="data.second_surname" id="second_surname" name="second_surname" placeholder="" @input="data.second_surname = data.second_surname.toUpperCase()" />
                                <span class="invalid-feedback">{{ errors.second_surname }}</span>
                            </div>
                        </template>
                        <div class="mb-3" :class="{'col-md-4': !data.only_one_surname, 'col-md-6': data.only_one_surname}">
                            <label for="name" class="form-label">Nombres <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.name}" v-model="data.name" name="name" id="name" placeholder="" @input="data.name = data.name.toUpperCase()" />
                            <span class="invalid-feedback">{{ errors.name }}</span>
                        </div>
                        <div class="mb-3" :class="{'col-md-6': (data.civil_status != 'CASADO(A)' || data.gender != 'F'), 'col-md-4': (data.civil_status == 'CASADO(A)' || data.gender == 'F')}" @change="data.married_name = ''">
                            <label for="civil_status" class="form-label">Estado Civil <span class="isrequired">*</span></label>
                            <Field as="select" v-model="data.civil_status" class="form-select" :class="{'is-invalid': errors.civil_status}" name="civil_status" id="civil_status">
                                <option value="">ELIGE</option>
                                <option value="SOLTERO(A)">SOLTERO(A)</option>
                                <option value="CASADO(A)">CASADO(A)</option>
                                <option value="VIUDO(A)">VIUDO(A)</option>
                                <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>s
                            </Field>
                            <span class="invalid-feedback">{{ errors.civil_status }}</span>
                        </div>
                        <div class="mb-3" :class="{'col-md-6': (data.civil_status != 'CASADO(A)' || data.gender != 'F'), 'col-md-4': (data.civil_status == 'CASADO(A)' || data.gender == 'F')}" @change="data.married_name = ''">
                            <label for="gender" class="form-label">Sexo <span class="isrequired">*</span></label>
                            <Field as="select" v-model="data.gender" class="form-select" name="gender" id="gender" :class="{'is-invalid': errors.gender}">
                                <option value="">ELIGE</option>
                                <option value="M">MASCULINO</option>
                                <option value="F">FEMENINO</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.gender }}</span>
                        </div>
                        <div class="mb-3 col-md-4" v-if="data.civil_status == 'CASADO(A)' && data.gender == 'F'">
                            <label for="married_name" class="form-label">Apellido de casada</label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.married_name}" v-model="data.married_name" name="married_name" id="married_name" placeholder="" />
                            <span class="invalid-feedback">{{ errors.married_name }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="birthdate" class="form-label">Fecha de nacimiento <span class="isrequired">*</span></label>
                            <Field type="date" class="form-control" :class="{'is-invalid': errors.birthdate}" v-model="data.birthdate" name="birthdate" id="birthdate" placeholder="" />
                            <span class="invalid-feedback">{{ errors.birthdate }}</span>
                        </div>
                        <div class="mb-3 col-md-8">
                            <label for="birthplace" class="form-label">Lugar de nacimiento <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control birthplace" :class="{'is-invalid': errors.birthplace}" v-model="data.birthplace" name="birthplace" id="birthplace" placeholder="" @click="showModal()" readonly/>
                            <span class="invalid-feedback">{{ errors.birthplace }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="mother_tongue" class="form-label">Lengua materna <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.mother_tongue}" v-model="data.mother_tongue" name="mother_tongue" id="mother_tongue" placeholder="" />
                            <span class="invalid-feedback">{{ errors.mother_tongue }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="foreign_language_id" class="form-label">Lengua Extranjera </label>
                            <Field as="select" v-model="data.foreign_language_id" class="form-select" name="foreign_language_id" id="foreign_language_id" :class="{'is-invalid': errors.foreign_language_id}">
                                <option value="">NINGUNA</option>
                                <option v-for="(fl, i) in foreign_languages" :value="fl.id" :key="i">{{ fl.description }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.foreign_language_id }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="native_language_id" class="form-label">Lengua nativa</label>
                            <Field as="select" v-model="data.native_language_id" class="form-select" name="native_language_id" id="native_language_id" :class="{'is-invalid': errors.native_language_id}">
                                <option value="">NINGUNA</option>
                                <option v-for="(nl, i) in native_languages" :value="nl.id" :key="i">{{ nl.description }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.native_language_id }}</span>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="ethnic_identity" class="form-label">Identidad étnica</label>
                            <Field as="select" v-model="data.ethnic_identity" class="form-select" :class="{'is-invalid': errors.ethnic_identity}" name="ethnic_identity" id="ethnic_identity">
                                <option value="">NINGUNA</option>
                                <option value="QUECHUA">QUECHUA</option>
                                <option value="AYMARA">AYMARA</option>
                                <option value="NATIVO O INDÍGENA DE LA AMAZONIA">NATIVO O INDÍGENA DE LA AMAZONIA</option>
                                <option value="PERTENECIENTE O PARTE DE OTRO PUEBLO INDÍGENA U ORIGINARIO">PERTENECIENTE O PARTE DE OTRO PUEBLO INDÍGENA U ORIGINARIO</option>
                                <option value="NEGRO/MORENO/ZAMBO/MULATO/PUEBLO AFROPERUANO O AFRODESCENDIENTE">NEGRO/MORENO/ZAMBO/MULATO/PUEBLO AFROPERUANO O AFRODESCENDIENTE</option>
                                <option value="BLANCO">BLANCO</option>
                                <option value="MESTIZO">MESTIZO</option>
                                <option value="OTROS">OTROS</option>
                                <option value="NO CUENTA CON INFORMACIÓN">NO CUENTA CON INFORMACIÓN</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.ethnic_identity }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="phone" class="form-label">Telefono <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.phone}" v-model="data.phone" name="phone" id="phone" placeholder="" />
                            <span class="invalid-feedback">{{ errors.phone }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="cellphone" class="form-label">Celular <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.cellphone}" v-model="data.cellphone" name="cellphone" id="cellphone" placeholder="" />
                            <span class="invalid-feedback">{{ errors.cellphone }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="email" class="form-label">Correo electrónico <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.email}" v-model="data.email" name="email" id="email" placeholder=""/>
                            <span class="invalid-feedback">{{ errors.email }}</span>
                        </div>
                        <div class="mb-3" :class="{ 'col-md-6': data.disabling_condition == 1, 'col-md-12': data.disabling_condition == 0}">
                            <label for="disabling_condition" class="form-label">Condición de discapacidad <span class="isrequired">*</span></label>
                            <Field as="select" v-model="data.disabling_condition" class="form-select" name="disabling_condition" id="disabling_condition" :class="{'is-invalid': errors.disabling_condition}" @change="(() => {data.disability_id = ''})">
                                <option value="1">SI</option>
                                <option value="0">NO</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.disabling_condition }}</span>
                        </div>
                        <div class="mb-3 col-md-6" v-if="data.disabling_condition == 1">
                            <label for="disability_id" class="form-label">Seleccione la discapacidad que tiene<span class="isrequired">*</span></label>
                            <Field as="select" v-model="data.disability_id" class="form-select" name="disability_id" id="disability_id" :class="{'is-invalid': errors.disability_id}">
                                <option v-for="(d, i) in disabilities" :value="d.id" :key="i">{{ d.description }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.disability_id }}</span>
                        </div>
                        <div class="col-md-12">
                            <label for="department_id" class="form-label p-0">Dirección actual de su vivienda</label>
                            <hr class="mt-0" />
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="department_id" class="form-label">Departamento <span class="isrequired">*</span></label>
                            <Field as="select" class="form-select" :class="{'is-invalid': errors.department_id}" v-model="data.department_index" id="department_id" name="department_id" @change="getProvinces()">
                                <option v-for="(dep, i) in departments" :value="i" :key="i">{{dep.name}}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.department_id }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="province_id" class="form-label">Provincia <span class="isrequired">*</span></label>
                            <Field as="select" class="form-select" :class="{'is-invalid': errors.province_id}" v-model="data.province_index" id="province_id" name="province_id" @change="getDistricts()">
                                <option v-for="(province, j) in provinces.provinces" :value="j" :key="j">{{ province.name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.province_id }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="ubigeo_address_id" class="form-label">Distrito <span class="isrequired">*</span></label>
                            <Field as="select" class="form-select" :class="{'is-invalid': errors.ubigeo_address_id}" v-model="data.ubigeo_address_id" id="ubigeo_address_id" name="ubigeo_address_id">
                                <option v-for="(district, k) in districts.districts" :value="district.id" :key="k">{{ district.name }}</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.ubigeo_address_id }}</span>
                        </div>
                        <div class="mb-3 col-md-12">
                            <label for="address" class="form-label">Dirección <span class="isrequired">*</span></label>
                            <Field type="text" class="form-control" v-model="data.address" :class="{'is-invalid': errors.address}" name="address" id="address" placeholder="" />
                            <span class="invalid-feedback">{{ errors.address }}</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <!-- <router-link class="btn btn-secondary" :to="{name: 'admission-step-one'}">Anterior</router-link> -->
                        <button class="btn bg-green">Continuar <i class="fas fa-arrow-circle-right"></i></button>
                    </div>
                </div>
            </Form>
        </div>

        <div class="modal fade" id="birthplaceIdModal" tabindex="-1" aria-labelledby="birthplaceModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="birthplaceModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background: #138D75;">
                        <h6 class="modal-title" id="birthplaceModalLabel">Lugar de nacimiento</h6>
                    </div>
                    <Form @submit="getDataBirthplace" :validation-schema="schemaBirthplace" v-slot="{ errors }">
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="country_id" class="form-label">Pais <span class="isrequired">*</span></label>
                                    <Field as="select" class="form-select" :class="{'is-invalid': errors.country_id}" v-model="birthplace.country_id" id="country_id" name="country_id" @change="getDataName()">
                                        <option v-for="(c, i) in countries" :value="c.id" :key="i">{{ c.name }}</option>
                                    </Field>
                                    <span class="invalid-feedback">{{ errors.country_id }}</span>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="nationality_id" class="form-label">Nacionalidad <span class="isrequired">*</span></label>
                                    <Field as="select" class="form-select" :class="{'is-invalid': errors.nationality_id}" id="nationality_id" name="nationality_id"  v-model="birthplace.nationality_id" @change="getDataName(0)">
                                        <option v-for="(n, i) in nationalities" :value="n.id" :key="i">{{ n.name }}</option>
                                    </Field>
                                    <span class="invalid-feedback">{{ errors.nationality_id }}</span>
                                </div>
                                <template v-if="birthplace.country_id == 1">
                                <div class="mb-3 col-md-12">
                                    <label for="ubigeo_code" class="form-label">Ubigeo de nacimiento del DNI <span class="isrequired">*</span></label>
                                    <Field type="text" class="form-control" :class="{'is-invalid': errors.ubigeo_code}" id="ubigeo_code" name="ubigeo_code" placeholder="" v-model="birthplace.ubigeo_code" @focus="showHelpDNI = true"/>
                                    <span class="invalid-feedback">{{ errors.ubigeo_code }}</span>
                                </div>
                                <div class="mb-3 col-md-12" v-if="showHelpDNI">
                                    <div class="p-4 border text-center">
                                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">D.N.I.</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">D.N.I. ELECTRÓNICO</button>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                                                <img src="/img/ubigeodni.png" class="w-75" alt="" />
                                            </div>
                                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                                                <img src="/img/ubigeodnielect.png" class="w-75" alt="" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </template>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary bg-green">Continuar</button>
                        </div>
                    </Form>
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
    name: 'StepTwoView',
    components: {
        Form,
        Field
    },
    setup(){
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode,
            type: route.params.type
        });

        const cm_id = computed(() => store.state.convocatory_modality_id);
        const convocatory = computed(() => store.state.convocatory);
        const countries = computed(() => store.state.countries);
        const nationalities = computed(() => store.state.nationalities);
        const departments = computed(() => store.state.departments);
        const provinces = computed(() => store.state.provinces);
        const districts = computed(() => store.state.districts);
        const native_languages = computed(() => store.state.native_languages);
        const foreign_languages = computed(() => store.state.foreign_languages);
        const disabilities = computed(() => store.state.disabilities);
        const document_type = store.state.data_stepone.document_type_abbreviation;
        const document_number = store.state.data_stepone.document_number;
        const birthplaceModal = ref(null);

        const birthplace = ref({
            country_id: '',
            country_name: '',
            nationality_id: '',
            nationality_name: '',
            ubigeo_code: '',
            ubigeo_id: '',
        });

        const data = ref({
            person_id: null,
            postulant_id: null,
            only_one_surname: undefined,
            first_surname: '',
            second_surname: '',
            name: '',
            civil_status: '',
            married_name: '',
            gender: '',
            birthdate: '',
            edad: '',
            country_birth_id: '',
            country_birth_name: '',
            nationality_id: '',
            nationality_name: '',
            ubigeo_birth_id: '',
            ubigeo_birth_code: '', //no contemplado en db
            birthplace: '', //no contemplado en db
            ubigeo_address_id: '', //y
            address: '',//y
            disabling_condition: '', //y
            disability_id: '', //y
            cellphone: '',//y
            phone: '',//y
            email: '',//y
            mother_tongue: '',//y
            ethnic_identity: '',//y
            native_language_id: '',//y
            foreign_language_id: '',//y

            department_index: '',
            province_index: '',
            // photo: '',
        });

        const showHelpDNI = ref(false);
        let thisModal = null;

        onMounted(() => {
            thisModal = new Modal(birthplaceModal.value);
            data.value = store.state.data_steptwo;
            Inputmask().mask(document.getElementById('email'));
            store.dispatch("getStepNow", 2);
            store.dispatch("getCountries");
            store.dispatch("getNationalities");
            store.dispatch("getDepartments");
            store.dispatch("getNativeLanguages");
            store.dispatch("getForeignLanguages");
            store.dispatch("getDisabilities");
            store.dispatch("getUbigeosReniec");
            store.dispatch("getUbigeosInei");
            store.dispatch("getQuestions", modeParam.value);
            store.dispatch("getSchoolTypes");
            store.dispatch("getHeadquarters", cm_id.value);
        });

        const showModal = () => {
            birthplace.value.country_id = data.value.country_birth_id;
            birthplace.value.country_name = data.value.country_birth_name;
            birthplace.value.nationality_id = data.value.nationality_id;
            birthplace.value.nationality_name = data.value.nationality_name;
            birthplace.value.ubigeo_id = data.value.ubigeo_birth_id;
            birthplace.value.ubigeo_code = data.value.ubigeo_birth_code;
            thisModal.show();
        };

        const schemaBirthplace = yup.object().shape({
            country_id: yup.string().required('Seleccione su pais de nacimiento.'),
            nationality_id: yup.string().required('Seleccione su nacionalidad.'),
            ubigeo_code: yup.string()
                            .matches(/^[0-9]+$/, 'Ingrese un número valido.')
                            .min(6, 'El código de ubigeo debe ser de 6 digitos.')
                            .max(6, 'El código de ubigeo debe ser de 6 digitos.')
                            .when("country_id", {
                                    is: 1,
                                    then: (schema) => schema.required('El código de ubigeo es obligatorio.'),
                                }),
        });

        const schema = yup.object().shape({
            only_one_surname: yup.boolean(),
            first_surname: yup.string()
                            //   .matches(/^[A-ZÑÜ ]+$/i, 'Ingrese sólo letras, no se aceptan caracteres especiales.')
                              .required('El primer apellido es obligatorio.'),
            second_surname: yup.string()
                            //    .matches(/^[A-ZÑÜ ]+$/i, 'Ingrese solo letras, no se aceptan caracteres especiales.')
                               .when('only_one_surname', {
                                    is: null || undefined,
                                    then: (schema) => schema.required('El segundo apellido es obligatorio.'),
                                }),
            name: yup.string()
                    //  .matches(/^[A-ZÑÜ ]+$/i, 'Ingrese solo letras, no se aceptan caracteres especiales.')
                     .required('El nombre es obligatorio.'),
            civil_status: yup.string().required('El estado civil es obligatorio.'),
            birthdate: yup.date().max(new Date(convocatory.value.process_year - 13, 0, 0), 'Ingrese correctamente su fecha de cumpleaños.').required('La fecha de cumpleaños es obligatorio.'),
            birthplace: yup.string().required('El lugar de nacimiento es obligatorio.'),
            gender: yup.string().required('El sexo es obligatorio.'),
            married_name: yup.string(),
            phone: yup.string()
                          .matches(/^[0-9]+$/, 'Ingrese un número valido.')
                          .min(6, 'El número de telefono no debe ser menor que 6.')
                          .required('El número de telefono es obligatorio.')
                          .typeError('Ingrese un número válido.'),
            cellphone: yup.string()
                          .matches(/^[0-9]+$/, 'Ingrese un número valido.')
                          .matches(/^\d{9}$/, 'El campo debe contener exactamente 9 dígitos')
                          .min(9, 'El número de celular no debe ser menor que 9.')
                          .required('El número de celular es obligatorio.')
                          .typeError('Ingrese un número válido.'),
            email: yup.string().required('El correo electrónico es obligatorio.')
                          .email('Ingrese un correo electrónico válido.'),
            address: yup.string().required('La dirección actual es obligatorio.'),
            disabling_condition: yup.string().min(1).required('Seleccione su condición de discapacidad.'),
            disability_id: yup.string()
                               .when('disabling_condition', {
                                    is: '1',
                                    then: (schema) => schema.required('Seleccione la discapacidad que tiene.'),
                                }),
            department_id: yup.string().required('Seleccione un departamento.'),
            province_id: yup.string().required('Seleccione una provincia.'),
            ubigeo_address_id: yup.string().required('Seleccione un distrito.'),
            mother_tongue: yup.string().required('Ingrese su lengua materna.'),
            // native_language_id: yup.string().required('Ingrese su lengua nativa.'),
        });

        const showError = (message) => {
            notyf.error({
                message: message,
                position: {
                    x: 'right',
                    y: 'top',
                },
            });
        };

        const getDataBirthplace = () => {
            let country_id = birthplace.value.country_id;
            let country_name = birthplace.value.country_name;
            let code = birthplace.value.ubigeo_code;
            let nationality_id = birthplace.value.nationality_id;
            let nationality_name = birthplace.value.nationality_name;

            if(country_id == 1 && code && nationality_id){
                axios.get("/api/ubigeos/reniec/" + code + "/getDataByCode")
                    .then((response) => {
                        data.value.country_birth_id = country_id;
                        data.value.country_birth_name = country_name;
                        data.value.nationality_id = nationality_id;
                        data.value.nationality_name = nationality_name;
                        data.value.ubigeo_birth_id = response.data.id;
                        data.value.ubigeo_birth_code = response.data.code;
                        data.value.birthplace = country_name + " | " + nationality_name + " | "+ response.data.district + " | " + response.data.province + " | "  + response.data.department;
                        birthplace.value.ubigeo_id = response.data.id;
                        thisModal.hide();
                    }).catch((error) => {
                        if(error.response.status == 403) showError(error.response.data.message);
                        console.log(error);
                    });
            }else if(country_id && country_id != 1 && nationality_id){
                    data.value.country_birth_id = country_id;
                    data.value.country_birth_name = country_name;
                    data.value.nationality_id = nationality_id;
                    data.value.nationality_name = nationality_name;
                    data.value.birthplace = country_name + " | " + nationality_name;
                    data.value.ubigeo_birth_code = '';
                    data.value.ubigeo_birth_id = '';
                    thisModal.hide();
            }else{
                showError("Ingrese todos los datos solicitados");
            }
        };

        const getDataName = (i = 1) => {
            birthplace.value.ubigeo_code = '';
            birthplace.value.ubigeo_id = '';
            let name = '';
            let id, data;
            if(i){
                id = birthplace.value.country_id;
                data = countries.value;

                for(let e in data){
                    if(id == data[e].id){
                        name = data[e].name;
                        break;
                    }
                }
                birthplace.value.country_name = name;
            }else{
                id = birthplace.value.nationality_id;
                data = nationalities.value;

                for(let e in data){
                    if(id == data[e].id){
                        name = data[e].name;
                        break;
                    }
                }
                birthplace.value.nationality_name = name;
            }
        };

        const getProvinces = () => {
            let i = data.value.department_index;
            data.value.province_index = '';
            data.value.ubigeo_address_id = '';
            store.dispatch("getProvinces", {});
            store.dispatch("getDistricts", {});
            if(i > -1){
                let data_provinces = departments.value[i];
                store.dispatch("getProvinces", data_provinces);
            }
        }

        const getDistricts = () => {
            let i = data.value.department_index;
            let j = data.value.province_index;
            data.value.ubigeo_address_id = '';
            store.dispatch("getDistricts", {});
            if(j > -1){
                let data_district = departments.value[i].provinces[j];
                store.dispatch("getDistricts", data_district);
            }
        }

        const onSubmit = () => {
            // console.log("probando validaciones");
            store.dispatch('getNextStepThree', {data: data.value});
            router.push({ name: 'admission-step-three', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
        };

        return {
            data,
            modeParam,
            foreign_languages,
            native_languages,
            countries,
            nationalities,
            departments,
            provinces,
            districts,
            document_number,
            document_type,
            birthplaceModal,
            birthplace,
            showHelpDNI,
            disabilities,
            thisModal,
            schema,
            schemaBirthplace,
            getProvinces,
            getDistricts,
            getDataBirthplace,
            getDataName,
            showModal,
            onSubmit,
        };
    }
}
</script>

<style>
    .isrequired{
        color: #C0392B;
    }
</style>

<style scoped>

    label{
        color: #044839;
    }
    .nav-link {
        color:#138D75;
        margin-right: 10px;
        border: 1px solid #138D75;
    }
    .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
        color: var(--bs-nav-pills-link-active-color);
        background-color: #138D75;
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
