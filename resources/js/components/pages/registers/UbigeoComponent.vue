<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Ubigeo {{ typeubigeo == 'reniec' ? 'Reniec' : 'Inei' }}</strong></h3>
            </div>

            <div class="col-md-auto ms-auto text-end mt-n1">
                <a
                    href="#"
                    class="btn btn-secondary"
                    @click.prevent="changeType()"
                >
                {{ typeubigeo == 'reniec' ? 'INEI' : 'RENIEC' }}
                     <i class="fas fa-arrow-right"></i>
                </a>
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
                                <!-- <div class="form-group mb-3 col-md-12">
                                    <input type="text" v-model="ubigeo.code" class="form-control" id="code_search" placeholder="Código de Ubigeo">
                                </div> -->
                                <div class="form-group mb-3 col-md-4">
                                    <select class="form-select" v-model="indices.department" @change="getProvinces()">
                                        <option selected value="-1">ELIGE</option>
                                        <option v-for="(dep, i) in departments" :value="i" :key="i">{{dep.name}}</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <!-- <input type="text" v-model="ubigeo.province" class="form-control" id="province_search" placeholder="Provincia"> -->
                                    <select class="form-select" v-model="indices.province" @change="getDistricts()">
                                        <option selected value="-1">ELIGE</option>
                                        <option v-for="(province, j) in provinces.provinces" :value="j" :key="j">{{ province.name }}</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <!-- <input type="text" v-model="ubigeo.district" class="form-control" id="district_search" placeholder="Distrito"> -->
                                    <select class="form-select" v-model="indices.district">
                                        <option selected value="-1">ELIGE</option>
                                        <option v-for="(district, k) in districts.districts" :value="k" :key="k">{{ district.name }}</option>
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
                                        <th>Código Ubigeo</th>
                                        <th>Departamento / Provincia / Distrito</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(ubigeo, i) in ubigeos"
                                        :key="ubigeo.id"
                                    >
                                        <td>
                                            {{ ubigeo.code }}
                                        </td>
                                        <td>
                                            {{ ubigeo.department }} / {{ ubigeo.province }} / {{ ubigeo.district }}
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, ubigeo, i)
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
                                                    destroy(ubigeo.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="ubigeos.length == 0">
                                        <td colspan="3" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="(indices.department === -1) ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="ubigeoIdModal" tabindex="-1" aria-labelledby="ubigeoModalLabel" aria-hidden="true" ref="ubigeoModal">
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
                            <h5 class="modal-title" id="ubigeoModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} Ubigeo</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Código Ubigeo</label>
                                    <input type="text" v-model="ubigeo.code" class="form-control" id="code" :class="{ 'is-invalid': errors.code }"/>
                                    <div class="invalid-feedback" v-if="errors.code">
                                        {{ errors.code[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="department" class="form-label">Departamento</label>
                                    <input type="text" v-model="ubigeo.department" class="form-control" id="department" :class="{ 'is-invalid': errors.department }"/>
                                    <div class="invalid-feedback" v-if="errors.department">
                                        {{ errors.department[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="province" class="form-label">Provincia</label>
                                    <input type="text" v-model="ubigeo.province" class="form-control" id="province" :class="{ 'is-invalid': errors.province }"/>
                                    <div class="invalid-feedback" v-if="errors.province">
                                        {{ errors.province[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="district" class="form-label">Distrito</label>
                                    <input type="text" v-model="ubigeo.district" class="form-control" id="district" :class="{ 'is-invalid': errors.district }"/>
                                    <div class="invalid-feedback" v-if="errors.district">
                                        {{ errors.district[0] }}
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
    name: "UbigeoComponent",
    props: {
        typeubigeo: String
    },
    setup(props) {
        const ubigeos = ref({});
        const ubigeo = ref({
            id: null,
            code: null,
            department: null,
            province: null,
            district: null,
            type: props.typeubigeo,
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
        const ubigeoModal = ref(null);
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
            getData();
            getDepartments();
            thisModal = new Modal(ubigeoModal.value);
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

        const changeType = () => {
            if(props.typeubigeo == 'reniec') window.location.href = "/registers/inei/ubigeos";
            else window.location.href = "/registers/reniec/ubigeos";
        }

        const showModal = (c, data = null, i = null) => {
            clear();
            condition.value = c;
            thisModal.show();
            if(c){
                ubigeo.value.id = data.id;
                ubigeo.value.code = data.code;
                ubigeo.value.department = data.department;
                ubigeo.value.province = data.province;
                ubigeo.value.district = data.district;
                ubigeo.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            ubigeo.value.id = null;
            ubigeo.value.code = null;
            ubigeo.value.department = null;
            ubigeo.value.province = null;
            ubigeo.value.district = null;
            ubigeo.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get(
                "/registers/"+ props.typeubigeo +"/ubigeos/alldata?page=" +
                    pagination.value.current_page
            )
            .then((response) => {
                ubigeos.value = response.data.data;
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
                    "/ubigeos/"+ props.typeubigeo +"/relations"
                )
                .then((response) => {                    
                    departments.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getProvinces = () => {
            let i = indices.value.department;
            indices.value.province = -1;
            indices.value.district = -1;
            provinces.value = {};
            districts.value = {};
            pagination.value.current_page = 1;
            if(i > -1){
                provinces.value = departments.value[i];
            }
        }

        const getDistricts = () => {
            let i = indices.value.department;
            let j = indices.value.province;
            indices.value.district = -1;
            pagination.value.current_page = 1;
            districts.value = {};
            if(j > -1){
                districts.value = departments.value[i].provinces[j];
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
            let data = ubigeo.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/" + props.typeubigeo + "/ubigeos", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getDepartments();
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
            let data = ubigeo.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/" + props.typeubigeo + "/ubigeos/" + data.id, data)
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
            let dep = null;
            let prov = null;
            let dist = null;
            let i = indices.value.department;
            let j = indices.value.province;
            let k = indices.value.district;

            if(i > -1) dep = departments.value[i].code;
            if(j > -1) prov = departments.value[i].provinces[j].code;
            if(k > -1) dist = departments.value[i].provinces[j].districts[k].code;

            axios.post("/registers/" + props.typeubigeo + "/ubigeos/search?page=" + pagination.value.current_page, {
                department_code: dep,
                province_code: prov,
                district_code: dist
            }).then((response) => {
                ubigeos.value = response.data.data;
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
                        .delete("/registers/" + props.typeubigeo + "/ubigeos/" + id)
                        .then((response) => {
                            clear();
                            getData();
                            getDepartments();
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
            ubigeos,
            ubigeo,
            departments,
            provinces,
            districts,
            indices,
            pagination,
            query,
            errors,
            ubigeoModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            changeType,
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
