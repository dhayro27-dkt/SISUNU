<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Peticionarios</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-primary mb-3" @click="showModal(0)" v-if="!modality.culminated_evaluation">
                            <i class="fas fa-circle-plus"></i>
                            NUEVO
                        </button>
                    </div>

                    <div class="col-7 col-md-6">
                        <div class="input-group mb-3 d-flex justify-content-end">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Buscar por nombre completo" v-model="searchData" @keyup.enter="search()">
                                <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 order-2 order-sm-1" id="tableId">
                        <div class="card">
                            <div class="card-body" ref="tableContainer">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr class="text-center">
                                                <th>#</th>
                                                <th>Tipo Doc.</th>
                                                <th>N° de Doc.</th>
                                                <th style="text-align: justify">Nombre Completo</th>
                                                <th>Tipo de pago</th>
                                                <th style="text-align: justify">Descripción</th>
                                                <th v-if="!modality.culminated_evaluation">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            <tr
                                                v-for="(petitioner, i) in petitioners"
                                                :key="i"
                                            >
                                                <td> {{ i + 1 }} </td>
                                                <td> {{ petitioner.document_type.abbreviation }} </td>
                                                <td> {{ petitioner.document_number }} </td>
                                                <td style="text-align: justify"> {{ petitioner.fullname }} </td>
                                                <td> {{ petitioner.payment_type.name }} </td>
                                                <td style="text-align: justify"> {{ petitioner.description }} </td>
                                                <td class="table-action" v-if="!modality.culminated_evaluation">
                                                    <a
                                                        href="#"
                                                        title="Editar"
                                                        @click.prevent="
                                                            showModal(1, petitioner, i)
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
                                                            destroy(petitioner.id)
                                                        "
                                                    >
                                                        <vue-feather
                                                            type="trash"
                                                        ></vue-feather>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr v-if="petitioners.length == 0">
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
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="petitionerIdModal" tabindex="-1" aria-labelledby="petitionerModalLabel" aria-hidden="true" ref="petitionerModal">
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
                            <h5 class="modal-title" id="petitionerModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Peticionario</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de Documento</label>
                                    <select class="form-select" v-model="petitioner.document_type_id" :class="{ 'is-invalid': errors.document_type_id }">
                                        <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.document_type_id">
                                        {{ errors.document_type_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="document_number" class="form-label">Número de documento</label>
                                    <input type="text" v-model="petitioner.document_number" class="form-control" id="document_number" :class="{ 'is-invalid': errors.document_number }"/>
                                    <div class="invalid-feedback" v-if="errors.document_number">
                                        {{ errors.document_number[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="fullname" class="form-label">Nombre completo</label>
                                    <input type="text" v-model="petitioner.fullname" class="form-control" id="fullname" :class="{ 'is-invalid': errors.fullname }"/>
                                    <div class="invalid-feedback" v-if="errors.fullname">
                                        {{ errors.fullname[0] }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo de pago</label>
                                    <select class="form-select" v-model="petitioner.payment_type_id" :class="{ 'is-invalid': errors.payment_type_id }">
                                        <option :value="pt.id" v-for="(pt, i) in payment_types" :key="i">{{ pt.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.payment_type_id">
                                        {{ errors.payment_type_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Descripción</label>
                                    <input type="text" v-model="petitioner.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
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
    name: "ConvocatoryModalityPetitionerComponent",
    props: {
        modality: Object,
    },
    setup(props) {
        const petitioners = ref({});
        const document_types = ref([]);
        const payment_types = ref([]);
        const petitioner = ref({
            id: null,
            document_type_id: null,
            document_number: null,
            fullname: null,
            payment_type_id: null,
            description: null,
            convocatory_modality_id: props.modality.cm_id,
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
        const petitionerModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getDocumentTypes();
            getPaymentTypes();
            getData();
            thisModal = new Modal(petitionerModal.value);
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
                petitioner.value.id = data.id;
                petitioner.value.document_type_id = data.document_type_id;
                petitioner.value.document_number = data.document_number;
                petitioner.value.fullname = data.fullname;
                petitioner.value.description = data.description;
                petitioner.value.payment_type_id = data.payment_type_id;
                petitioner.value.state = data.state;
                petitioner.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            petitioner.value.id = null;
            petitioner.value.document_type_id = null;
            petitioner.value.document_number = null;
            petitioner.value.fullname = null;
            petitioner.value.description = null;
            petitioner.value.payment_type_id = null;
            petitioner.value.state = 1;
            petitioner.value.indice = null;
        };

        const getDocumentTypes = () => {
            axios.get("/registers/document-types/getDataEnable")
                .then((response) => {
                    document_types.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getPaymentTypes = () => {
            axios
                .get("/registers/modalities/"+props.modality.modality_id+"/payment-types/alldataenabled")
                .then((response) => {
                    payment_types.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/opening/convocatories/modalities/"+props.modality.cm_id+"/petitioners/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    petitioners.value = response.data.data;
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
            const loader = loading(false, formContainer.value);
            axios
                .post("/opening/convocatories/modalities/petitioners/store", petitioner.value)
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
            let data = petitioner.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/opening/convocatories/modalities/petitioners/" + data.id + "/update", data)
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
            axios.post("/opening/convocatories/modalities/"+props.modality.cm_id+"/petitioners/search", {fullname: searchData.value})
                .then((response) => {
                    petitioners.value = response.data.data;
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
                        .delete("/opening/convocatories/modalities/petitioners/" + id + "/destroy")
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
            document_types,
            payment_types,
            petitioners,
            petitioner,
            searchData,
            pagination,
            query,
            errors,
            petitionerModal,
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
