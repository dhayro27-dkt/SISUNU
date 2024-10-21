<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{modality.name}}</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por requisito" v-model="searchData.name" @keyup.enter="search()">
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
                                        <th># Orden</th>
                                        <th style="text-align: left;">Requisito</th>
                                        <th>Solicitar en inscripción:</th>
                                        <th>Es obligatorio?</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(req, i) in data"
                                        :key="i"
                                    >
                                        <td> {{ req.pivot.order }} </td>
                                        <td style="text-align: justify"> {{ req.name }} </td>
                                        <td>
                                            <template v-if="req.pivot.required_registration == 1">PRESENCIAL</template>
                                            <template v-else-if="req.pivot.required_registration == 2">VIRTUAL</template>
                                            <template v-else-if="req.pivot.required_registration == 3">PRESENCIAL Y VIRTUAL </template>
                                            <template v-else>-</template>
                                        </td>
                                        <td> {{ req.pivot.mandatory ? 'SI' : 'NO'}} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="req.pivot.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, req, i)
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
                                                    destroy(req.pivot.requirement_id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="data.length == 0">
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
        <div class="modal fade" id="requirementIdModal" tabindex="-1" aria-labelledby="requirementModalLabel" aria-hidden="true" ref="requirementModal">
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
                            <h5 class="modal-title" id="requirementModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} Requisito {{condition ? '('+requirement.name+')' : ''}}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="requirement_id" class="form-label">Requisitos:</label>
                                    <select class="form-select" v-model="requirement.pivot.requirement_id"  :class="{ 'is-invalid': errors.requirement_id }">
                                        <option v-for="(r, i) in requirements" :value="r.id" :key="i">{{ r.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.requirement_id">
                                        {{ errors.requirement_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="required_registration" class="form-label">Solicitar en digital al momento de la inscripción:</label>
                                    <select class="form-select" v-model="requirement.pivot.required_registration"  :class="{ 'is-invalid': errors.required_registration }">
                                        <option value="0">ELIGE</option>
                                        <option value="1">PRESENCIAL</option>
                                        <!-- <option value="2">VIRTUAL</option>
                                        <option value="3">PRESENCIAL Y VIRTUAL</option> -->
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.required_registration">
                                        {{ errors.required_registration[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="condition">
                                    <label for="order" class="form-label">N° de Orden</label>
                                    <input type="text" v-model="requirement.pivot.order" class="form-control" id="order" :class="{ 'is-invalid': errors.order }"/>
                                    <div class="invalid-feedback" v-if="errors.order">
                                        {{ errors.order[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="requirement.pivot.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option selected value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" value="1" v-model="requirement.pivot.mandatory">
										<label class="form-check-label" for="flexSwitchCheckChecked">Es obligatorio</label>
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
    name: "ModalityRequirementComponent",
    props: {
        modality: Object
    },
    setup(props) {
        const data = ref({});
        const requirements = ref({});
        const searchData = ref({
            name: null,
        });
        const requirement = ref({
            id: props.modality.id,
            name: null,
            pivot: {
                modality_id: props.modality.id,
                requirement_id: null,
                required_registration: 0,
                order: null,
                mandatory: 0,
                state: 1,
            },
            created_at: null,
            updated_at: null,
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
        const requirementModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            getRequirements();
            thisModal = new Modal(requirementModal.value);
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
                requirement.value.name = data.name;
                requirement.value.pivot.requirement_id = data.pivot.requirement_id;
                requirement.value.pivot.order = data.pivot.order;
                requirement.value.pivot.mandatory = data.pivot.mandatory ? true : false;
                requirement.value.pivot.required_registration = data.pivot.required_registration;
                requirement.value.pivot.state = data.pivot.state;
                requirement.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            requirement.value.name = "";
            requirement.value.pivot.requirement_id = null;
            requirement.value.pivot.order = null;
            requirement.value.pivot.required_registration = 0;
            requirement.value.pivot.mandatory = 0;
            requirement.value.pivot.state = 1;
            requirement.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/modalities/"+props.modality.id+"/requirements/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    data.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getRequirements = () => {
            axios
                .get("/registers/modalities/"+props.modality.id+"/requirements/get-activated-requirements")
                .then((response) => {
                    requirements.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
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
                modality_id: props.modality.id,
                requirement_id: requirement.value.pivot.requirement_id,
                mandatory: requirement.value.pivot.mandatory,
                required_registration: requirement.value.pivot.required_registration,
            }

            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/modalities/"+props.modality.id+"/requirements/store", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getRequirements();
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
                modality_id: props.modality.id,
                requirement_id: requirement.value.pivot.requirement_id,
                order: requirement.value.pivot.order,
                state: requirement.value.pivot.state,
                mandatory: requirement.value.pivot.mandatory,
                required_registration: requirement.value.pivot.required_registration,
            }
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/modalities/"+props.modality.id+"/requirements/" + data.requirement_id + "/update", data)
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
            axios.post("/registers/modalities/"+props.modality.id+"/requirements/search", {name: searchData.value.name})
                .then((response) => {
                    data.value = response.data.data;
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
                    axios({
                        method: 'DELETE',
                        url: "/registers/modalities/"+props.modality.id+"/requirements/" + id + "/delete",
                        data: {
                            requirement_id: id,
                        }
                    }).then(response => {
                        clear();
                        getData();
                        getRequirements();
                        notyfSuccess(response.data.message);
                        loader.hide();
                    }).catch(e => {
                        notyfError();
                        loader.hide();
                    })
                }
            });
        };

        return {
            data,
            requirements,
            requirement,
            searchData,
            pagination,
            query,
            errors,
            requirementModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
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


