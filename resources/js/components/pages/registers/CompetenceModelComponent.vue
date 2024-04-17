<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Modelos de competencias</strong></h3>
            </div>

            <div class="col-md-auto ms-auto text-end mt-n1">
                <a
                    href="#"
                    class="btn btn-secondary me-2"
                    @click.prevent="conditionCompetenceModel(3)"
                >
                    <i class="fas fa-search"></i> Buscar</a
                >
                <a
                    href="#"
                    class="btn btn-primary"
                    @click.prevent="conditionCompetenceModel(2)"
                >
                    <i class="fas fa-plus"></i> Nuevo</a
                >
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Nombre del modelo</th>
                                        <th class="text-center">Competencias</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(cm, i) in competenceModels"
                                        :key="cm.id"
                                    >
                                        <td class="text-center"> {{ i + 1 }} </td>
                                        <td> {{ cm.name }} </td>
                                        <td class="table-action text-center">
                                            <a :href="'/registers/competence-models/' + cm.id + '/competences'">
                                                <vue-feather type="list"></vue-feather>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="cm.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Editar" @click.prevent=" conditionCompetenceModel(1, cm, i)">
                                                <vue-feather type="edit-2"></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a href="#" title="Eliminar" @click.prevent=" deleteCompetenceModel(cm.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="competenceModels.length == 0">
                                        <td colspan="5" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : searchCompetenceModel()"
                        ></pagination>
                    </div>
                </div>
            </div>
            <!-- Crear o actualizar Paises -->
            <div class="col-sm-6 d-none order-1 order-sm-2" id="createId">
                <div class="card">
                    <div class="card-body">
                        <form
                            @submit.prevent="
                                condition === 1
                                    ? updateCompetenceModel()
                                    : condition === 2
                                    ? storeCompetenceModel()
                                    : searchCompetenceModel()
                            "
                            ref="formContainer"
                        >
                            <div class="mb-3">
                                <label class="form-label">Nombre del modelo</label>
                                <input type="text" v-model="competenceModel.name" class="form-control" :class="{ 'is-invalid': errors.name }"/>
                                <div class="invalid-feedback" v-if="errors.name">
                                    {{ errors.name[0] }}
                                </div>
                            </div>

                            <div class="mb-3 col-md-12" v-if="condition == 1">
                                <label for="state" class="form-label">Estado:</label>
                                <select class="form-select" v-model="competenceModel.state"  :class="{ 'is-invalid': errors.state }">
                                    <option selected value="1">ACTIVO</option>
                                    <option selected value="0">NO ACTIVO</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.state">
                                    {{ errors.state[0] }}
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" class="btn btn-light me-2" @click="clearCompetenceModel">
                                    Cancelar
                                </button>
                                <button class="btn btn-success" type="submit">
                                    {{
                                        condition === 1
                                            ? "Modificar"
                                            : condition === 2
                                            ? "Guardar"
                                            : "Buscar"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Fin Crear o actualizar Paises -->
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "CompetenceModelComponent",
    setup() {
        const competenceModels = ref([]);
        const competenceModel = ref({
            id: null,
            name: null,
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
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

        onMounted(() => {
            getData();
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

        const conditionCompetenceModel = (c, data = null, i = null) => {
            clearCompetenceModel();
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-12");
            table.classList.add("col-sm-6");
            create.classList.remove("d-none");
            create.classList.add("d-block");

            condition.value = c;
            if (c === 1) {
                competenceModel.value.id = data.id;
                competenceModel.value.name = data.name;
                competenceModel.value.state = data.state;
                competenceModel.value.indice = i;
            }
        };

        const clearCompetenceModel = () => {
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-sm-6");
            table.classList.add("col-12");
            create.classList.remove("d-block");
            create.classList.add("d-none");
            condition.value = null;
            errors.value = {};
            competenceModel.value.id = null;
            competenceModel.value.name = null;
            competenceModel.value.state = 1;
            competenceModel.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/competence-models/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    competenceModels.value = response.data.data;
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

        const storeCompetenceModel = () => {
            let data = competenceModel.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/competence-models", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clearCompetenceModel();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const updateCompetenceModel = () => {
            let data = competenceModel.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/competence-models/" + data.id, data)
                .then((response) => {
                    getData();
                    clearCompetenceModel();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const searchCompetenceModel = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/competence-models/search?name=" + competenceModel.value.name)
                .then((response) => {
                    competenceModels.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const deleteCompetenceModel = (id) => {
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
                        .delete("/registers/competence-models/" + id)
                        .then((response) => {
                            clearCompetenceModel();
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
            competenceModels,
            competenceModel,
            pagination,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            conditionCompetenceModel,
            clearCompetenceModel,
            getData,
            storeCompetenceModel,
            updateCompetenceModel,
            searchCompetenceModel,
            deleteCompetenceModel,
        };
    },
};
</script>
