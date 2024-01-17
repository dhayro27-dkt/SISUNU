<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Roles</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por nombres completos" v-model="searchData" @keyup.enter="search()">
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
                            <table class="table table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>Rol</th>
                                        <th style="text-align: justify">Descripción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(role, i) in roles"
                                        :key="i"
                                    >
                                        <td> {{ i + 1 }} </td>
                                        <td> {{ role.name }} </td>
                                        <td style="text-align: justify"> {{ role.description }} </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, role, i)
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
                                                    destroy(role.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="roles.length == 0">
                                        <td colspan="4" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="roleIdModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true" ref="roleModal">
            <div class="modal-dialog modal-lg">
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
                            <h5 class="modal-title" id="roleModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="name" class="form-label">Nombre de rol</label>
                                    <input type="text" v-model="role.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                    <div class="invalid-feedback" v-if="errors.name">
                                        {{ errors.name[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="description" class="form-label">Descripción</label>
                                    <input type="text" v-model="role.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label for="permissions" class="form-label"><strong>Permiso</strong></label>
                                        <div class="mb-3">
                                            <div class="input-group">
                                                <input type="text" class="form-control" placeholder="Buscar permiso" v-model="search_permission">
                                                <button class="btn btn-primary  " type="button" disabled>
                                                    <i class="fas fa-search"></i>
                                                    
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center" v-if="errors.permissions" style="color: #dc3545">
                                        {{ errors.permissions }}
                                    </div>
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th style="text-align: justify">Permiso</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            <tr v-for="(permission, i) in permissionsPaginados" :key="i" style="cursor: pointer;" :class="{'permission_selected': permission.selected}">
                                                <td @click="selectRow(permission.name)">
                                                    <input type="checkbox" :checked="permission.selected" readonly>
                                                </td>
                                                <td style="text-align: justify" @click="selectRow(permission.name)"> {{ permission.description }} </td>
                                            </tr>
                                            <tr v-if="permissionsPaginados.length == 0">
                                                <td colspan="3" class="text-center">No se encontró ningún registro...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <nav class="d-flex justify-content-end">
                                        <ul class="pagination">
                                            <li class="page-item" :class="{disabled: pageActual === 1}">
                                                <a class="page-link" href="#" @click.prevent="pageActual--">Anterior</a>
                                            </li>
                                            <li class="page-item" v-for="pagina in paginas" :key="pagina" :class="{active: pagina === pageActual}">
                                                <a class="page-link" href="#" @click.prevent="pageActual = pagina">{{ pagina }}</a>
                                            </li>
                                            <li class="page-item" :class="{disabled: pageActual === cantidadPaginas}">
                                                <a class="page-link" href="#" @click.prevent="pageActual++">Siguiente</a>
                                            </li>
                                        </ul>
                                    </nav>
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
    name: "RoleComponent",
    setup() {
        const search_permission = ref('');
        const elementosPorPagina = ref(12);
        const pageActual = ref(1);
        const permissions = ref([]);

        const permissionsFiltrados = computed(() => {
            pageActual.value = 1;
            return permissions.value.filter((permission) => {
                return permission.description.toLowerCase().includes(search_permission.value.toLowerCase());
            });
        });

        const permissionsPaginados = computed(() => {
            const primerIndice = (pageActual.value - 1) * elementosPorPagina.value;
            const ultimoIndice = primerIndice + elementosPorPagina.value;
            return permissionsFiltrados.value.slice(primerIndice, ultimoIndice);
        });
        
        const cantidadPaginas = computed(() => {
            return Math.ceil(permissionsFiltrados.value.length / elementosPorPagina.value);
        });

        const paginas = computed(() => {
            const paginas = [];
            for (let i = 1; i <= cantidadPaginas.value; i++) {
                paginas.push(i);
            }
            
            return paginas;
        });

        const roles = ref({});
        const role = ref({
            id: null,
            name: null,
            description: null,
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
        const roleModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getPermissions();
            getData();
            thisModal = new Modal(roleModal.value);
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
                role.value.id = data.id;
                role.value.name = data.name;
                role.value.description = data.description;
                role.value.state = data.state;
                role.value.indice = i;

                let dataPerm = data.permissions;

                permissions.value.forEach(function(p) {
                    let found = dataPerm.some(function(perm) {
                        return perm.name === p.name;
                    });

                    if (found) {
                        p.selected = true;
                    }
                });
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            role.value.id = null;
            role.value.name = null;
            role.value.description = null;
            role.value.indice = null;
            role.value.change_password = false;

            pageActual.value = 1;
            permissions.value.map(p => p.selected = false);
        };

        const getPermissions = () => {
            axios
                .get("/settings/permissions/allDataEnable")
                .then((response) => {
                    permissions.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const selectRow = (name) => {
            const permission = permissions.value.find((e) => e.name === name);
            if (permission) {
                permission.selected = !permission.selected;
            }
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/settings/roles/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    roles.value = response.data.data;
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
            let data = {
                name: role.value.name,
                description: role.value.description,
                permissions: permissions.value
            };

            const loader = loading(false, formContainer.value);
            axios
                .post("/settings/roles", data)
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
                id: role.value.id,
                name: role.value.name,
                description: role.value.description,
                permissions: permissions.value
            };

            const loader = loading(null, formContainer.value);
            axios
                .put("/settings/roles/" + data.id, data)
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
            axios.post("/settings/roles/search", {description: searchData.value})
                .then((response) => {
                    roles.value = response.data.data;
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
                        .delete("/settings/roles/" + id)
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
            permissionsPaginados,
            paginas,
            pageActual,
            search_permission,
            cantidadPaginas,
            permissions,
            roles,
            role,
            searchData,
            pagination,
            query,
            errors,
            roleModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            selectRow,
            notyfError,
            showModal,
            clear,
            getData,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>

<style scoped>
    .permission_selected{
        background-color: #EAEDED;
    }
</style>