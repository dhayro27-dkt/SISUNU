<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{area.name}}</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por carrera profesional" v-model="searchData.name" @keyup.enter="search()">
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
                                        <th>#</th>
                                        <th style="text-align: justify">Carrera profesional</th>
                                        <th style="text-align: justify">Abreviatura</th>
                                        <th>Puntaje mínimo (Simulacro)</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(career, i) in careers" :key="i">
                                        <td> {{ i + 1 }} </td>
                                        <td style="text-align: justify"> {{ career.name }} </td>
                                        <td style="text-align: justify"> {{ career.abbreviature }} </td>
                                        <td> {{ career.minimum_score }} </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, career, i)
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
                                                    destroy(career.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="careers.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="4"
                            @paginate="query === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="careerIdModal" tabindex="-1" aria-labelledby="careerModalLabel" aria-hidden="true" ref="careerModal">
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
                            <h5 class="modal-title" id="careerModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} carrera profesional</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="name" class="form-label">Carrera profesional</label>
                                    <input type="text" v-model="career.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                    <div class="invalid-feedback" v-if="errors.name">
                                        {{ errors.name[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="abbreviature" class="form-label">Abreviatura</label>
                                    <input type="text" v-model="career.abbreviature" class="form-control" id="abbreviature" :class="{ 'is-invalid': errors.abbreviature }"/>
                                    <div class="invalid-feedback" v-if="errors.abbreviature">
                                        {{ errors.abbreviature[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="minimum_score" class="form-label">Puntaje mínimo</label>
                                    <input type="text" v-model="career.minimum_score" class="form-control" id="minimum_score" :class="{ 'is-invalid': errors.minimum_score }"/>
                                    <div class="invalid-feedback" v-if="errors.minimum_score">
                                        {{ errors.minimum_score[0] }}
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
    name: "careerComponent",
    props: {
        area: Object
    },
    setup(props) {
        const careers = ref({});
        const searchData = ref({
            area_id: props.area.id,
            name: null,
        });
        const career = ref({
            id: null,
            name: null,
            abbreviature: null,
            minimum_score: null,
            area_id: props.area.id,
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
        const careerModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(careerModal.value);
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
                career.value.id = data.id;
                career.value.name = data.name;
                career.value.abbreviature = data.abbreviature;
                career.value.minimum_score = data.minimum_score;
                career.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            career.value.id = null;
            career.value.name = null;
            career.value.abbreviature = null;
            career.value.minimum_score = null;
            career.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/registers/areas/"+props.area.id+"/careers/alldata?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    careers.value = response.data.data;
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
            let data = career.value;
            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/areas/careers/store", data)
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
            let data = career.value;
            console.log(data);
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/areas/careers/" + data.id + "/update", data)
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
            axios.post("/registers/areas/careers/search", {name: searchData.value.name, area_id: searchData.value.area_id})
                .then((response) => {
                    careers.value = response.data.data;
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
                        .delete("/registers/areas/careers/" + id + "/delete")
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
            careers,
            career,
            searchData,
            pagination,
            query,
            errors,
            careerModal,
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


