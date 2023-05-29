<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h4><strong>PERFIL DEL USUARIO</strong></h4>
            </div>
        </div>

        <hr />

        <div class="row">
            <div class="col-md-12 col-xl-3">
                <div class="card order-2">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Modificación</h5>
                    </div>

                    <div class="list-group list-group-flush" role="tablist">
                        <a class="list-group-item list-group-item-action active" data-bs-toggle="list" href="#datapersonal" role="tab" @click="menu = 1">
                            Datos personales
                        </a>
                        <a class="list-group-item list-group-item-action" data-bs-toggle="list" href="#changePassword" role="tab" @click="menu = 2">
                            Cambiar contraseña
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-xl-9">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="datapersonal" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <form @submit.prevent="updateUser()">
                                        <div class="card-header pb-0">
                                            <h5 class="card-title mb-0">Datos personales</h5>
                                        </div>
                                        <div class="card-body" ref="tableContainer">
                                            <div class="row">
                                                <div class="mb-3 col-md-4">
                                                    <label class="form-label" for="dni">DNI N°</label>
                                                    <input type="text" v-model="user.dni" class="form-control" id="dni" :class="{ 'is-invalid': errors.dni }" disabled/>
                                                    <div class="invalid-feedback" v-if="errors.dni">
                                                        {{ errors.dni[0] }}
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-md-8">
                                                    <label class="form-label" for="fullname">Nombres completos</label>
                                                    <input type="text" v-model="user.fullname" class="form-control" id="fullname" :class="{ 'is-invalid': errors.fullname }" disabled/>
                                                    <div class="invalid-feedback" v-if="errors.fullname">
                                                        {{ errors.fullname[0] }}
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="cellphone">N° de Celular</label>
                                                    <input type="text" v-model="user.cellphone" class="form-control" id="cellphone" :class="{ 'is-invalid': errors.cellphone }"/>
                                                    <div class="invalid-feedback" v-if="errors.cellphone">
                                                        {{ errors.cellphone[0] }}
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="email">Correo electrónico</label>
                                                    <input type="email" v-model="user.email" class="form-control" id="email" :class="{ 'is-invalid': errors.email }"/>
                                                    <div class="invalid-feedback" v-if="errors.email">
                                                        {{ errors.email[0] }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-end">
                                            <button class="btn btn-primary" type="submit">Modificar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade show" id="changePassword" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <form @submit.prevent="updatePassword()">
                                        <div class="card-header pb-0">
                                            <h5 class="card-title mb-0">Cambiar contraseña</h5>
                                        </div>
                                        <div class="card-body" ref="tableContainer">
                                            <div class="row">
                                                <div class="mb-3 col-md-12">
                                                    <label class="form-label" for="old_password">Contraseña Actual</label>
                                                    <input type="password" v-model="password.old_password" class="form-control" id="old_password" :class="{ 'is-invalid': errors.old_password }" autocomplete=""/>
                                                    <div class="invalid-feedback" v-if="errors.old_password">
                                                        {{ errors.old_password[0] }}
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="new_password">Nueva Contraseña</label>
                                                    <input type="password" v-model="password.new_password" class="form-control" id="new_password" :class="{ 'is-invalid': errors.new_password }" autocomplete=""/>
                                                    <div class="invalid-feedback" v-if="errors.new_password">
                                                        {{ errors.new_password[0] }}
                                                    </div>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="repeat_new_password">Repite la nueva contraseña</label>
                                                    <input type="password" v-model="password.repeat_new_password" class="form-control" id="repeat_new_password" :class="{ 'is-invalid': errors.repeat_new_password }" autocomplete=""/>
                                                    <div class="invalid-feedback" v-if="errors.repeat_new_password">
                                                        {{ errors.repeat_new_password[0] }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-end">
                                            <button class="btn btn-primary" type="submit">Modificar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
    name: "PostulantComponent",
    props: {
        user_id: Number
    },
    setup(props) {

        const user = ref({
            id: null,
            dni: null,
            fullname: null,
            cellphone: null,
            email: null,
        });

        const password = ref({
            old_password: null,
            new_password: null,
            repeat_new_password: null
        })

        const $loading = useLoading();
        const tableContainer = ref(null);

        const errors = ref([]);

        onMounted(() => {
            getDataUser();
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

        const notyfError = (message = "Sucedió un error...") => {
            notyf.error({
                message: message,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getDataUser = () => {
            axios.get("/settings/users/" + props.user_id)
                .then((response) => {
                    user.value = response.data.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const updateUser = () => {
            errors.value = [];
            const loader = loading(false, tableContainer.value);
            axios.put("/settings/users/profile/" + props.user_id + "/update", user.value)
                .then((response) => {
                    getDataUser();
                    notyfSuccess(response.data.message);
                    loader.hide();
                }).catch((error) => {
                    if(error.response.status == 400) errors.value = error.response.data.errors;
                    console.log(error);
                    loader.hide();
                    notyfError();
                });
        }

        const updatePassword = () => {
            const loader = loading(false, tableContainer.value);
            axios.put("/settings/users/profile/" + props.user_id + "/update-password", password.value)
                .then((response) => {
                    notyfSuccess(response.data.message);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    if(error.response.status == 500) notyfError(error.response.data.message);
                    else notyfError();
                    loader.hide();
                });
        }
        
        return {
            user,
            password,
            tableContainer,
            errors,
            updateUser,
            updatePassword
        };
    },
};
</script>

<style scoped>
    .btn-outline-primary:hover{
        background-color: #F5F6FA;
        color: #3B7DDD;
    }

    .btn-outline-primary:hover:not(:disabled):not(.disabled), .btn-outline-primary.hover:not(:disabled):not(.disabled){
        color: #3B7DDD;
        opacity: .6;
    }
</style>