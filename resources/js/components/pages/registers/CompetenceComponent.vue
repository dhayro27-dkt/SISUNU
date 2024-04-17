<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{competence_model.name}} / COMPETENCIAS</strong></h3>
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
                        <input type="text" class="form-control" placeholder="Buscar por nombre o denominación" v-model="searchData.name" @keyup.enter="search()">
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
                                        <th style="text-align: justify">Nombre</th>
                                        <th style="text-align: justify">Denominación</th>
                                        <th style="text-align: justify">Cursos</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(competence, i) in competences" :key="i">
                                        <td>{{ i + 1 }}</td>
                                        <td style="text-align: justify"> {{ competence.name }} </td>
                                        <td style="text-align: justify"> {{ competence.denomination }} </td>
                                        <td class="text-start">
                                            <li v-for="(c, j) in competence.courses" :key="j">{{ c.abbreviation }}</li>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="competence.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Editar" @click.prevent=" showModal(1, competence, i)">
                                                <vue-feather type="edit-2"></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a href="#" title="Eliminar" @click.prevent="destroy(competence.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="competences.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="competenceIdModal" tabindex="-1" aria-labelledby="competenceModalLabel" aria-hidden="true" ref="competenceModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="condition ? update() : store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="competenceModalLabel">{{ condition ? 'Modificar' : 'Nueva' }} Competencia</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="name" class="form-label">Nombre</label>
                                    <input type="text" v-model="competence.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                    <div class="invalid-feedback" v-if="errors.name">
                                        {{ errors.name[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="denomination" class="form-label">Denominación</label>
                                    <input type="text" v-model="competence.denomination" class="form-control" id="denomination" :class="{ 'is-invalid': errors.denomination }"/>
                                    <div class="invalid-feedback" v-if="errors.denomination">
                                        {{ errors.denomination[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition">
                                    <label for="state" class="form-label">Estado:</label>
                                    <select class="form-select" v-model="competence.state"  :class="{ 'is-invalid': errors.state }">
                                        <option selected value="1">ACTIVO</option>
                                        <option selected value="0">NO ACTIVO</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state">
                                        {{ errors.state[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <div class="row">
                                        <div class="col-md-6" v-for="(c, i) in courses" :key="i">
                                            <div class="estilo-cursos" :class="{'active': c.selected}" @click="selectCourse(i)">
                                                {{ c.abbreviation }}
                                            </div>
                                        </div>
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

import { ref, onMounted, watch } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";

export default {
    name: "CompetenceComponent",
    props: {
        competence_model: Object
    },
    setup(props) {
        const courses = ref({});
        const competences = ref({});
        const searchData = ref({
            competence_model_id: props.competence_model.id,
            name: null,
        });
        const competence = ref({
            id: null,
            name: null,
            denomination: null,
            competence_model_id: props.competence_model.id,
            state: 1,
            courses: [],
            indice: null,
        });
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const competenceModal = ref(null);
        let thisModal = null;

        onMounted(() => {
            getCourses();
            getData();
            thisModal = new Modal(competenceModal.value);
        });

        watch(courses, (newCourses, oldCourses) => {
            const selectedCourses = newCourses.filter(course => course.selected).map(course => course.id);;
            competence.value.courses = selectedCourses;
        }, { deep: true });

        const selectCourse = (i) => {
            courses.value[i].selected = !courses.value[i].selected;
        }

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
                competence.value.id = data.id;
                competence.value.name = data.name;
                competence.value.denomination = data.denomination;
                competence.value.state = data.state;
                competence.value.indice = i;
            }
        };
        const clear = () => {
            condition.value = null;
            errors.value = {};
            competence.value.id = null;
            competence.value.name = null;
            competence.value.denomination = null;
            competence.value.courses = [];
            competence.value.state = 1;
            competence.value.indice = null;

            courses.value.forEach(c => c.selected = false);
        };
        const getCourses = () => {
            axios.get("/registers/curricular-areas/courses")
                .then((response) => {
                    courses.value = response.data;
                }).catch((error) => {
                    notyfError();
                });
        };
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/competence-models/"+props.competence_model.id+"/competences/alldata")
                .then((response) => {
                    competences.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };
        const store = () => {
            let data = competence.value;
            const loader = loading(false, formContainer.value);
            axios.post("/registers/competence-models/competences/store", data)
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
        const update = () => {
            let data = competence.value;
            const loader = loading(null, formContainer.value);
            axios.put("/registers/competence-models/competences/" + data.id + "/update", data)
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
            axios.post("/registers/competence-models/competences/search", {name: searchData.value.name, competence_model_id: searchData.value.competence_model_id})
                .then((response) => {
                    competences.value = response.data;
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
                    axios.delete("/registers/competence-models/competences/" + id + "/delete")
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
            courses,
            competences,
            competence,
            searchData,
            query,
            errors,
            competenceModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            selectCourse,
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
<style scoped>
    .estilo-cursos{
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 2px 5px;
        margin-bottom: 5px;
        cursor: pointer;
        color: #000;
    }

    .estilo-cursos:hover{
        background: #EBF5FB;
    }

    .estilo-cursos.active{
        background: #AED6F1;
        border: 1px solid #85C1E9;
    }
</style>