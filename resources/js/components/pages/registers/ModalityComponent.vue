<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Modalidades de Admisión</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por modalidad" v-model="searchData" @keyup.enter="search()">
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
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th>Código</th>
                                        <th>Modalidad</th>
                                        <th class="d-none d-lg-table-cell">Abreviatura</th>
                                        <th class="d-none d-lg-table-cell">¿Es reserva?</th>
                                        <th class="d-none d-lg-table-cell">Tipo</th>
                                        <th class="d-none d-lg-table-cell">Inscripción Automática</th>
                                        <th class="d-none d-lg-table-cell">Descripción</th>
                                        <th>Estado</th>
                                        <th>Requisitos</th>
                                        <th>Tipos de pago</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(modality, i) in modalities"
                                        :key="i"
                                    >
                                        <td> {{ modality.code }} </td>
                                        <td style="text-align: justify"> {{ modality.name }} </td>
                                        <td> {{ modality.abbreviature }} </td>
                                        <td> {{ modality.is_reserve ? 'SI' : 'NO' }} </td>
                                        <td> {{ modality.type === 'admission' ? 'ADMISIÓN' : 'CEPREUNU' }} </td>
                                        <td> {{ modality.automatic_registration ? 'SI' : 'NO' }} </td>
                                        <td> <span v-html="modality.description"></span> </td>
                                        <!-- style="white-space: pre-line;" -->
                                        <td>
                                            <span class="badge badge-success-light" v-if="modality.state == 1">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/registers/modalities/'+modality.id+'/requirements'">
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/registers/modalities/'+modality.id+'/payment-types'">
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
                                                    showModal(1, modality, i)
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
                                                    destroy(modality.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="modalities.length == 0">
                                        <td colspan="10" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="modalityIdModal" tabindex="-1" aria-labelledby="modalityModalLabel" aria-hidden="true" ref="modalityModal">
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
                            <h5 class="modal-title" id="modalityModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Modalidad</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-4">
                                    <label for="code" class="form-label">Código</label>
                                    <input type="text" v-model="modality.code" class="form-control" id="code" :class="{ 'is-invalid': errors.code }"/>
                                    <div class="invalid-feedback" v-if="errors.code">
                                        {{ errors.code[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-8">
                                    <label for="name" class="form-label">Modalidad de admisión</label>
                                    <input type="text" v-model="modality.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                    <div class="invalid-feedback" v-if="errors.name">
                                        {{ errors.name[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="abbreviature" class="form-label">Abreviatura</label>
                                    <input type="text" v-model="modality.abbreviature" class="form-control" id="abbreviature" :class="{ 'is-invalid': errors.abbreviature }"/>
                                    <div class="invalid-feedback" v-if="errors.abbreviature">
                                        {{ errors.abbreviature[0] }}
                                    </div>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <label for="is_reserve" class="form-label">¿Es una modalidad de reserva de vacante?</label>
                                    <select class="form-select" v-model="modality.is_reserve"  :class="{ 'is-invalid': errors.is_reserve }">
                                        <option selected value="0">NO</option>
                                        <option value="1">SI</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.is_reserve">
                                        {{ errors.is_reserve[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="university_origin" class="form-label">¿Necesita datos de universidad de procedencia?</label>
                                    <select class="form-select" v-model="modality.university_origin"  :class="{ 'is-invalid': errors.university_origin }">
                                        <option selected value="0">NO</option>
                                        <option value="1">SI</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.university_origin">
                                        {{ errors.university_origin[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="automatic_registration" class="form-label">¿Inscripción automática en caso el postulante no ingrese?</label>
                                    <select class="form-select" v-model="modality.automatic_registration"  :class="{ 'is-invalid': errors.automatic_registration }">
                                        <option selected value="0">NO</option>
                                        <option value="1">SI</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.automatic_registration">
                                        {{ errors.automatic_registration[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="type" class="form-label">Tipo de modalidad:</label>
                                    <select class="form-select" v-model="modality.type"  :class="{ 'is-invalid': errors.type }">
                                        <option selected value="admission">ADMISIÓN</option>
                                        <option value="cepreunu">CEPREUNU</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.type">
                                        {{ errors.type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="modality.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Descripción</label>
                                    <textarea v-model="modality.description" rows="5" class="form-control" id="description" :class="{ 'is-invalid': errors.description }">
                                    </textarea>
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
    name: "ModalityComponent",
    setup() {
        const modalities = ref({});
        const modality = ref({
            id: null,
            name: null,
            code: null,
            abbreviature: null,
            university_origin: null,
            type: null,
            is_reserve: null,
            automatic_registration: null,
            description: null,
            state: null,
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
        const modalityModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(modalityModal.value);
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
                modality.value.id = data.id;
                modality.value.name = data.name;
                modality.value.code = data.code;
                modality.value.abbreviature = data.abbreviature;
                modality.value.university_origin = data.university_origin;
                modality.value.type = data.type;
                modality.value.is_reserve = data.is_reserve;
                modality.value.automatic_registration = data.automatic_registration;
                modality.value.description = data.description;
                modality.value.state = data.state;
                modality.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            modality.value.id = null;
            modality.value.name = null;
            modality.value.code = null;
            modality.value.abbreviature = null;
            modality.value.university_origin = 0;
            modality.value.type = null;
            modality.value.is_reserve = null;
            modality.value.automatic_registration = null;
            modality.value.description = null;
            modality.value.state = null;
            modality.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/modalities/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    modalities.value = response.data.data;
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
            let data = modality.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/modalities", data)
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
            let data = modality.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/modalities/" + data.id, data)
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
            axios.post("/registers/modalities/search", {name: searchData.value})
                .then((response) => {
                    modalities.value = response.data.data;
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
                        .delete("/registers/modalities/" + id)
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
            modalities,
            modality,
            searchData,
            pagination,
            query,
            errors,
            modalityModal,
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
