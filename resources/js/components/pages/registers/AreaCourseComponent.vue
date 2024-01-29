<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{area.name}}: {{ area.denomination }} | CURSOS</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por curso" v-model="searchData.name" @keyup.enter="search()">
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
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th style="text-align: left;">Curso</th>
                                        <th>Rango de preguntas</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(d, i) in data" :key="i">
                                        <td> {{ i + 1 }} </td>
                                        <td style="text-align: justify"> {{ d.name }} </td>
                                        <td> {{ d.pivot.range_questions }} </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="d.pivot.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a
                                                href="#"
                                                title="Editar"
                                                @click.prevent="
                                                    showModal(1, d, i)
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
                                                    destroy(d.pivot.course_id)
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
        <div class="modal fade" id="areaCourseIdModal" tabindex="-1" aria-labelledby="areaCourseModalLabel" aria-hidden="true" ref="areaCourseModal">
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
                            <h5 class="modal-title" id="areaCourseModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} Curso {{condition ? '('+areaCourse.name+')' : ''}}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="course_id" class="form-label">Curso:</label>
                                    <select class="form-select" v-model="areaCourse.pivot.course_id"  :class="{ 'is-invalid': errors.course_id }">
                                        <option v-for="(r, i) in courses" :value="r.id" :key="i">{{ r.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.course_id">
                                        {{ errors.course_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="range_questions" class="form-label">Rango de preguntas (Ejem: 1-6)</label>
                                    <input type="text" v-model="areaCourse.pivot.range_questions" class="form-control" id="range_questions" :class="{ 'is-invalid': errors.range_questions }"/>
                                    <div class="invalid-feedback" v-if="errors.range_questions">
                                        {{ errors.range_questions[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="areaCourse.pivot.state"  :class="{ 'is-invalid': errors.state }">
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
    name: "AreaCourseComponent",
    props: {
        area: Object
    },
    setup(props) {
        const data = ref({});
        const courses = ref({});
        const searchData = ref({
            name: null,
        });
        const areaCourse = ref({
            id: props.area.id,
            name: null,
            pivot: {
                area_id: props.area.id,
                course_id: null,
                range_questions: null,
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
        const areaCourseModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            getCourses();
            thisModal = new Modal(areaCourseModal.value);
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
                areaCourse.value.name = data.name;
                areaCourse.value.pivot.course_id = data.pivot.course_id;
                areaCourse.value.pivot.range_questions = data.pivot.range_questions;
                areaCourse.value.pivot.state = data.pivot.state;
                areaCourse.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            areaCourse.value.name = "";
            areaCourse.value.pivot.range_questions = null;
            areaCourse.value.pivot.course_id = null;
            areaCourse.value.pivot.state = 1;
            areaCourse.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/areas/"+props.area.id+"/courses/alldata?page=" + pagination.value.current_page)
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

        const getCourses = () => {
            axios.get("/registers/areas/"+props.area.id+"/courses/get-activated-courses")
                .then((response) => {
                    courses.value = response.data;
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
                area_id: props.area.id,
                course_id: areaCourse.value.pivot.course_id,
                range_questions: areaCourse.value.pivot.range_questions,
            }

            const loader = loading(false, formContainer.value);
            axios
                .post("/registers/areas/"+props.area.id+"/courses/store", data)
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getCourses();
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
                area_id: props.area.id,
                course_id: areaCourse.value.pivot.course_id,
                range_questions: areaCourse.value.pivot.range_questions,
                state: areaCourse.value.pivot.state,
            }
            const loader = loading(null, formContainer.value);
            axios.put("/registers/areas/"+props.area.id+"/courses/update", data)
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
            axios.post("/registers/areas/"+props.area.id+"/courses/search", {name: searchData.value.name})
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
                        url: "/registers/areas/"+props.area.id+"/courses/" + id + "/delete",
                        data: {
                            course_id: id,
                        }
                    }).then(response => {
                        clear();
                        getData();
                        getCourses();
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
            courses,
            areaCourse,
            searchData,
            pagination,
            query,
            errors,
            areaCourseModal,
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


