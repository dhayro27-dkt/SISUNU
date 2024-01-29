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
                        <input type="text" class="form-control" placeholder="Buscar por tipo de pago" v-model="searchData.name" @keyup.enter="search()">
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
                                        <th style="text-align: left;">Tipo de pago</th>
                                        <th>Monto</th>
                                        <th>Monto para postulantes inscritos</th>
                                        <th>¿Verificar al postulante?</th>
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
                                        <td> S/ {{ req.pivot.amount.toFixed(2) }} </td>
                                        <td> S/ {{ req.pivot.amount_by_registered.toFixed(2) }} </td>
                                        <td> {{ req.pivot.check_out ? 'SI' : 'NO'}} </td>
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
                                                    destroy(req.pivot.payment_type_id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="data.length == 0">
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
        <div class="modal fade" id="paymentTypeIdModal" tabindex="-1" aria-labelledby="paymentTypeModalLabel" aria-hidden="true" ref="paymentTypeModal">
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
                            <h5 class="modal-title" id="paymentTypeModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} tipo de pago {{condition ? '('+paymentType.name+')' : ''}}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="payment_type_id" class="form-label">Tipo de pago:</label>
                                    <select class="form-select" v-model="paymentType.pivot.payment_type_id"  :class="{ 'is-invalid': errors.payment_type_id }">
                                        <option v-for="(r, i) in paymentTypes" :value="r.id" :key="i">{{ r.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.payment_type_id">
                                        {{ errors.payment_type_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="order" class="form-label">N° de Orden</label>
                                    <input type="text" v-model="paymentType.pivot.order" class="form-control" id="order" :class="{ 'is-invalid': errors.order }"/>
                                    <div class="invalid-feedback" v-if="errors.order">
                                        {{ errors.order[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="amount" class="form-label">Monto</label>
                                    <input type="text" v-model="paymentType.pivot.amount" class="form-control" id="amount" :class="{ 'is-invalid': errors.amount }"/>
                                    <div class="invalid-feedback" v-if="errors.amount">
                                        {{ errors.amount[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="amount_by_registered" class="form-label">Monto para postulantes inscritos (Examen Complementario)</label>
                                    <input type="text" v-model="paymentType.pivot.amount_by_registered" class="form-control" id="amount_by_registered" :class="{ 'is-invalid': errors.amount_by_registered }"/>
                                    <div class="invalid-feedback" v-if="errors.amount_by_registered">
                                        {{ errors.amount_by_registered[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="paymentType.pivot.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option selected value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" value="1" v-model="paymentType.pivot.check_out">
										<label class="form-check-label" for="flexSwitchCheckChecked">Verficar datos del postulante</label>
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
    name: "ModalityPaymentTypeComponent",
    props: {
        modality: Object
    },
    setup(props) {
        const data = ref({});
        const paymentTypes = ref({});
        const searchData = ref({
            name: null,
        });
        const paymentType = ref({
            id: props.modality.id,
            name: null,
            pivot: {
                modality_id: props.modality.id,
                payment_type_id: null,
                order: null,
                amount: null,
                amount_by_registered: 0,
                check_out: false,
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
        const paymentTypeModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            getPaymentTypes();
            thisModal = new Modal(paymentTypeModal.value);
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
                paymentType.value.name = data.name;
                paymentType.value.pivot.payment_type_id = data.pivot.payment_type_id;
                paymentType.value.pivot.order = data.pivot.order;
                paymentType.value.pivot.amount = data.pivot.amount;
                paymentType.value.pivot.amount_by_registered = data.pivot.amount_by_registered;
                paymentType.value.pivot.check_out = data.pivot.check_out ? true : false;
                paymentType.value.pivot.state = data.pivot.state;
                paymentType.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            paymentType.value.name = "";
            paymentType.value.pivot.payment_type_id = null;
            paymentType.value.pivot.order = null;
            paymentType.value.pivot.amount = null;
            paymentType.value.pivot.amount_by_registered = 0;
            paymentType.value.pivot.check_out = false;
            paymentType.value.pivot.state = 1;
            paymentType.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/modalities/"+props.modality.id+"/payment-types/alldata?page=" +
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

        const getPaymentTypes = () => {
            axios
                .get("/registers/modalities/"+props.modality.id+"/payment-types/get-activated-payment-types")
                .then((response) => {
                    paymentTypes.value = response.data;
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
                payment_type_id: paymentType.value.pivot.payment_type_id,
                amount: paymentType.value.pivot.amount,
                amount_by_registered: paymentType.value.pivot.amount_by_registered,
                check_out: paymentType.value.pivot.check_out,
            }

            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/modalities/"+props.modality.id+"/payment-types/store", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getPaymentTypes();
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
                payment_type_id: paymentType.value.pivot.payment_type_id,
                order: paymentType.value.pivot.order,
                state: paymentType.value.pivot.state,
                amount: paymentType.value.pivot.amount,
                amount_by_registered: paymentType.value.pivot.amount_by_registered,
                check_out: paymentType.value.pivot.check_out,
            }
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/modalities/"+props.modality.id+"/payment-types/" + data.payment_type_id + "/update", data)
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
            axios.post("/registers/modalities/"+props.modality.id+"/payment-types/search", {name: searchData.value.name})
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
                        url: "/registers/modalities/"+props.modality.id+"/payment-types/" + id + "/delete",
                        data: {
                            payment_type_id: id,
                        }
                    }).then(response => {
                        clear();
                        getData();
                        getPaymentTypes();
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
            paymentTypes,
            paymentType,
            searchData,
            pagination,
            query,
            errors,
            paymentTypeModal,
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


