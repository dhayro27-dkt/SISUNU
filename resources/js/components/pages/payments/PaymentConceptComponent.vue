<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Conceptos de pago</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por descripción" v-model="searchData" @keyup.enter="search()">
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
                                        <th style="text-align: justify">Descripción</th>
                                        <th>Tipo de concepto</th>
                                        <th>Estado</th>
                                        <th>Montos</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(paymentConcept, i) in paymentConcepts"
                                        :key="i"
                                    >
                                        <td> {{ paymentConcept.order }} </td>
                                        <td style="text-align: justify"> {{ paymentConcept.description }} </td>
                                        <td> {{ paymentConcept.type == 1 ? 'Inscripción' : ( paymentConcept.type == 2 ? 'Simulacro' : 'Otros') }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="paymentConcept.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/payments/payment-concepts/'+paymentConcept.id+'/amounts'">
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, paymentConcept, i)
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
                                                    destroy(paymentConcept.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="paymentConcepts.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="paymentConceptIdModal" tabindex="-1" aria-labelledby="paymentConceptModalLabel" aria-hidden="true" ref="paymentConceptModal">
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
                            <h5 class="modal-title" id="paymentConceptModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} concepto de pago</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="order" class="form-label">N° de Orden</label>
                                    <input type="text" v-model="paymentConcept.order" class="form-control" id="order" :class="{ 'is-invalid': errors.order }"/>
                                    <div class="invalid-feedback" v-if="errors.order">
                                        {{ errors.order[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Descripción</label>
                                    <input type="text" v-model="paymentConcept.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="type" class="form-label">Tipo:</label>
                                    <select class="form-select" v-model="paymentConcept.type"  :class="{ 'is-invalid': errors.type }">
                                        <option selected value="1">Inscripción</option>
                                        <option selected value="2">Simulacro</option>
                                        <option selected value="0">Otros</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type">
                                        {{ errors.type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="paymentConcept.state"  :class="{ 'is-invalid': errors.state }">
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
    name: "PaymentConceptComponent",
    setup() {
        const paymentConcepts = ref({});
        const paymentConcept = ref({
            id: null,
            order: null,
            description: null,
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
        const paymentConceptModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(paymentConceptModal.value);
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
                paymentConcept.value.id = data.id;
                paymentConcept.value.order = data.order;
                paymentConcept.value.type = data.type;
                paymentConcept.value.description = data.description;
                paymentConcept.value.state = data.state;
                paymentConcept.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            paymentConcept.value.id = null;
            paymentConcept.value.order = null;
            paymentConcept.value.type = null;
            paymentConcept.value.description = null;
            paymentConcept.value.state = 1;
            paymentConcept.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/payments/payment-concepts/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    paymentConcepts.value = response.data.data;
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
            let data = paymentConcept.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/payments/payment-concepts", data)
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
            let data = paymentConcept.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/payments/payment-concepts/" + data.id, data)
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
            axios.post("/payments/payment-concepts/search", {description: searchData.value})
                .then((response) => {
                    paymentConcepts.value = response.data.data;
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
                        .delete("/payments/payment-concepts/" + id)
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
            paymentConcepts,
            paymentConcept,
            searchData,
            pagination,
            query,
            errors,
            paymentConceptModal,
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
