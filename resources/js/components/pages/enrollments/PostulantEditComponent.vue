<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h4><strong>PROCESO {{ convocatory.fullname }} / INSCRIPCIÓN</strong></h4>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Postulantes</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="document_type_id">Tipo de Documento</label>
                                <select class="form-select" v-model="data.document_type_id"  :class="{ 'is-invalid': errors.document_type_id }">
                                    <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.document_type_id">
                                    {{ errors.document_type_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="document_number">Número de Documento</label>
                                <input type="text" v-model="data.document_number" class="form-control" id="document_number" :class="{ 'is-invalid': errors.document_number }"/>
                                <div class="invalid-feedback" v-if="errors.document_number">
                                    {{ errors.document_number[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="first_surname">Apellido Paterno</label>
                                <input type="text" v-model="data.first_surname" class="form-control" id="first_surname" :class="{ 'is-invalid': errors.first_surname }"/>
                                <div class="invalid-feedback" v-if="errors.first_surname">
                                    {{ errors.first_surname[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="second_surname">Apellido Materno</label>
                                <input type="text" v-model="data.second_surname" class="form-control" id="second_surname" :class="{ 'is-invalid': errors.second_surname }"/>
                                <div class="invalid-feedback" v-if="errors.second_surname">
                                    {{ errors.second_surname[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="name">Nombres</label>
                                <input type="text" v-model="data.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                <div class="invalid-feedback" v-if="errors.name">
                                    {{ errors.name[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="direction">Ubicación de dirección</label>
                                <input type="text" v-model="data.ubigeo_address.ubigeo_fullname" class="form-control" id="direction" :class="{ 'is-invalid': errors.ubigeo_fullname }" @click="showModalAddress(1)" readonly>
                                <div class="invalid-feedback" v-if="errors.ubigeo_fullname">
                                    {{ errors.ubigeo_fullname[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="address">Dirección actual</label>
                                <input type="text" v-model="data.address" class="form-control" id="address" :class="{ 'is-invalid': errors.address }"/>
                                <div class="invalid-feedback" v-if="errors.address">
                                    {{ errors.address[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="birthdate">Fecha de Nacimiento</label>
                                <input type="date" v-model="data.birthdate" class="form-control" id="birthdate" :class="{ 'is-invalid': errors.birthdate }"/>
                                <div class="invalid-feedback" v-if="errors.birthdate">
                                    {{ errors.birthdate[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="civil_status">Estado Civil</label>
                                <select class="form-select" v-model="data.civil_status"  :class="{ 'is-invalid': errors.civil_status }">
                                    <option value="SOLTERO(A)">SOLTERO(A)</option>
                                    <option value="CASADO(A)">CASADO(A)</option>
                                    <option value="VIUDO(A)">VIUDO(A)</option>
                                    <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.civil_status">
                                    {{ errors.civil_status[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="document_type_id">Apellido de Casada</label>
                                <input type="text" v-model="data.married_name" class="form-control" id="married_name" :class="{ 'is-invalid': errors.married_name }"/>
                                <div class="invalid-feedback" v-if="errors.married_name">
                                    {{ errors.married_name[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="gender">Sexo</label>
                                <select class="form-select" v-model="data.gender"  :class="{ 'is-invalid': errors.gender }">
                                    <option value="M">MASCULINO</option>
                                    <option value="F">FEMENINO</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.gender">
                                    {{ errors.gender[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="country_birth_id">Pais de Nacimiento</label>
                                <select class="form-select" v-model="data.country_birth_id"  :class="{ 'is-invalid': errors.country_birth_id }">
                                    <option :value="c.id" v-for="(c, i) in countries" :key="i">{{ c.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.country_birth_id">
                                    {{ errors.country_birth_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="nationality_id">Nacionalidad</label>
                                <select class="form-select" v-model="data.nationality_id"  :class="{ 'is-invalid': errors.nationality_id }">
                                    <option :value="n.id" v-for="(n, i) in nationalities" :key="i">{{ n.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.nationality_id">
                                    {{ errors.nationality_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="ubigeo_code">Ubigeo de Nacimiento</label>
                                <input type="text" v-model="data.ubigeo_code" class="form-control" id="ubigeo_code" :class="{ 'is-invalid': errors.ubigeo_code }" @blur="getUbigeoId()"/>
                                <div class="invalid-feedback" v-if="errors.ubigeo_code">
                                    {{ errors.ubigeo_code[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3" :class="{'col-md-6': data.disabling_condition == 1, 'col-md-12': data.disabling_condition == 0}">
                                <label class="form-label" for="disabling_condition">Condición de Discapacidad</label>
                                <select class="form-select" v-model="data.disabling_condition"  :class="{ 'is-invalid': errors.disabling_condition }">
                                    <option value="1">SI</option>
                                    <option value="0">NO</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.disabling_condition">
                                    {{ errors.disabling_condition[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-6" v-if="data.disabling_condition == 1">
                                <label class="form-label" for="disability_id">Discapacidad</label>
                                <select class="form-select" v-model="data.disability_id"  :class="{ 'is-invalid': errors.disability_id }">
                                    <option :value="n.id" v-for="(n, i) in disabilities" :key="i">{{ n.description }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.disability_id">
                                    {{ errors.disability_id[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label class="form-label" for="country_school_id">Pais del colegio</label>
                                <select class="form-select" v-model="data.country_school_id"  :class="{ 'is-invalid': errors.country_school_id }" @change="(() => {data.school_code = null; data.school_name = null; data.school_id = null;})">
                                    <option :value="c.id" v-for="(c, i) in countries" :key="i">{{ c.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.country_school_id">
                                    {{ errors.country_school_id[0] }}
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
                        </div>
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="post_unu">Veces que postuló a la UNU</label>
                                <input type="text" v-model="data.post_unu" class="form-control" id="post_unu" :class="{ 'is-invalid': errors.post_unu }"/>
                                <div class="invalid-feedback" v-if="errors.post_unu">
                                    {{ errors.post_unu[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label" for="post_others">Veces que postuló a otras universidades</label>
                                <input type="text" v-model="data.post_others" class="form-control" id="post_others" :class="{ 'is-invalid': errors.post_others }"/>
                                <div class="invalid-feedback" v-if="errors.post_others">
                                    {{ errors.post_others[0] }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
                                <select class="form-select" v-model="data.native_language_id"  :class="{ 'is-invalid': errors.native_language_id }">
                                    <option value="">NINGUNO</option>
                                    <option :value="n.id" v-for="(n, i) in native_languages" :key="i">{{ n.description }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.native_language_id">
                                    {{ errors.native_language_id[0] }}
                                </div>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="foreign_language_id">Lengua extranjera</label>
                                <select class="form-select" v-model="data.foreign_language_id"  :class="{ 'is-invalid': errors.foreign_language_id }">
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
                        <button class="btn btn-primary">Modificar</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="card-actions float-end" @click="showModalDeposit(1)" style="cursor: pointer;">
                                    <vue-feather
                                        type="plus-circle"
                                    ></vue-feather>
                                </div>
                                <h5 class="card-title mb-0">Depositos</h5>
                            </div>
                            <div class="card-body">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Concepto</th>
                                            <th>Cuenta</th>
                                            <th>Fecha</th>
                                            <th class="text-end">Monto</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(d, i) in deposit_enrollment" :key="i">
                                            <td class="table-action" @click="deleteDeposit(d.id)" style="cursor: pointer;">
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather> 
                                            </td>
                                            <td>{{ d.payment_concept.description }}</td>
                                            <td>{{ d.account.payment_entity.name + " - " + d.account.value }}</td>
                                            <td>{{ d.payment_date }}</td>
                                            <td class="text-end">S/ {{ d.amount_deposited }}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="4" class="text-end">Total </th>
                                            <th class="text-end">S/ {{ totalAmount }}</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <h5 class="card-title mb-0">Carrera Profesional</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="mt-3 col-md-6">
                                        <label class="form-label" for="headquarter_id">Sede o Filial</label>
                                        <select class="form-select" v-model="data.headquarter_id" :class="{ 'is-invalid': errors.headquarter_id }" @change="getCareers(1)">
                                            <option v-for="(h, i) in headquarters" :key="i" :value="h.id">{{ h.name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.headquarter_id">
                                            {{ errors.headquarter_id[0] }}
                                        </div>
                                    </div>
                                    <div class="mt-3 col-md-6">
                                        <label class="form-label" for="document_type_id">Carrera profesional</label>
                                        <select class="form-select" v-model="data.convocatory_modality_vacancy_id" :class="{ 'is-invalid': errors.convocatory_modality_vacancy_id }">
                                            <option v-for="(c, i) in careers" :key="i" :value="c.id">{{ c.name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.convocatory_modality_vacancy_id">
                                            {{ errors.convocatory_modality_vacancy_id[0] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-end">
                                <button class="btn btn-primary" @click="showModalDeposit(2)">Modificar</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card">
                            <form @submit.prevent="storeEnrollment()">
                                <div class="card-header pb-0">
                                    <h5 class="card-title mb-0">Inscripción</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="mt-3 col-md-4">
                                            <label class="form-label" for="convocatory_modality_id">Modalidad</label>
                                            <select class="form-select" v-model="data.convocatory_modality_id" :class="{ 'is-invalid': errors.convocatory_modality_id }" disabled> <!--@change="getPaymentTypesAndPlaces(1)"-->
                                                <option v-for="(m, i) in modalities" :key="i" :value="m.cm_id" disabled>{{ m.name }}</option>
                                            </select>
                                            <div class="invalid-feedback" v-if="errors.convocatory_modality_id">
                                                {{ errors.convocatory_modality_id[0] }}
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
                                            <select class="form-select" v-model="data.convocatory_modality_place_id" :class="{ 'is-invalid': errors.convocatory_modality_place_id }">
                                                <option v-for="(p, i) in places" :key="i" :value="p.cmp_id">{{ p.name }}</option>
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
                                        <div class="mt-3 col-md-6">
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
                                        <div class="mt-3 col-md-6">
                                            <label class="form-label" for="description">Descripción</label>
                                            <input type="text" v-model="data.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                            <div class="invalid-feedback" v-if="errors.description">
                                                {{ errors.description[0] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <button class="btn btn-primary">Modificar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- <div class="col-md-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="card-actions float-end">
                                    <vue-feather
                                        type="plus-circle"
                                    ></vue-feather>
                                </div>
                                <h5 class="card-title mb-0">Requisitos</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Descripción</th>
                                            <th class="text-center">Archivo</th>
                                            <th class="text-center" colspan="2">Operación</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>AdminKit Demo Theme Customization</td>
                                            <td class="text-center">2</td>
                                            <td class="table-action text-center">
                                                <a href="#">
                                                    <vue-feather
                                                        type="edit-2"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                            <td class="table-action text-center">
                                                <a href="#">
                                                    <vue-feather
                                                        type="trash-2"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Monthly Subscription </td>
                                            <td class="text-center">3</td>
                                            <td class="table-action text-center">
                                                <a href="#">
                                                    <vue-feather
                                                        type="edit-2"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                            <td class="table-action text-center">
                                                <a href="#">
                                                    <vue-feather
                                                        type="trash-2"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Additional Service</td>
                                            <td class="text-center">1</td>
                                            <td class="table-action text-center">
                                                <a href="#">
                                                    <vue-feather
                                                        type="edit-2"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                            <td class="table-action text-center">
                                                <a href="#">
                                                    <vue-feather
                                                        type="trash-2"
                                                    ></vue-feather>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> -->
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

        <div class="modal fade" id="depositIdModal" tabindex="-1" aria-labelledby="depositModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="depositModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-white">
                        <h6 class="modal-title" id="depositModalLabel">Agregar deposito</h6>
                    </div>
                    <form @submit.prevent="typeAddDeposit == 1 ? storeDeposit() : updateCareer()">
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="payment_entity_id" class="form-label">Entidad de pago</label>
                                    <select class="form-select" id="payment_entity_id" name="payment_entity_id"  v-model="deposit.payment_entity_id" @change="getAccounts()">
                                        <option v-for="(pe, i) in payment_entities" :value="pe.id" :key="i">{{ pe.name }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="account_id" class="form-label">Cuenta de pago</label>
                                    <select class="form-select" id="account_id" name="account_id"  v-model="deposit.account_id">
                                        <option v-for="(a, i) in accounts" :value="a.id" :key="i">{{ a.value }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="payment_date" class="form-label">Fecha de pago</label>
                                    <input type="date" class="form-control" :class="{'is-invalid': errors.payment_date}" id="payment_date" name="payment_date" v-model="deposit.payment_date"/>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="movement_number" class="form-label">Número de movimiento</label>
                                    <input type="text" class="form-control" :class="{'is-invalid': errors.movement_number}" id="movement_number" name="movement_number" v-model="deposit.movement_number"/>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary bg-green">{{ typeAddDeposit == 1 ? "Agregar" : "Modificar"}}</button>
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
    name: "PostulantComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {

        const enrollments = ref([]);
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
        const deposit_enrollment = ref([]);
        const payment_entities = ref([]);
        const accounts = ref([]);
        const modalities = ref([]);
        const payment_types = ref([]);
        const places = ref([]);
        const headquarters = ref([]);
        const careers = ref([]);

        const totalAmount = computed(() => {
            let deposits = deposit_enrollment.value;
            let total = deposits.reduce((total, d) => {
                return new Decimal(total).plus(d.amount_deposited);
            }, 0);
            return new Decimal(total).toFixed(2);
        });

        const deposit = ref({
            payment_entity_id: null,
            account_id: null,
            payment_date: null,
            movement_number: null
        });

        const typeAddDeposit = ref(0);

        const data = ref({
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
            school_code: null,
            school_name: null,
            graduation_year: null,
            post_unu: null,
            post_others: null,
            mother_tongue: null,
            ethnic_identity: null,
            native_language_id: null,
            foreign_language_id: null,
            university_origin: 0,
            cycle: null,
            university_type: null,
            university: null,
            convocatory_modality_id: null,
            payment_type_id: null,
            convocatory_modality_place_id: null,
            preparation: null,
            description: null,
            headquarter_id: null,
            convocatory_modality_vacancy_id: null
        });

        const tableContainer = ref(null);
        const addressModal = ref(null);
        const depositModal = ref(null);

        const $loading = useLoading();
        const errors = ref({});

        const addressErrors = ref([]);
        
        let thisModal = null;
        let modalAddress = null;
        let modalDeposit = null;

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            await getDocumentType();
            await getDepartmentsReniec();
            await getCountries();
            await getNationalities();
            await getDisabilities();
            await getSchools();
            await getNativeLanguages();
            await getForeignLanguages();
            await getPaymentEntities();
            await getModalities();
            await getHeadquarters();
            await getData();
            loader.hide();
            modalAddress = new Modal(addressModal.value);
            modalDeposit = new Modal(depositModal.value);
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

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getDocumentType = async () => {
            await axios.get("/registers/document-types/getDataEnable")
                .then((response) => {
                    document_types.value = response.data;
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

        const getCountries = async () => {
            await axios.get("/registers/countries/allDataEnable")
                .then((response) => {
                    countries.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getNationalities = async () => {
            await axios.get("/registers/nationalities/allDataEnable")
                .then((response) => {
                    nationalities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getDisabilities = async () => {
            await axios.get("/registers/disabilities/get-data-enable")
                .then((response) => {
                    disabilities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getSchools = async () => {
            await axios.get("/registers/schools/allDataEnable")
                .then((response) => {
                    schools.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getNativeLanguages = async () => {
            await axios.get("/registers/native-languages/getDataEnable")
                .then((response) => {
                    native_languages.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getForeignLanguages = async () => {
            await axios.get("/registers/foreign-languages/getDataEnable")
                .then((response) => {
                    foreign_languages.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getModalities = async () => {
            await axios.get("/opening/convocatories/" + props.convocatory.id + "/getmodalities")
                .then((response) => {
                    modalities.value = Object.values(response.data);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getPaymentEntities = async () => {
            await axios.get("/payments/payment-entities/get-accounts-actived")
                .then((response) => {
                    payment_entities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getHeadquarters = async () => {
            await axios.get("/api/modality/vacancies/" + data.value.convocatory_modality_id + "/getalldata")
                .then((response) => {
                    headquarters.value = Object.values(response.data);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getCareers = async (bool = 0) => {
            if(bool) data.value.convocatory_modality_vacancy_id = null;
            let h_id = data.value.headquarter_id;
            let headquarter = headquarters.value.find(h => h.id == h_id);
            careers.value = headquarter.careers;
        }

        const getAccounts = () => {
            let id = deposit.value.payment_entity_id;
            let payment_entity = payment_entities.value.find(pe => pe.id == id);
            accounts.value = payment_entity.accounts;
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
            let address = findDistrictIndices(departmentsReniec.value, districtId);
            data.value.ubigeo_address.department_index = address.departmentIndex;
            data.value.ubigeo_address.province_index = address.provinceIndex;
            data.value.ubigeo_address.district_index = address.districtIndex;
            data.value.ubigeo_address.ubigeo_fullname = address.ubigeoFullname;
            getProvinces();
            getDistricts();
            if(bool) modalAddress.show();
        }

        const findDistrictIndices = (departments, districtId) => {
            const result = {
                departmentIndex: -1,
                provinceIndex: -1,
                districtIndex: -1,
                ubigeoFullname: ''
            };

            departments.some((department, departmentIndex) => {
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
                data.value.school_name = null;
            }else{
                data.value.school_id = null;
                data.value.school_code = null;
            }
        }

        const showModalDeposit = (type) => {
            typeAddDeposit.value = type;
            deposit.value.payment_entity_id = null;
            deposit.value.account_id = null;
            deposit.value.payment_date = null;
            deposit.value.movement_number = null;
            modalDeposit.show();
        }

        const getPaymentTypesAndPlaces = async (bool = 0) => {
            if(bool) {
                data.value.payment_type_id = null;
                data.value.convocatory_modality_place_id = null;
                careers.value = [];
                data.value.headquarter_id = null;
                data.value.convocatory_modality_vacancy_id = null;
            }
            
            let cm_id = data.value.convocatory_modality_id;
            let modality = modalities.value.find(m => m.cm_id == cm_id);
            data.value.university_origin = modality.university_origin;
            payment_types.value = modality.payment_types;
            places.value = modality.places;

            if(data.value.university_origin == 0){
                data.value.university_type = null;
                data.value.cycle = null;
                data.value.university = null;
            }

            await getHeadquarters();
        }

        const storeDeposit = () => {
            //save deposits
        }

        const updateCareer = () => {
            //updated with deposits
        }

        const storeEnrollment = () => {

        }

        const deleteDeposit = (id) => {
            Swal.fire({
                title: "Seguro que desea eliminar?",
                text: "No podrás revertir esto!",
                icon: "warning",
                showCancelButton: true,
                showConfirmButton: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Confirmar",
                reverseButtons: true,
            }).then((result) => {
                if (result.value) {
                    // const loader = loading(false, tableContainer.value);
                    // axios
                    //     .delete("/registers/areas/" + id)
                    //     .then((response) => {
                    //         clear();
                    //         getData();
                    //         notyfSuccess(response.data.message);
                    //         loader.hide();
                    //     })
                    //     .catch((error) => {
                    //         notyfError();
                    //         loader.hide();
                    //     });
                }
            });
        }
        
        const getData = async () => {
            let bool = 0;
            await axios
                .get(
                    "/enrollments/postulants/" + props.enrollment_id + "/show"
                )
                .then((response) => {
                    let resp = response.data;
                    data.value = resp.data;
                    deposit_enrollment.value = resp.deposits;
                    bool = 1;
                }).catch((error) => {
                    notyfError();
                });

            if(bool){
                await showModalAddress();
                await getPaymentTypesAndPlaces();
                await getCareers();
            }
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

        return {
            enrollments,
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
            deposit_enrollment,
            payment_entities,
            accounts,
            modalities,
            payment_types,
            headquarters,
            careers,
            places,
            deposit,
            typeAddDeposit,
            totalAmount,
            errors,
            addressErrors,
            tableContainer,
            addressModal,
            depositModal,
            showModalAddress,
            showModalDeposit,
            getProvinces,
            getDistricts,
            getAddressContinue,
            getUbigeoId,
            getSchoolId,
            deleteDeposit,
            getAccounts,
            getPaymentTypesAndPlaces,
            getCareers,
            updateCareer,
            storeDeposit,
            storeEnrollment,
        };
    },
};
</script>
