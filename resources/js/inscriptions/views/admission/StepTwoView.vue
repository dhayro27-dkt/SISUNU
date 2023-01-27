<template>
    <div>
        <p><strong class="text-white">DATOS PERSONALES</strong></p>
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
                                <label for="first_surname" class="form-label">Primer apellido</label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.first_surname}" id="first_surname" name="first_surname" placeholder=""/>
                                <span class="invalid-feedback">{{ errors.first_surname }}</span>
                            </div>
                        </template>
                        <template v-else>
                            <div class="mb-3 col-md-4">
                                <label for="first_surname" class="form-label">Primer apellido</label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.first_surname}" id="first_surname" name="first_surname" placeholder="" />
                                <span class="invalid-feedback">{{ errors.first_surname }}</span>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label for="second_surname" class="form-label">Segundo apellido</label>
                                <Field type="text" class="form-control" :class="{'is-invalid': errors.second_surname}" id="second_surname" name="second_surname" placeholder="" />
                                <span class="invalid-feedback">{{ errors.second_surname }}</span>
                            </div>
                        </template>
                        <div class="mb-3" :class="{'col-md-4': !data.only_one_surname, 'col-md-6': data.only_one_surname}">
                            <label for="name" class="form-label">Nombres</label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.name}" name="name" id="name" placeholder="" />
                            <span class="invalid-feedback">{{ errors.name }}</span>
                        </div>
                        <div class="mb-3" :class="{'col-md-6': (data.civil_status != 'CASADO(A)' || data.gender != 'F'), 'col-md-4': (data.civil_status == 'CASADO(A)' || data.gender == 'F')}">
                            <label for="civil_status" class="form-label">Estado Civil</label>
                            <Field as="select" v-model="data.civil_status" class="form-select" :class="{'is-invalid': errors.civil_status}" name="civil_status" id="civil_status">
                                <option value="">ELIGE</option>
                                <option value="SOLTERO(A)">SOLTERO(A)</option>
                                <option value="CASADO(A)">CASADO(A)</option>
                                <option value="VIUDO(A)">VIUDO(A)</option>
                                <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>s
                            </Field>
                            <span class="invalid-feedback">{{ errors.civil_status }}</span>
                        </div>
                        <div class="mb-3" :class="{'col-md-6': (data.civil_status != 'CASADO(A)' || data.gender != 'F'), 'col-md-4': (data.civil_status == 'CASADO(A)' || data.gender == 'F')}">
                            <label for="gender" class="form-label">Sexo</label>
                            <Field as="select" v-model="data.gender" class="form-select" name="gender" id="gender" :class="{'is-invalid': errors.gender}">
                                <option value="">ELIGE</option>
                                <option value="M">MASCULINO</option>
                                <option value="F">FEMENINO</option>
                            </Field>
                            <span class="invalid-feedback">{{ errors.gender }}</span>
                        </div>
                        <div class="mb-3 col-md-4" v-if="data.civil_status == 'CASADO(A)' && data.gender == 'F'">
                            <label for="married_name" class="form-label">Apellido de casada</label>
                            <Field class="form-control" :class="{'is-invalid': errors.married_name}" name="married_name" id="married_name" />
                            <span class="invalid-feedback">{{ errors.married_name }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="birthdate" class="form-label">Fecha de nacimiento</label>
                            <Field type="date" class="form-control" :class="{'is-invalid': errors.birthdate}" name="birthdate" id="birthdate" placeholder="" />
                            <span class="invalid-feedback">{{ errors.birthdate }}</span>
                        </div>
                        <div class="mb-3 col-md-8">
                            <label for="birthplace" class="form-label">Lugar de nacimiento</label>
                            <Field type="text" class="form-control birthplace" :class="{'is-invalid': errors.birthplace}" v-model="data.birthplace" name="birthplace" id="birthplace" placeholder="" @click="showModal()" readonly/>
                            <span class="invalid-feedback">{{ errors.birthplace }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="telephone" class="form-label">Tefelono</label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.telephone}" name="telephone" id="telephone" placeholder="" />
                            <span class="invalid-feedback">{{ errors.telephone }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="cellphone" class="form-label">Celular</label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.cellphone}" name="cellphone" id="cellphone" placeholder="" />
                            <span class="invalid-feedback">{{ errors.cellphone }}</span>
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.email}" name="email" id="email" placeholder="" />
                            <span class="invalid-feedback">{{ errors.email }}</span>
                        </div>
                        <div class="mb-3 col-md-12">
                            <label for="address" class="form-label">Dirección</label>
                            <Field type="text" class="form-control" :class="{'is-invalid': errors.address}" name="address" id="address" placeholder="" />
                            <span class="invalid-feedback">{{ errors.address }}</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'admission-step-one'}">Anterior</router-link>
                        <button class="btn bg-green">Continuar</button>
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
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="country_id" class="form-label">Pais</label>
                                <select class="form-select" v-model="birthplace.country_id" id="country_id" @change="getDataName()">
                                    <option v-for="(c, i) in countries" :value="c.id" :key="i">{{ c.name }}</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="nationality_id" class="form-label">Nacionalidad</label>
                                <select class="form-select" id="nationality_id" v-model="birthplace.nationality_id" @change="getDataName(0)">
                                    <option v-for="(n, i) in nationalities" :value="n.id" :key="i">{{ n.name }}</option>
                                </select>
                            </div>
                            <template v-if="birthplace.country_id == 1">
                            <div class="mb-3 col-md-12">
                                <label for="state" class="form-label">Ubigeo de nacimiento del DNI</label>
                                <input type="text" class="form-control" id="state" placeholder="" v-model="birthplace.ubigeo_code"/>
                            </div>
                            <div class="mb-3 col-md-12">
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
                        <button type="submit" class="btn btn-primary bg-green" @click="getDataBirthplace()">Continuar</button>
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

