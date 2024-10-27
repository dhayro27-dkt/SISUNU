<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Autoridades de admisión</strong></h3>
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
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por DNI / Nombre completo" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-hover">
                                <thead style="vertical-align: middle;">
                                    <tr class="text-center">
                                        <th rowspan="2">DNI</th>
                                        <th rowspan="2">Nombre completo</th>
                                        <th rowspan="2">N° Celular</th>
                                        <th rowspan="2">Cargo</th>
                                        <th rowspan="2">Descripción del cargo</th>
                                        <th colspan="2">Resolución</th>
                                        <th rowspan="2">Estado</th>
                                        <th rowspan="2">Acciones</th>
                                    </tr>

                                    <tr class="text-center">
                                        <th>Número</th>
                                        <th>Archivo</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center" style="vertical-align: middle;">
                                    <tr
                                        v-for="(authority, i) in authorities"
                                        :key="i"
                                    >
                                        <td> {{ authority.dni }} </td>
                                        <td> {{ authority.fullname }} </td>
                                        <td> {{ authority.cellphone }} </td>
                                        <td> {{ authority.charge_value }} </td>
                                        <td> {{ authority.job_description }} </td>
                                        <td> {{ authority.number_resolution }} </td>
                                        <td> 
                                            <a :href="'javascript:window.open(\''+authority.url_resolution+'\',\'Resolución\',\'width=600,height=700\'); void 0'">
                                                <i class="fa fa-file-pdf fa-2x" style="color: red"></i>
                                            </a> 
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="authority.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, authority, i)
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
                                                    destroy(authority.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="authorities.length == 0">
                                        <td colspan="9" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="authorityIdModal" tabindex="-1" aria-labelledby="authorityModalLabel" aria-hidden="true" ref="authorityModal">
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
                            <h5 class="modal-title" id="authorityModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} concepto de pago</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="dni" class="form-label">DNI</label>
                                    <input type="text" v-model="authority.dni" class="form-control" id="dni" :class="{ 'is-invalid': errors.dni }"/>
                                    <div class="invalid-feedback" v-if="errors.dni">
                                        {{ errors.dni[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="fullname" class="form-label">Nombre completo</label>
                                    <input type="text" v-model="authority.fullname" class="form-control" id="fullname" :class="{ 'is-invalid': errors.fullname }"/>
                                    <div class="invalid-feedback" v-if="errors.fullname">
                                        {{ errors.fullname[0] }}
                                    </div>
                                </div>
                                <div class="mb-3" :class="{'col-md-6': !condition, 'col-md-12': condition}">
                                    <label for="cellphone" class="form-label">Número de Celular</label>
                                    <input type="text" v-model="authority.cellphone" class="form-control" id="cellphone" :class="{ 'is-invalid': errors.cellphone }"/>
                                    <div class="invalid-feedback" v-if="errors.cellphone">
                                        {{ errors.cellphone[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="!condition">
                                    <label for="charge" class="form-label">Cargo:</label>
                                    <select class="form-select" v-model="authority.charge"  :class="{ 'is-invalid': errors.charge }">
                                        <option v-for="c in filterCharges" :value="c.code" :key="c">{{ c.value }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.charge">
                                        {{ errors.charge[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="job_description" class="form-label">Descripción del cargo</label>
                                    <input type="text" v-model="authority.job_description" class="form-control" id="job_description" :class="{ 'is-invalid': errors.job_description }"/>
                                    <div class="invalid-feedback" v-if="errors.job_description">
                                        {{ errors.job_description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="authority.state"  :class="{ 'is-invalid': errors.state }">
                                        <option value="1">ACTIVO</option>
                                        <option value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="change_file" value="1" v-model="authority.change_file">
										<label class="form-check-label" for="change_file">Actualizar resolución</label>
									</div>
                                </div>
                                <div class="mb-3 col-md-4" v-if="authority.change_file">
                                    <label for="number_resolution" class="form-label">N° de resolución</label>
                                    <input type="text" v-model="authority.number_resolution" class="form-control" id="number_resolution" :class="{ 'is-invalid': errors.number_resolution }"/>
                                    <div class="invalid-feedback" v-if="errors.number_resolution">
                                        {{ errors.number_resolution[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-8" v-if="authority.change_file">
                                    <label for="file" class="form-label">Archivo de la Resolución</label>
                                    <input type="file" @change="fileChanged" class="form-control" id="file" :class="{ 'is-invalid': errors.resolution }"/>
                                    <div class="invalid-feedback" v-if="errors.resolution">
                                        {{ errors.resolution[0] }}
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
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";

export default {
    name: "AuthorityComponent",
    setup() {
        const authorities = ref([]);
        const authority = ref({
            id: null,
            order: null,
            job_description: null,
            resolution: null,
            change_file: false,
            type: null,
            state: 1,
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
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const authorityModal = ref(null);

        const charges = ref([
            {code: 'director', value: 'Director'},
            {code: 'president', value: 'Presidente CCA'},
            {code: 'member_one', value: 'Primer Miembro CCA'},
            {code: 'member_two', value: 'Segundo Miembro CCA'},
        ]);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(authorityModal.value);
        });

        const filterCharges = computed(() => {
            const authoritiesChargesWithState1 = authorities.value
                .filter(authority => authority.state == 1)
                .map(authority => authority.charge);
                
            return charges.value.filter(charge => !authoritiesChargesWithState1.includes(charge.code));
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

        const fileChanged = (e) => {
            authority.value.resolution = e.target.files[0];
        };

        const showModal = (c, data = null, i = null) => {
            clear();
            condition.value = c;
            thisModal.show();
            if(c){
                authority.value.id = data.id;
                authority.value.dni = data.dni;
                authority.value.fullname = data.fullname;
                authority.value.cellphone = data.cellphone;
                authority.value.charge = data.charge;
                authority.value.job_description = data.job_description;
                authority.value.state = data.state;
                authority.value.change_file = false;
                authority.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            authority.value.id = null;
            authority.value.dni = null;
            authority.value.fullname = null;
            authority.value.cellphone = null;
            authority.value.charge = null;
            authority.value.number_resolution = null;
            authority.value.job_description = null;
            authority.value.state = 1;
            authority.value.indice = null;
            authority.value.change_file = true;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/authorities/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    authorities.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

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
            let data = authority.value;
            data['_method'] = '';
            const loader = loading(false, formContainer.value);
            axios.post("/registers/authorities", data, {headers : {'content-type': 'multipart/form-data'}})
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
            let data = authority.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios.post("/registers/authorities/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
            axios.post("/registers/authorities/search", {search: searchData.value})
                .then((response) => {
                    authorities.value = response.data.data;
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
                        .delete("/registers/authorities/" + id)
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
            authorities,
            charges,
            filterCharges,
            authority,
            searchData,
            pagination,
            query,
            errors,
            authorityModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            clear,
            fileChanged,
            getData,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
