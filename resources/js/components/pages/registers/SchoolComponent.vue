<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Colegios</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <button class="btn btn-primary mb-3" @click="showModal(0)">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button>
            </div>

            <div class="col-7 col-md-6">
                <div class="input-group mb-3 d-flex justify-content-end">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false" data-bs-auto-close="outside">
                            Buscar
                        </button>
                        <form class="dropdown-menu dropdown-menu-end p-4" @submit.prevent="search">
                            <p>Buscar por cualquiera de los campos...</p>
                            <div class="row">
                                <div class="form-group mb-3 col-md-4">
                                    <input type="text" v-model="school.code" class="form-control" id="code_search" placeholder="Código modular">
                                </div>
                                <div class="form-group mb-3 col-md-8">
                                    <input type="text" v-model="school.name" class="form-control" id="code_search" placeholder="Nombre colegio">
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <select class="form-select" @change="getProvinces()" v-model="indices.department">
                                        <option value="-1">ELIGE</option>
                                        <option v-for="(dep, i) in departments" :value="i" :key="i">{{dep.name}}</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <!-- <input type="text" v-model="school.province" class="form-control" id="province_search" placeholder="Provincia"> -->
                                    <select class="form-select" @change="getDistricts()" v-model="indices.province">
                                        <option value="-1">ELIGE</option>
                                        <option v-for="(province, j) in provinces.provinces" :value="j" :key="j">{{ province.name }}</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <!-- <input type="text" v-model="school.district" class="form-control" id="district_search" placeholder="Distrito"> -->
                                    <select class="form-select" v-model="school.ubigeo.id">
                                        <option value="">ELIGE</option>
                                        <option v-for="(district, k) in districts.districts" :value="district.id" :key="k">{{ district.name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-search"></i> Buscar</button>
                            </div>
                        </form>

                    </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>Código Modular</th>
                                        <th>Nombre del colegio</th>
                                        <th>Nivel</th>
                                        <th>Tipo de Colegio</th>
                                        <th>Latitud / Longitud</th>
                                        <th>Departmento / Provincia / Distrito</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(school, i) in schools"
                                        :key="i"
                                    >
                                        <td> {{ school.code }} </td>
                                        <td> {{ school.name }} </td>
                                        <td> {{ school.level }} </td>
                                        <td> {{ school.school_type.name }} </td>
                                        <td> {{ school.latitude }} / {{ school.longitude }} </td>
                                        <td> {{ school.ubigeo.department }} / {{ school.ubigeo.province }} / {{ school.ubigeo.district }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="school.state == 1">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, school, i)
                                                "
                                            >
                                                <vue-feather
                                                    type="edit-2"
                                                ></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a
                                                href="#"
                                                title="Eliminar"
                                                @click.prevent="
                                                    destroy(school.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="schools.length == 0">
                                        <td colspan="6" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="schoolIdModal" tabindex="-1" aria-labelledby="schoolModalLabel" aria-hidden="true" ref="schoolModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form
                        @submit.prevent="
                            condition
                                ? update()
                                : store()
                        "
                        ref="formContainer"
                    >
                        <div class="modal-header">
                            <h5 class="modal-title" id="schoolModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} Colegio</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-4">
                                    <label for="code" class="form-label">Código Modular</label>
                                    <input type="text" v-model="school.code" class="form-control" id="code" :class="{ 'is-invalid': errors.code }"/>
                                    <div class="invalid-feedback" v-if="errors.code">
                                        {{ errors.code[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-8">
                                    <label for="name" class="form-label">Nombre del colegio</label>
                                    <input type="text" v-model="school.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                    <div class="invalid-feedback" v-if="errors.name">
                                        {{ errors.name[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="level" class="form-label">Nivel</label>
                                    <input type="text" v-model="school.level" class="form-control" id="level" :class="{ 'is-invalid': errors.level }"/>
                                    <div class="invalid-feedback" v-if="errors.level">
                                        {{ errors.level[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="type_school" class="form-label">Tipo de colegio</label>
                                    <select class="form-select" v-model="school.school_type_id"  :class="{ 'is-invalid': errors.school_type }">
                                        <option v-for="(type, k) in schoolTypes" :value="type.id" :key="k">{{ type.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.school_type">
                                        {{ errors.school_type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="latitude" class="form-label">Latitud</label>
                                    <input type="text" v-model="school.latitude" class="form-control" id="latitude" :class="{ 'is-invalid': errors.latitude }"/>
                                    <div class="invalid-feedback" v-if="errors.latitude">
                                        {{ errors.latitude[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="longitude" class="form-label">Longitud</label>
                                    <input type="text" v-model="school.longitude" class="form-control" id="longitude" :class="{ 'is-invalid': errors.longitude }"/>
                                    <div class="invalid-feedback" v-if="errors.longitude">
                                        {{ errors.longitude[0] }}
                                    </div>
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="code" class="form-label">Departamento</label>
                                    <select class="form-select" v-model="indices.department" @change="getProvinces()"  :class="{ 'is-invalid': errors.department }">
                                        <option v-for="(dep, i) in departments" :value="i" :key="i">{{dep.name}}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.department">
                                        {{ errors.department[0] }}
                                    </div>
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="code" class="form-label">Provincia</label>
                                    <select class="form-select" v-model="indices.province" @change="getDistricts()"  :class="{ 'is-invalid': errors.province }">
                                        <option v-for="(province, j) in provinces.provinces" :value="j" :key="j">{{ province.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.province">
                                        {{ errors.province[0] }}
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="code" class="form-label">Distrito</label>
                                    <select class="form-select" v-model="school.ubigeo_id"  :class="{ 'is-invalid': errors.district }">
                                        <option v-for="(district, k) in districts.districts" :value="district.id" :key="k">{{ district.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.district">
                                        {{ errors.district[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="school.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                {{ condition ? "Modificar" : "Guardar" }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";

export default {
    name: "SchoolComponent",
    setup() {
        const schools = ref({});
        const school = ref({
            id: null,
            code: null,
            name: null,
            state: null,
            level: null,
            latitude: null,
            longitude: null,
            school_type_id: null,
            school_type: null,
            ubigeo_id: null,
            ubigeo: {
                id: '',
                department_code: null,
                province_code: null,
                code: null,
                department: null,
                province: null,
                district: null,
                type: null,
                created_at: null,
                updated_at: null,
            },
            indice: null,
        });
        const pagination = ref({
            current_page: null,
            last_page: null,
            path: null,
            from: null,
            to: null,
            total: null,
        });
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const schoolModal = ref(null);
        const schoolTypes = ref({});
        const departments = ref({});
        const provinces = ref({});
        const districts = ref({});
        const indices = ref({
            department: -1,
            province: -1,
            district: -1,
        });

        let thisModal = null;

        onMounted(() => {
            getSchoolTypes();
            getData();
            getDepartments();
            thisModal = new Modal(schoolModal.value);
        });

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

        const showModal = (c, data = null, i = null) => {
            clear();
            condition.value = c;
            thisModal.show();
            if(c){
                school.value.id = data.id;
                school.value.code = data.code;
                school.value.name = data.name;
                school.value.level = data.level;
                school.value.state = data.state;
                school.value.latitude = data.latitude;
                school.value.longitude = data.longitude;
                school.value.school_type_id = data.school_type_id;
                school.value.school_type = data.school_type;
                school.value.ubigeo_id = data.ubigeo_id;
                school.value.ubigeo = data.ubigeo;
                school.value.indice = i;

                indices.value.department = departments.value.findIndex(department =>
                    department.provinces.findIndex(province => 
                        province.districts.findIndex(district => district.id == data.ubigeo_id) != -1
                    ) != -1
                );

                indices.value.province = departments.value[indices.value.department].provinces.findIndex(province => 
                    province.districts.findIndex(district => district.id == data.ubigeo_id) != -1
                );

                getProvinces(0);
                getDistricts(0);
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            school.value.id = null;
            school.value.code = null;
            school.value.name = null;
            school.value.level = null;
            school.value.latitude = null;
            school.value.longitude = null;
            school.value.school_type_id = null;
            school.value.school_type = null;
            school.value.ubigeo_id = null;
            school.value.ubigeo = {
                id: null,
                department_code: null,
                province_code: null,
                code: null,
                department: null,
                province: null,
                district: null,
                type: null,
                created_at: null,
                updated_at: null,
            };
            school.value.indice = null;
            indices.value.department = -1;
            indices.value.province = -1;
            indices.value.district = -1;
            provinces.value = [];
            districts.value = [];
            // getProvinces();
            // getDistricts();
        };

        const getSchoolTypes = () => {
            axios
                .get("/registers/school-types/alldata")
                .then((response) => {
                    schoolTypes.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/schools/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    schools.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getDepartments = () => {
            axios
                .get(
                    "/ubigeos/inei/relations"
                )
                .then((response) => {
                    departments.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getProvinces = (w = 1) => {
            let i = indices.value.department;
            provinces.value = {};
            districts.value = {};
            
            if(w || i == -1){
                indices.value.province = -1;
                indices.value.district = -1;
                school.value.ubigeo.code = null;
                school.value.ubigeo.id = '';
                school.value.ubigeo_id = '';
            }
            if(i > -1){
                school.value.ubigeo.department_code = departments.value[i].code;
                provinces.value = departments.value[i];
            }else{
                school.value.ubigeo.department_code = "";
                school.value.ubigeo.province_code = "";
            }
        }

        const getDistricts = (w = 1) => {
            let i = indices.value.department;
            let j = indices.value.province;
            districts.value = {};
            if(w || j == -1){
                indices.value.district = -1;
                school.value.ubigeo_id = '';
                school.value.ubigeo.id = '';
                school.value.ubigeo.code = null;
            }
            if(j != -1){
                school.value.ubigeo.province_code = departments.value[i].provinces[j].code;
                districts.value = departments.value[i].provinces[j];
            }else{
                console.log("entro aqui");
                school.value.ubigeo.province_code = "";
            }
        }

        const updatePagination = (res) => {
            let data = {
                current_page: res.current_page,
                last_page: res.last_page,
                path: res.path,
                from: res.from,
                to: res.to,
                total: res.total,
            };

            pagination.value = data;
        };

        const store = () => {
            let data = {
                code: school.value.code,
                name: school.value.name,
                level: school.value.level,
                latitude: school.value.latitude,
                longitude: school.value.longitude,
                school_type: school.value.school_type_id,
                department: school.value.ubigeo.department_code,
                province: school.value.ubigeo.province_code,
                district: school.value.ubigeo_id
            };
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/schools", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clear();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const update = () => {
            let data = {
                id: school.value.id,
                code: school.value.code,
                name: school.value.name,
                level: school.value.level,
                state: school.value.state,
                latitude: school.value.latitude,
                longitude: school.value.longitude,
                school_type: school.value.school_type_id,
                department: school.value.ubigeo.department_code,
                province: school.value.ubigeo.province_code,
                district: school.value.ubigeo_id
            };
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/schools/" + data.id, data)
                .then((response) => {
                    getData();
                    clear();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const search = () => {
            const loader = loading(false, tableContainer.value);
            let data = {
                code: school.value.code,
                name: school.value.name,
                department: school.value.ubigeo.department_code,
                province: school.value.ubigeo.province_code,
                district: school.value.ubigeo.id
            };

            axios.post("/registers/schools/search", data)
                .then((response) => {
                    schools.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const destroy = (id) => {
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
                    const loader = loading(false, tableContainer.value);
                    axios
                        .delete("/registers/schools/" + id)
                        .then((response) => {
                            clear();
                            getData();
                            notyfSuccess(response.data.message);
                            loader.hide();
                        })
                        .catch((error) => {
                            notyfError();
                            loader.hide();
                        });
                }
            });
        };

        return {
            schools,
            school,
            departments,
            provinces,
            districts,
            indices,
            pagination,
            query,
            errors,
            schoolModal,
            schoolTypes,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            clear,
            getDepartments,
            getProvinces,
            getDistricts,
            getData,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
