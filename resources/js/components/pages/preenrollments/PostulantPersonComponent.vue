<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Datos del postulante</h5>
                    </div>
                    <div class="card-body" ref="tableContainer">
                        <div class="row">
                            <div class="col-md-8 order-md-1 order-2">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label" for="document_type_id">Tipo de Documento</label>
                                        <select class="form-select" id="document_type_id" v-model="data.document_type_id"  :class="{ 'is-invalid': errors.document_type_id }" disabled="true">
                                            <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.document_type_id">
                                            {{ errors.document_type_id[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label" for="document_number">Número de Documento</label>
                                        <input type="text" :value="data.document_number" class="form-control" id="document_number" :class="{ 'is-invalid': errors.document_number }" disabled="true" />
                                        <div class="invalid-feedback" v-if="errors.document_number" >
                                            {{ errors.document_number[0] }}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label" for="first_surname">Primer apellido</label>
                                        <input type="text" v-model="data.first_surname" class="form-control" id="first_surname" :class="{ 'is-invalid': errors.first_surname }" :disabled="data.validated"/>
                                        <div class="invalid-feedback" v-if="errors.first_surname">
                                            {{ errors.first_surname[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label" for="second_surname">Segundo apellido</label>
                                        <input type="text" v-model="data.second_surname" class="form-control" id="second_surname" :class="{ 'is-invalid': errors.second_surname }" :disabled="data.validated"/>
                                        <div class="invalid-feedback" v-if="errors.second_surname">
                                            {{ errors.second_surname[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4">
                                        <label class="form-label" for="name">Nombres</label>
                                        <input type="text" v-model="data.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }" :disabled="data.validated"/>
                                        <div class="invalid-feedback" v-if="errors.name">
                                            {{ errors.name[0] }}
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3" :class="{'col-md-6': data.country_birth_id != 1, 'col-md-4': data.country_birth_id == 1}">
                                        <label class="form-label" for="birthdate">Fecha de Nacimiento</label>
                                        <input type="date" v-model="data.birthdate" class="form-control" id="birthdate" :class="{ 'is-invalid': errors.birthdate }" :disabled="data.validated"/>
                                        <div class="invalid-feedback" v-if="errors.birthdate">
                                            {{ errors.birthdate[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3" :class="{'col-md-6': data.country_birth_id != 1, 'col-md-4': data.country_birth_id == 1}">
                                        <label class="form-label" for="country_birth_id">Pais de Nacimiento</label>
                                        <select class="form-select" id="country_birth_id" v-model="data.country_birth_id"  :class="{ 'is-invalid': errors.country_birth_id }" @change="(() => { data.ubigeo_code = null; data.ubigeo_birth_id = null; })" :disabled="data.validated">
                                            <option :value="c.id" v-for="(c, i) in countries" :key="i">{{ c.name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.country_birth_id">
                                            {{ errors.country_birth_id[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-4" v-if="data.country_birth_id == 1">
                                        <label class="form-label" for="ubigeo_code">Ubigeo de Nacimiento</label>
                                        <input type="text" v-model="data.ubigeo_code" class="form-control" id="ubigeo_code" :class="{ 'is-invalid': errors.ubigeo_code }" @blur="getUbigeoId()" :disabled="data.validated"/>
                                        <div class="invalid-feedback" v-if="errors.ubigeo_code">
                                            {{ errors.ubigeo_code[0] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 col-md-4 order-md-1 order-1">
                                <div class="d-flex justify-content-center">
                                    <div class="text-center user-img" style="width: 128px;">
                                        <div v-if="loadingImage" style="width: 100%; height: 128px;" class="d-flex justify-content-center align-items-center">
                                            <div class="spinner-border text-primary me-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                        <img alt="Charles Hall" :src="imageSrc" class="rounded-circle img-responsive mt-2" width="128" height="128" v-else/>
                                        <input type="file" id="file" class="d-none" @change="fileChanged" accept=".jpg, .jpeg, .png"/>
                                        <label for="file" id="uploadbtn" style="cursor: pointer;">
                                            <i class="fas fa-camera fa-2x mt-2" style="color: #2E86C1;"></i>
                                            Subir Foto
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="gender">Sexo</label>
                                <select class="form-select" id="gender" v-model="data.gender"  :class="{ 'is-invalid': errors.gender }" :disabled="data.validated">
                                    <option value="M">MASCULINO</option>
                                    <option value="F">FEMENINO</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.gender">
                                    {{ errors.gender[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="nationality_id">Nacionalidad</label>
                                <select class="form-select" id="nationality_id" v-model="data.nationality_id"  :class="{ 'is-invalid': errors.nationality_id }">
                                    <option :value="n.id" v-for="(n, i) in nationalities" :key="i">{{ n.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.nationality_id">
                                    {{ errors.nationality_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="civil_status">Estado Civil</label>
                                <select class="form-select" id="civil_status" v-model="data.civil_status"  :class="{ 'is-invalid': errors.civil_status }" @change="(() => (data.married_name = ''))">
                                    <option value="SOLTERO(A)">SOLTERO(A)</option>
                                    <option value="CASADO(A)">CASADO(A)</option>
                                    <option value="VIUDO(A)">VIUDO(A)</option>
                                    <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.civil_status">
                                    {{ errors.civil_status[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4" v-if="data.civil_status == 'CASADO(A)' && data.gender == 'F'">
                                <label class="form-label" for="married_name">Apellido de Casada</label>
                                <input type="text" v-model="data.married_name" class="form-control" id="married_name" :class="{ 'is-invalid': errors.married_name }"/>
                                <div class="invalid-feedback" v-if="errors.married_name">
                                    {{ errors.married_name[0] }}
                                </div>
                            </div>
                            <div class="mb-3" :class="{'col-md-4': (data.civil_status == 'CASADO(A)' && data.gender == 'F'), 'col-md-6': (data.civil_status != 'CASADO(A)' || data.gender != 'F')}">
                                <label class="form-label" for="direction">Ubicación de dirección</label>
                                <input type="text" v-model="data.ubigeo_address.ubigeo_fullname" class="form-control" id="direction" :class="{ 'is-invalid': errors.ubigeo_fullname }" style="cursor: pointer;" @click="showModalAddress(1)" readonly>
                                <div class="invalid-feedback" v-if="errors.ubigeo_fullname">
                                    {{ errors.ubigeo_fullname[0] }}
                                </div>
                            </div>
                            <div class="mb-3" :class="{'col-md-4': (data.civil_status == 'CASADO(A)' && data.gender == 'F'), 'col-md-6': (data.civil_status != 'CASADO(A)' || data.gender != 'F')}">
                                <label class="form-label" for="address">Dirección actual</label>
                                <input type="text" v-model="data.address" class="form-control" id="address" :class="{ 'is-invalid': errors.address }"/>
                                <div class="invalid-feedback" v-if="errors.address">
                                    {{ errors.address[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="cellphone">Celular</label>
                                <input type="text" v-model="data.cellphone" class="form-control" id="cellphone" :class="{ 'is-invalid': errors.cellphone }"/>
                                <div class="invalid-feedback" v-if="errors.cellphone">
                                    {{ errors.cellphone[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="phone">Telefono</label>
                                <input type="text" v-model="data.phone" class="form-control" id="phone" :class="{ 'is-invalid': errors.phone }"/>
                                <div class="invalid-feedback" v-if="errors.phone">
                                    {{ errors.phone[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="email">Correo electrónico</label>
                                <input type="email" v-model="data.email" class="form-control" id="email" :class="{ 'is-invalid': errors.email }"/>
                                <div class="invalid-feedback" v-if="errors.email">
                                    {{ errors.email[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="country_school_id">Pais del colegio</label>
                                <select class="form-select" id="country_school_id" v-model="data.country_school_id"  :class="{ 'is-invalid': errors.country_school_id }" @change="(() => {data.school_code = null; data.school_name = null; data.school_id = null; data.school_type_id = null})">
                                    <option :value="c.id" v-for="(c, i) in countries" :key="i">{{ c.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.country_school_id">
                                    {{ errors.country_school_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4" v-if="data.country_school_id != 1">
                                <label class="form-label" for="school_type_id">Tipo de colegio</label>
                                <select class="form-select" id="school_type_id" v-model="data.school_type_id"  :class="{ 'is-invalid': errors.school_type_id }">
                                    <option :value="s.id" v-for="(s, i) in school_types" :key="i">{{ s.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.school_type_id">
                                    {{ errors.school_type_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4" v-if="data.country_school_id == 1">
                                <label class="form-label" for="school_code">Código modular del colegio</label>
                                <input type="text" v-model="data.school_code" class="form-control" id="school_code" :class="{ 'is-invalid': errors.school_code }" @blur="getSchoolId()"/>
                                <div class="invalid-feedback" v-if="errors.school_code">
                                    {{ errors.school_code[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4" v-else>
                                <label class="form-label" for="school_name">Nombre del Colegio</label>
                                <input type="text" v-model="data.school_name" class="form-control" id="school_name" :class="{ 'is-invalid': errors.school_name }"/>
                                <div class="invalid-feedback" v-if="errors.school_name">
                                    {{ errors.school_name[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="graduation_year">Año de graduación</label>
                                <input type="text" v-model="data.graduation_year" class="form-control" id="graduation_year" :class="{ 'is-invalid': errors.graduation_year }"/>
                                <div class="invalid-feedback" v-if="errors.graduation_year">
                                    {{ errors.graduation_year[0] }}
                                </div>
                            </div>

                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="disabling_condition">Condición de Discapacidad</label>
                                <select class="form-select" id="disabling_condition" v-model="data.disabling_condition"  :class="{ 'is-invalid': errors.disabling_condition }">
                                    <option value="1">SI</option>
                                    <option value="0">NO</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.disabling_condition">
                                    {{ errors.disabling_condition[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4" v-if="data.disabling_condition == 1">
                                <label class="form-label" for="disability_id">Discapacidad</label>
                                <select class="form-select" id="disability_id" v-model="data.disability_id"  :class="{ 'is-invalid': errors.disability_id }">
                                    <option :value="n.id" v-for="(n, i) in disabilities" :key="i">{{ n.description }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.disability_id">
                                    {{ errors.disability_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="post_unu">Veces que postuló a la UNU</label>
                                <input type="text" v-model="data.post_unu" class="form-control" id="post_unu" :class="{ 'is-invalid': errors.post_unu }"/>
                                <div class="invalid-feedback" v-if="errors.post_unu">
                                    {{ errors.post_unu[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="post_others">Veces que postuló a otras universidades</label>
                                <input type="text" v-model="data.post_others" class="form-control" id="post_others" :class="{ 'is-invalid': errors.post_others }"/>
                                <div class="invalid-feedback" v-if="errors.post_others">
                                    {{ errors.post_others[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="mother_tongue">Lengua Materna</label>
                                <input type="text" v-model="data.mother_tongue" class="form-control" id="mother_tongue" :class="{ 'is-invalid': errors.mother_tongue }"/>
                                <div class="invalid-feedback" v-if="errors.mother_tongue">
                                    {{ errors.mother_tongue[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="ethnic_identity">Identidad étnica</label>
                                <select class="form-select" v-model="data.ethnic_identity"  :class="{ 'is-invalid': errors.ethnic_identity }" @change="(() => {data.school_code = null; data.school_name = null; data.school_id = null;})">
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
                                </select>
                                <div class="invalid-feedback" v-if="errors.ethnic_identity">
                                    {{ errors.ethnic_identity[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="native_language_id">Lengua nativa</label>
                                <select class="form-select" id="native_language_id" v-model="data.native_language_id"  :class="{ 'is-invalid': errors.native_language_id }">
                                    <option value="">NINGUNO</option>
                                    <option :value="n.id" v-for="(n, i) in native_languages" :key="i">{{ n.description }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.native_language_id">
                                    {{ errors.native_language_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="foreign_language_id">Lengua extranjera</label>
                                <select class="form-select" id="foreign_language_id" v-model="data.foreign_language_id"  :class="{ 'is-invalid': errors.foreign_language_id }">
                                    <option value="">NINGUNO</option>
                                    <option :value="n.id" v-for="(n, i) in foreign_languages" :key="i">{{ n.description }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.foreign_language_id">
                                    {{ errors.foreign_language_id[0] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" @click="update()">Modificar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addressIdModal" tabindex="-1" aria-labelledby="addressModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="addressModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-white">
                        <h6 class="modal-title" id="addressModalLabel">Ubicación de Dirección</h6>
                    </div>
                    <form @submit.prevent="getAddressContinue()">
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="department_index">Departamento</label>
                                    <select class="form-select" v-model="data.ubigeo_address.department_index"  :class="{ 'is-invalid': addressErrors.department_index }" @change="getProvinces(1)">
                                        <option v-for="(dr, i) in departmentsReniec" :key="i" :value="i">{{ dr.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="addressErrors.department_index">
                                        {{ addressErrors.department_index[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="province_index">Provincia</label>
                                    <select class="form-select" v-model="data.ubigeo_address.province_index"  :class="{ 'is-invalid': addressErrors.province_index }" @change="getDistricts(1)">
                                        <option v-for="(pr, i) in provincesReniec.provinces" :key="i" :value="i">{{ pr.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="addressErrors.province_index">
                                        {{ addressErrors.province_index[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="district_index">Distrito</label>
                                    <select class="form-select" v-model="data.ubigeo_address.district_index"  :class="{ 'is-invalid': addressErrors.district_index }">
                                        <option v-for="(dr, i) in districtsReniec.districts" :key="i" :value="i">{{ dr.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="addressErrors.district_index">
                                        {{ addressErrors.district_index[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary bg-green">Continuar</button>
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
import Decimal from 'decimal.js';

export default {
    name: "PostulantPersonComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {

        const document_types = ref([]);
        const departmentsReniec = ref([]);
        const provincesReniec = ref([]);
        const districtsReniec = ref([]);
        const countries = ref([]);
        const nationalities = ref([]);
        const disabilities = ref([]);
        const schools = ref([]);
        const native_languages = ref([]);
        const foreign_languages = ref([]);
        const school_types = ref([]);
        const loadingImage = ref(true);

        const imageSrc = computed(() => {
            if (data.value.photo_file) {
                return URL.createObjectURL(data.value.photo_file);
            }

            let key = Math.floor(Math.random() * (100000 - 1 + 1)) + 5;
            return data.value.photo_src + `?key=${key}`;
        });

        const data = ref({
            enrollment_id: null,
            document_type_id: null,
            document_number: null,
            first_surname: null,
            second_surname: null,
            name: null,
            cellphone: null,
            phone: null,
            email: null,
            ubigeo_address: {
                id: null,
                department_index: -1,
                province_index: -1,
                district_index: -1,
                ubigeo_fullname: '',
            },
            address: null,
            birthdate: null,
            gender: null,
            civil_status: null,
            married_name: null,
            country_birth_id: null,
            nationality_id: null,
            ubigeo_birth_id: null,
            ubigeo_code: null,
            disabling_condition: null,
            disability_id: null,
            country_school_id: null,
            school_id: null,
            school_type_id: null,
            school_code: null,
            school_name: null,
            graduation_year: null,
            post_unu: null,
            post_others: null,
            mother_tongue: null,
            ethnic_identity: null,
            native_language_id: null,
            foreign_language_id: null,
            photo_file: null,
            photo_src: null,
            image_key: null,
            validated: null,
        });

        const tableContainer = ref(null);
        const addressModal = ref(null);

        const $loading = useLoading();
        const errors = ref({});

        const addressErrors = ref([]);
        
        let modalAddress = null;

        onMounted(async () => {
            await getDepartmentsReniec();
            getDocumentType();
            getSchoolType();
            getCountries();
            getNationalities();
            getDisabilities();
            getSchools();
            getNativeLanguages();
            getForeignLanguages();
            await getData();
            modalAddress = new Modal(addressModal.value);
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

        const fileChanged = (e) => {
            data.value.photo_file = e.target.files[0];
            console.log(data.value.photo_file);
        };

        const getDocumentType = () => {
            axios.get("/registers/document-types/getDataEnable")
                .then((response) => {
                    document_types.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getSchoolType = () => {
            axios.get("/registers/school-types/alldata")
                .then((response) => {
                    school_types.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getDepartmentsReniec = async () => {
            await axios.get("/ubigeos/reniec/relations")
                .then((response) => {
                    departmentsReniec.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getCountries = () => {
            axios.get("/registers/countries/allDataEnable")
                .then((response) => {
                    countries.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getNationalities = () => {
            axios.get("/registers/nationalities/allDataEnable")
                .then((response) => {
                    nationalities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getDisabilities = () => {
            axios.get("/registers/disabilities/get-data-enable")
                .then((response) => {
                    disabilities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getSchools = () => {
            axios.get("/registers/schools/allDataEnable")
                .then((response) => {
                    schools.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getNativeLanguages = () => {
            axios.get("/registers/native-languages/getDataEnable")
                .then((response) => {
                    native_languages.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getForeignLanguages = () => {
            axios.get("/registers/foreign-languages/getDataEnable")
                .then((response) => {
                    foreign_languages.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getProvinces = (bool = 0) => {
            if(bool){
                data.value.ubigeo_address.province_index = -1;
                data.value.ubigeo_address.district_index = -1;
            }
            let i = data.value.ubigeo_address.department_index;
            provincesReniec.value = {};
            districtsReniec.value = {};
            if(i > -1){
                provincesReniec.value = departmentsReniec.value[i];
            }
        }

        const getDistricts = (bool = 0) => {
            if(bool) {
                data.value.ubigeo_address.district_index = -1;
            }
            let i = data.value.ubigeo_address.department_index;
            let j = data.value.ubigeo_address.province_index;
            districtsReniec.value = {};
            if(j > -1){
                districtsReniec.value = departmentsReniec.value[i].provinces[j];
            }
        }

        const showModalAddress = async (bool = 0) => {
            let districtId = data.value.ubigeo_address.id;
            let address = await findDistrictIndices(departmentsReniec.value, districtId);
            data.value.ubigeo_address.department_index = address.departmentIndex;
            data.value.ubigeo_address.province_index = address.provinceIndex;
            data.value.ubigeo_address.district_index = address.districtIndex;
            data.value.ubigeo_address.ubigeo_fullname = address.ubigeoFullname;
            getProvinces();
            getDistricts();
            if(bool) modalAddress.show();
        }

        const findDistrictIndices = async (departments, districtId) => {
            const result = {
                departmentIndex: -1,
                provinceIndex: -1,
                districtIndex: -1,
                ubigeoFullname: ''
            };

            await departments.some((department, departmentIndex) => {
                    return department.provinces.some((province, provinceIndex) => {
                    const districtIndex = province.districts.findIndex(district => district.id === districtId);
                    if (districtIndex !== -1) {
                        result.departmentIndex = departmentIndex;
                        result.provinceIndex = provinceIndex;
                        result.districtIndex = districtIndex;
                        result.ubigeoFullname = department.name + " / " + province.name + " / " + province.districts[districtIndex].name;
                        return true;
                    }
                });
            });

            return result;
        };

        const getUbigeoId = () => {
            let departments = departmentsReniec.value;
            let ubigeo_code = data.value.ubigeo_code;
            let ubigeo_id = null;

            departments.some(department => {
                return department.provinces.some(province => {
                const district = province.districts.find(district => district.code == ubigeo_code);
                    if (district) {
                        ubigeo_id = district.id;
                        return true;
                    }
                });
            });

            if(ubigeo_id) data.value.ubigeo_birth_id = ubigeo_id;
            else {
                data.value.ubigeo_birth_id = ubigeo_id;
                data.value.ubigeo_code = null;
            }
        }

        const getSchoolId = () => {
            let code = data.value.school_code;
            let school = schools.value.find(school => school.code == code);
            if(school){
                data.value.school_id = school.id;
                data.value.school_type_id = school.school_type_id;
                data.value.school_name = null;
            }else{
                data.value.school_id = null;
                data.value.school_code = null;
                data.value.school_type_id = null;
            }
        }
        
        const getData = async () => {
            loadingImage.value = true;
            const loader = loading(false, tableContainer.value);
            await axios
                .get(
                    "/preenrollments/postulants/" + props.enrollment_id + "/show-person"
                )
                .then((response) => {
                    data.value = response.data;
                    showModalAddress();
                    loader.hide();
                    loadingImage.value = false;
                }).catch((error) => {
                    loadingImage.value = false;
                    notyfError();
                    loader.hide();
                });
        };

        const getAddressContinue = () => {

            addressErrors.value = [];
            
            let i = data.value.ubigeo_address.department_index;
            let j = data.value.ubigeo_address.province_index;
            let k = data.value.ubigeo_address.district_index;

            if(i == -1) addressErrors.value.department_index = ['seleccione una opción'];
            if(j == -1) addressErrors.value.province_index = ['seleccione una opción'];
            if(k == -1) addressErrors.value.district_index = ['seleccione una opción'];
            
            if(i == -1 || j == -1 || k == -1) return;

            let department = departmentsReniec.value[i];
            let province = department.provinces[j];
            let district = province.districts[k];

            data.value.ubigeo_address.id = district.id;
            data.value.ubigeo_address.ubigeo_fullname = department.name + " / " + province.name + " / " + district.name;
            
            modalAddress.hide();
        }

        const update = () => {
            let person = data.value;
            person['ubigeo_address_id'] = data.value.ubigeo_address.id;

            const loader = loading(false, tableContainer.value);
            axios.post("/preenrollments/postulants/update-person", person, {headers : {'content-type': 'multipart/form-data'}})
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };


        return {
            data,
            document_types,
            departmentsReniec,
            provincesReniec,
            districtsReniec,
            countries,
            nationalities,
            disabilities,
            native_languages,
            foreign_languages,
            school_types,
            errors,
            addressErrors,
            tableContainer,
            addressModal,
            imageSrc,
            loadingImage,
            fileChanged,
            showModalAddress,
            getProvinces,
            getDistricts,
            getAddressContinue,
            getUbigeoId,
            getSchoolId,
            update,
        };
    },
};
</script>
