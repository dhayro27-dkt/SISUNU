<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Usuarios</strong></h3>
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
                                        <th>DNI</th>
                                        <th style="text-align: justify">Nombre completo</th>
                                        <th>Celular</th>
                                        <th>Correo electrónico</th>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>Backup Notificación</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(user, i) in users"
                                        :key="i"
                                    >
                                        <td> {{ i + 1 }} </td>
                                        <td> {{ user.dni }} </td>
                                        <td style="text-align: justify"> {{ user.fullname }} </td>
                                        <td> {{ user.cellphone }} </td>
                                        <td> {{ user.email }} </td>
                                        <td> {{ user.username }} </td>
                                        <td> {{ user.roles_list }} </td>
                                        <td>
                                            <span v-if="user.backup_notification">SI</span>
                                            <span v-else>NO</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="user.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, user, i)
                                                "
                                            >
                                                <vue-feather
                                                    type="edit-2"
                                                ></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <!-- <a
                                                href="#"
                                                title="Eliminar"
                                                @click.prevent="
                                                    destroy(user.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a> -->
                                        </td>
                                    </tr>
                                    <tr v-if="users.length == 0">
                                        <td colspan="10" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="userIdModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true" ref="userModal">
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
                            <h5 class="modal-title" id="userModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} usuario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-5">
                                    <label for="dni" class="form-label">D.N.I.</label>
                                    <input type="text" class="form-control" :value="user.dni" v-if="condition" disabled>
                                    <div class="input-group" v-else>
                                        <input type="text" class="form-control" v-model="user.dni" :class="{ 'is-invalid': errors.dni }" @input="clearPerson()" @keydown.enter.prevent="getDataPerson()">
                                        <button class="btn btn-secondary" type="button" @click.prevent="getDataPerson()">
                                            <i class="fas fa-search" > </i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" v-if="errors.dni">
                                        {{ errors.dni[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-7">
                                    <label for="fullname" class="form-label">Nombre completo</label>
                                    <input type="text" v-model="user.fullname" class="form-control" id="fullname" :class="{ 'is-invalid': errors.fullname }" :disabled="boolQuery"/>
                                    <div class="invalid-feedback" v-if="errors.fullname">
                                        {{ errors.fullname[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-5">
                                    <label for="cellphone" class="form-label">Celular</label>
                                    <input type="text" v-model="user.cellphone" class="form-control" id="cellphone" :class="{ 'is-invalid': errors.cellphone }"/>
                                    <div class="invalid-feedback" v-if="errors.cellphone">
                                        {{ errors.cellphone[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-7">
                                    <label for="email" class="form-label">Correo electrónico</label>
                                    <input type="email" v-model="user.email" class="form-control" id="email" :class="{ 'is-invalid': errors.email }" autocomplete="email"/>
                                    <div class="invalid-feedback" v-if="errors.email">
                                        {{ errors.email[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="role" class="form-label">Rol</label>
                                    <select v-model="user.role" class="form-select" id="role" :class="{ 'is-invalid': errors.role }">
                                        <option v-for="(role, i) in roles" :key="i" :value="role.name">{{ role.description }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.role">
                                        {{ errors.role[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-5">
                                    <label for="username" class="form-label">Usuario</label>
                                    <input type="username" v-model="user.username" class="form-control" id="username" :class="{ 'is-invalid': errors.username }" autocomplete="username"/>
                                    <div class="invalid-feedback" v-if="errors.username">
                                        {{ errors.username[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-7" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="user.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option selected value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="change_password" value="1" v-model="user.change_password">
										<label class="form-check-label" for="change_password">Actualizar contraseña</label>
									</div>
                                </div>
                                <div class="mb-3" :class="{'col-md-7': !condition, 'col-md-12': (condition && user.change_password == 1)}" v-if="!condition || (condition && user.change_password == 1)">
                                    <label for="password" class="form-label">Contraseña</label>
                                    <input type="password" v-model="user.password" class="form-control" id="password" :class="{ 'is-invalid': errors.password }" autocomplete="password"/>
                                    <div class="invalid-feedback" v-if="errors.password">
                                        {{ errors.password[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="backup_notification" value="1" v-model="user.backup_notification">
										<label class="form-check-label" for="backup_notification">Recibir correos de copia de seguridad del sistema</label>
									</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="text-center py-1 my-1" style="border-bottom: 1px solid #ccc">
                                        <strong>LUGARES</strong>
                                    </div>
                                    <div class="text-center row">
                                        <div class="col-md-4 py-1" v-for="(p, i) in places" style="cursor: pointer" @click="selectedPlace(i)" :key="i">
                                            <span class="badge badge-primary-light" v-if="p.selected">{{ p.name }}</span>
                                            <span v-else>{{ p.name }}</span>
                                        </div>
                                        <div class="col-md-12" v-if="places.length == 0">
                                            No hay registros
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" :disabled="verifyPersonBool">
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
    name: "UserComponent",
    setup() {
        const roles = ref({});
        const places = ref({});
        const users = ref([]);
        const user = ref({
            id: null,
            dni: null,
            fullname: null,
            cellphone: null,
            email: null,
            role: null,
            username: null,
            password: null,
            change_password: false,
            places: [],
            backup_notification: false,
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
        const userModal = ref(null);

        const verifyPersonBool = ref(true);
        const boolQuery = ref(true);

        let thisModal = null;

        onMounted(() => {
            getPlaces();
            getRoles();
            getData();
            thisModal = new Modal(userModal.value);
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
                user.value.id = data.id;
                user.value.dni = data.dni;
                user.value.fullname = data.fullname;
                user.value.cellphone = data.cellphone;
                user.value.email = data.email;
                user.value.role = data.roles[0].name;
                user.value.username = data.username;
                user.value.password = data.password;
                user.value.backup_notification = data.backup_notification ? true : false;
                user.value.state = data.state;
                user.value.indice = i;

                let dataPlaces = data.places;

                verifyPersonBool.value = false;
                boolQuery.value = true;

                places.value.forEach(function(p) {
                    let found = dataPlaces.some(function(pl) {
                        return pl.id === p.id;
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
            user.value.id = null;
            user.value.dni = null;
            user.value.fullname = null;
            user.value.cellphone = null;
            user.value.email = null;
            user.value.role = null;
            user.value.username = null;
            user.value.password = null;
            user.value.backup_notification = false;
            user.value.state = 1;
            user.value.indice = null;
            user.value.change_password = false;
            places.value.map(p => p.selected = false);
        };

        const getDataPerson = () => {
            let data = {
                document_type_id: 1,
                document_number: user.value.dni,
            };

            boolQuery.value = true;
            verifyPersonBool.value = true;

            const loader = loading(false, formContainer.value);
            axios.post("/person/getdatabydni", data)
                .then((response) => {
                    if(response.data.exists){
                        user.value.fullname = response.data.person.apellidoPaterno + " " + response.data.person.apellidoMaterno + ", " + response.data.person.nombres;
                        boolQuery.value = true;
                    }else{
                        notyf.open({
                            type: 'warning',
                            message: "No se encontró registros...",
                            position: {
                                x: "right",
                                y: "top",
                            },
                        });
                        boolQuery.value = false;
                    }

                    verifyPersonBool.value = false;

                    loader.hide();
                })
                .catch((error) => {
                    console.log(error);
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();

                    verifyPersonBool.value = false;
                });
        }

        const clearPerson = () => {
            verifyPersonBool.value = true;
            boolQuery.value = true;
            user.value.fullname = "";
        }

        const getRoles = () => {
            axios
                .get("/settings/roles/allDataEnable")
                .then((response) => {
                    roles.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getPlaces = () => {
            axios.get("/registers/places/get-data-enable")
                .then((response) => {
                    let array = response.data;
                    array.forEach(obj => {
                        obj.selected = false;
                    });
                    places.value = array;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/settings/users/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    users.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const selectedPlace = (i) => {
            places.value[i].selected = !places.value[i].selected;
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
            let data = user.value;
            data.places = places.value;
            
            const loader = loading(false, formContainer.value);
            axios
                .post("/settings/users", data)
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
            let data = user.value;
            data.places = places.value;

            const loader = loading(null, formContainer.value);
            axios
                .put("/settings/users/" + data.id, data)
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
            axios.post("/settings/users/search", {fullname: searchData.value})
                .then((response) => {
                    users.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        // const destroy = (id) => {
        //     Swal.fire({
        //         title: "Seguro que desea eliminar?",
        //         text: "No podrás revertir esto!",
        //         icon: "warning",
        //         showCancelButton: true,
        //         showConfirmButton: true,
        //         cancelButtonColor: "#909497",
        //         cancelButtonText: "Cancelar",
        //         confirmButtonColor: "#E74C3C",
        //         confirmButtonText: "Confirmar",
        //         reverseButtons: true,
        //     }).then((result) => {
        //         if (result.value) {
        //             const loader = loading(false, tableContainer.value);
        //             axios
        //                 .delete("/settings/users/" + id)
        //                 .then((response) => {
        //                     clear();
        //                     getData();
        //                     notyfSuccess(response.data.message);
        //                     loader.hide();
        //                 })
        //                 .catch((error) => {
        //                     notyfError();
        //                     loader.hide();
        //                 });
        //         }
        //     });
        // };

        return {
            roles,
            users,
            places,
            user,
            searchData,
            pagination,
            query,
            errors,
            userModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            verifyPersonBool,
            boolQuery,
            getDataPerson,
            clearPerson,
            selectedPlace,
            notyfError,
            showModal,
            clear,
            getData,
            store,
            update,
            search,
            // destroy,
        };
    },
};
</script>
