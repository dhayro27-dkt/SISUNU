<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Categorias</strong></h3>
            </div>

            <div class="col-md-auto ms-auto text-end mt-n1">
                <a
                    href="#"
                    class="btn btn-secondary me-2"
                    @click.prevent="conditionCategory(3)"
                >
                    <i class="fas fa-search"></i> Buscar</a
                >
                <a
                    href="#"
                    class="btn btn-primary"
                    @click.prevent="conditionCategory(2)"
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
                                        <th class="text-center"># Orden</th>
                                        <th>Categoría</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(category, i) in categories"
                                        :key="category.id"
                                    >
                                        <td class="text-center"> {{ category.order }} </td>
                                        <td> {{ category.name }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="category.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Editar" @click.prevent=" conditionCategory(1, category, i)">
                                                <vue-feather
                                                    type="edit-2"
                                                ></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a href="#" title="Eliminar" @click.prevent=" deleteCategory(category.id)">
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="categories.length == 0">
                                        <td colspan="3" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : searchCategory()"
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
                                    ? updateCategory()
                                    : condition === 2
                                    ? storeCategory()
                                    : searchCategory()
                            "
                            ref="formContainer"
                        >
                            <div class="mb-3">
                                <label class="form-label">Número de Orden</label>
                                <input type="text" v-model="category.order" class="form-control" :class="{ 'is-invalid': errors.order }"/>
                                <div class="invalid-feedback" v-if="errors.order">
                                    {{ errors.order[0] }}
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <input type="text" v-model="category.name" class="form-control" :class="{ 'is-invalid': errors.name }"/>
                                <div class="invalid-feedback" v-if="errors.name">
                                    {{ errors.name[0] }}
                                </div>
                            </div>

                            <div class="mb-3 col-md-12" v-if="condition == 1">
                                <label for="state" class="form-label">Estado:</label>
                                <select class="form-select" v-model="category.state"  :class="{ 'is-invalid': errors.state }">
                                    <option selected value="1">ACTIVO</option>
                                    <option selected value="0">NO ACTIVO</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.state">
                                    {{ errors.state[0] }}
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" class="btn btn-light me-2" @click="clearCategory">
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
    name: "CategoryComponent",
    setup() {
        const categories = ref({});
        const category = ref({
            id: null,
            order: null,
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

        const conditionCategory = (c, data = null, i = null) => {
            clearCategory();
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-12");
            table.classList.add("col-sm-6");
            create.classList.remove("d-none");
            create.classList.add("d-block");

            condition.value = c;
            if (c === 1) {
                category.value.id = data.id;
                category.value.order = data.order;
                category.value.name = data.name;
                category.value.state = data.state;
                category.value.indice = i;
            }
        };

        const clearCategory = () => {
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-sm-6");
            table.classList.add("col-12");
            create.classList.remove("d-block");
            create.classList.add("d-none");
            condition.value = null;
            errors.value = {};
            category.value.id = null;
            category.value.order = null;
            category.value.name = null;
            category.value.state = 1;
            category.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/categories/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    categories.value = response.data.data;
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

        const storeCategory = () => {
            let data = category.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/categories", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clearCategory();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const updateCategory = () => {
            let data = category.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/categories/" + data.id, data)
                .then((response) => {
                    getData();
                    clearCategory();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const searchCategory = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/categories/search?name=" + category.value.name)
                .then((response) => {
                    categories.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const deleteCategory = (id) => {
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
                        .delete("/registers/categories/" + id)
                        .then((response) => {
                            clearCategory();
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
            categories,
            category,
            pagination,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            conditionCategory,
            clearCategory,
            getData,
            storeCategory,
            updateCategory,
            searchCategory,
            deleteCategory,
        };
    },
};
</script>