export default {
    name: 'StepTwoView',
    components: {
        Form,
        Field
    },
    setup(){
        const store = useStore();
        const countries = computed(() => store.state.countries);
        const nationalities = computed(() => store.state.nationalities);
        const document_number = ref(null);
        const document_type = ref(null);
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
            name: '',
            first_surname: '',
            second_surname: '',
            civil_status: '',
            married_name: '',
            only_one_surname: undefined,
            gender: '',
            birthdate: '',
            edad: '',
            country_birth_id: '',
            ubigeo_birth_id: '',
            ubigeo_birth_code: '',
            birthplace: '',
            nationality_id: '',
            ubigeo_address_id: '',
            discapacity: '',
            cellphone: '',
            telephone: '',
            email_personal: '',
            address: '',
        });
        let thisModal = null;

        onMounted(() => {
            thisModal = new Modal(birthplaceModal.value);
            data.value = store.state.data_steptwo;
            document_number.value = store.state.data_stepone.document_number;
            document_type.value = store.state.data_stepone.document_type_abbreviation;
            store.dispatch("getCountries");
            store.dispatch("getNationalities");
        });

        const showModal = () => {
            birthplace.value.country_id = data.value.country_birth_id;
            birthplace.value.nationality_id = data.value.nationality_id;
            birthplace.value.ubigeo_id = data.value.ubigeo_birth_id;
            thisModal.show();
        };

        const schema = yup.object().shape({
            only_one_surname: yup.boolean(),
            first_surname: yup.string().required('El primer apellido es obligatorio'),
            second_surname: yup.string().when("only_one_surname", {
                is: null || undefined,
                then: (schema) => schema.required('El segundo apellido es obligatorio'),
            }),
            name: yup.string().required('El nombre es obligatorio'),
            civil_status: yup.string().required('El estado civil es obligatorio'),
            birthdate: yup.string().required('La fecha de cumpleaños es obligatorio'),
            birthplace: yup.string().required('El lugar de nacimiento es obligatorio'),
            gender: yup.string().required('El sexo es obligatorio'),
            telephone: yup.number().min(9, 'El número no debe ser menor que 9').required('El número de telefono es obligatorio').typeError("Ingrese un número válido"),
            cellphone: yup.number().min(9, 'El número no debe ser menor que 9').required('El número de celular es obligatorio').typeError("Ingrese un número válido"),
            email: yup.string().required('El correo electrónico es obligatorio').email('Ingrese un correo electrónico válido'),
            address: yup.string().required('La dirección actual es obligatorio'),
        });

        const showError = (message) => {
            notyf.error({
                message: message,
                position: {
                    x: "right",
                    y: "top",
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
                axios.get("/api/ubigeos/reniec/getDataByCode/", {code: code})
                    .then((response) => {
                        data.value.country_birth_id = country_id;
                        data.value.nationality_id = nationality_id;
                        data.value.ubigeo_birth_id = response.data.id;
                        data.value.ubigeo_birth_code = response.data.code;
                        data.value.birthplace = country_name + " | " + nationality_name + " | " + response.data.department + " | " + response.data.province + " | " + response.data.district;
                        thisModal.hide();
                    }).catch((error) => {
                        if(error.response.status == 403) showError(error.response.data.message);
                        console.log(error);
                    });
            }else if(country_id && country_id != 1 && nationality_id){
                    data.value.country_birth_id = country_id;
                    data.value.nationality_id = nationality_id;
                    data.value.birthplace = country_name + " | " + nationality_name;
                    thisModal.hide();
            }else{
                showError("Ingrese todos los datos solicitados");
            }
        };

        const getDataName = (i = 1) => {
            birthplace.value.ubigeo_code = '';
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

        const onSubmit = () => {
            console.log("probando validaciones");
        };

        return {
            data,
            countries,
            nationalities,
            document_number,
            document_type,
            birthplaceModal,
            birthplace,
            thisModal,
            schema,
            getDataBirthplace,
            getDataName,
            showModal,
            onSubmit,
        };
    }
}
</script>

<style scoped>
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
        border: 2px solid #000;
    }

    .card .card-header{
        background: #000;
    }

    .birthplace{
        cursor: pointer;
    }
</style>
