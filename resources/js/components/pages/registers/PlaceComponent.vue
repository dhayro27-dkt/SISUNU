<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Lugares</strong></h3>
            </div>

            <div class="col-md-auto ms-auto text-end mt-n1">
                <a
                    href="#"
                    class="btn btn-secondary me-2"
                    @click.prevent="conditionPlace(3)"
                >
                    <i class="fas fa-search"></i> Buscar</a
                >
                <a
                    href="#"
                    class="btn btn-primary"
                    @click.prevent="conditionPlace(2)"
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
                                        <th>Nombre del lugar</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(place, i) in places"
                                        :key="place.id"
                                    >
                                        <td>
                                            {{ place.name }}
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    conditionPlace(1, place, i)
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
                                                    deletePlace(place.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="places.length == 0">
                                        <td colspan="2" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : searchPlace()"
                        ></pagination>
                    </div>
                </div>
            </div>
            <!-- Crear o actualizar lugares -->
            <div class="col-sm-6 d-none order-1 order-sm-2" id="createId">
                <div class="card">
                    <div class="card-body">
                        <form
                            @submit.prevent="
                                condition === 1
                                    ? updatePlace()
                                    : condition === 2
                                    ? storePlace()
                                    : searchPlace()
                            "
                            ref="formContainer"
                        >
                            <div class="mb-3">
                                <label class="form-label"
                                    >Nombre de un lugar</label
                                >
                                <input
                                    type="text"
                                    v-model="place.name"
                                    class="form-control"
                                    :class="{ 'is-invalid': errors.name }"
                                />
                                <div
                                    class="invalid-feedback"
                                    v-if="errors.name"
                                >
                                    {{ errors.name[0] }}
                                </div>
                            </div>
                            <div class="text-end">
                                <button
                                    type="button"
                                    class="btn btn-light me-2"
                                    @click="clearPlace"
                                >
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
            <!-- Fin Crear o actualizar lugares -->
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "PlaceComponent",
    setup() {
        const places = ref({});
        const place = ref({
            id: null,
            name: null,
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

        const conditionPlace = (c, data = null, i = null) => {
            clearPlace();
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-12");
            table.classList.add("col-sm-6");
            create.classList.remove("d-none");
            create.classList.add("d-block");

            condition.value = c;
            if (c === 1) {
                place.value.id = data.id;
                place.value.name = data.name;
                place.value.indice = i;
            }
        };

        const clearPlace = () => {
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-sm-6");
            table.classList.add("col-12");
            create.classList.remove("d-block");
            create.classList.add("d-none");
            condition.value = null;
            errors.value = {};
            place.value.id = null;
            place.value.name = null;
            place.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/places/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    places.value = response.data.data;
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

        const storePlace = () => {
            let data = place.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/places", { name: data.name })
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clearPlace();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const updatePlace = () => {
            let data = place.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/places/" + data.id, { name: data.name })
                .then((response) => {
                    getData();
                    clearPlace();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const searchPlace = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/places/search?name=" + place.value.name)
                .then((response) => {
                    places.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const deletePlace = (id) => {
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
                        .delete("/registers/places/" + id)
                        .then((response) => {
                            clearPlace();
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
            places,
            place,
            pagination,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            conditionPlace,
            clearPlace,
            getData,
            storePlace,
            updatePlace,
            searchPlace,
            deletePlace,
        };
    },
};
</script>
