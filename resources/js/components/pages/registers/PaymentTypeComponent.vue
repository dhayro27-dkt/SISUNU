<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Tipos de pago</strong></h3>
            </div>

            <div class="col-md-auto ms-auto text-end mt-n1">
                <a
                    href="#"
                    class="btn btn-secondary me-2"
                    @click.prevent="conditionPaymentType(3)"
                >
                    <i class="fas fa-search"></i> Buscar</a
                >
                <a
                    href="#"
                    class="btn btn-primary"
                    @click.prevent="conditionPaymentType(2)"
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
                                        <th>Nombre del tipo de pago</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(paymentType, i) in paymentTypes"
                                        :key="paymentType.id"
                                    >
                                        <td>
                                            {{ paymentType.name }}
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    conditionPaymentType(1, paymentType, i)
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
                                                    deletePaymentType(paymentType.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="paymentTypes.length == 0">
                                        <td colspan="2" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : searchPaymentType()"
                        ></pagination>
                    </div>
                </div>
            </div>
            <!-- Crear o actualizar Tipos de pago -->
            <div class="col-sm-6 d-none order-1 order-sm-2" id="createId">
                <div class="card">
                    <div class="card-body">
                        <form
                            @submit.prevent="
                                condition === 1
                                    ? updatePaymentType()
                                    : condition === 2
                                    ? storePaymentType()
                                    : searchPaymentType()
                            "
                            ref="formContainer"
                        >
                            <div class="mb-3">
                                <label class="form-label"
                                    >Nombre de un tipo de pago</label
                                >
                                <input
                                    type="text"
                                    v-model="paymentType.name"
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
                                    @click="clearPaymentType"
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
            <!-- Fin Crear o actualizar Tipos de pago -->
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "PaymentTypeComponent",
    setup() {
        const paymentTypes = ref({});
        const paymentType = ref({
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

        const conditionPaymentType = (c, data = null, i = null) => {
            clearPaymentType();
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-12");
            table.classList.add("col-sm-6");
            create.classList.remove("d-none");
            create.classList.add("d-block");

            condition.value = c;
            if (c === 1) {
                paymentType.value.id = data.id;
                paymentType.value.name = data.name;
                paymentType.value.indice = i;
            }
        };

        const clearPaymentType = () => {
            let table = document.getElementById("tableId");
            let create = document.getElementById("createId");
            table.classList.remove("col-sm-6");
            table.classList.add("col-12");
            create.classList.remove("d-block");
            create.classList.add("d-none");
            condition.value = null;
            errors.value = {};
            paymentType.value.id = null;
            paymentType.value.name = null;
            paymentType.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/payment-types/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    paymentTypes.value = response.data.data;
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

        const storePaymentType = () => {
            let data = paymentType.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/payment-types", { name: data.name })
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    clearPaymentType();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const updatePaymentType = () => {
            let data = paymentType.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/payment-types/" + data.id, { name: data.name })
                .then((response) => {
                    getData();
                    clearPaymentType();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const searchPaymentType = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/payment-types/search?name=" + paymentType.value.name)
                .then((response) => {
                    paymentTypes.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const deletePaymentType = (id) => {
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
                        .delete("/registers/payment-types/" + id)
                        .then((response) => {
                            clearPaymentType();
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
            paymentTypes,
            paymentType,
            pagination,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            conditionPaymentType,
            clearPaymentType,
            getData,
            storePaymentType,
            updatePaymentType,
            searchPaymentType,
            deletePaymentType,
        };
    },
};
</script>
