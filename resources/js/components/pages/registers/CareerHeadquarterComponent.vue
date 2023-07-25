<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{headquarter.name}}</strong></h3>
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
                                        <th>Código</th>
                                        <th style="text-align: left;">Carrera profesional</th>
                                        <th>Puntaje minimo</th>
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
                                        <td> {{ req.pivot.code }} </td>
                                        <td style="text-align: justify"> {{ req.name }} </td>
                                        <td> {{ req.pivot.minimum_score }} </td>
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
                                                    destroy(req.pivot.career_id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="data.length == 0">
                                        <td colspan="5" class="text-center">No se encontró ningún registro...</td>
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
                                <div class="mb-3 col-md-12">
                                    <label for="code" class="form-label">Código</label>
                                    <input type="text" v-model="requirement.pivot.code" class="form-control" id="code" :class="{ 'is-invalid': errors.code }"/>
                                    <div class="invalid-feedback" v-if="errors.code">
                                        {{ errors.code[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="career_id" class="form-label">Carrera profesional:</label>
                                    <select class="form-select" v-model="requirement.pivot.career_id"  :class="{ 'is-invalid': errors.career_id }">
                                        <option v-for="(r, i) in careers" :value="r.id" :key="i">{{ r.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.career_id">
                                        {{ errors.career_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="minimum_score" class="form-label">Puntaje mínimo</label>
                                    <input type="text" v-model="requirement.pivot.minimum_score" class="form-control" id="minimum_score" :class="{ 'is-invalid': errors.minimum_score }"/>
                                    <div class="invalid-feedback" v-if="errors.minimum_score">
                                        {{ errors.minimum_score[0] }}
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
    name: "CareerHeadquarterComponent",
    props: {
        headquarter: Object
    },
    setup(props) {
        const data = ref({});
        const careers = ref({});
        const searchData = ref({
            name: null,
        });
        const requirement = ref({
            id: props.headquarter.id,
            name: null,
            pivot: {
                headquarter_id: props.headquarter.id,
                career_id: null,
                order: null,
                minimum_score: null,
                code: null,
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
            getcareers();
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
                requirement.value.pivot.career_id = data.pivot.career_id;
                requirement.value.pivot.code = data.pivot.code;
                requirement.value.pivot.minimum_score = data.pivot.minimum_score;
                requirement.value.pivot.order = data.pivot.order;
                requirement.value.pivot.state = data.pivot.state;
                requirement.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            requirement.value.name = "";
            requirement.value.pivot.code = null;
            requirement.value.pivot.minimum_score = null;
            requirement.value.pivot.career_id = null;
            requirement.value.pivot.order = null;
            requirement.value.pivot.state = 1;
            requirement.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/headquarters/"+props.headquarter.id+"/careers/alldata?page=" +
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

        const getcareers = () => {
            axios
                .get("/registers/headquarters/"+props.headquarter.id+"/careers/get-activated-careers")
                .then((response) => {
                    careers.value = response.data;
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
                headquarter_id: props.headquarter.id,
                career_id: requirement.value.pivot.career_id,
                minimum_score: requirement.value.pivot.minimum_score,
                code: requirement.value.pivot.code,
            }

            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/headquarters/"+props.headquarter.id+"/careers/store", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getcareers();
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
                headquarter_id: props.headquarter.id,
                career_id: requirement.value.pivot.career_id,
                code: requirement.value.pivot.code,
                order: requirement.value.pivot.order,
                minimum_score: requirement.value.pivot.minimum_score,
                state: requirement.value.pivot.state,
            }
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/headquarters/"+props.headquarter.id+"/careers/" + data.career_id + "/update", data)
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
            axios.post("/registers/headquarters/"+props.headquarter.id+"/careers/search", {name: searchData.value.name})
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
                        url: "/registers/headquarters/"+props.headquarter.id+"/careers/" + id + "/delete",
                        data: {
                            career_id: id,
                        }
                    }).then(response => {
                        clear();
                        getData();
                        getcareers();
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
            careers,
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


