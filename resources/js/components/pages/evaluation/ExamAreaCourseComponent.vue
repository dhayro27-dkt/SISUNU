<template>
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Estructura del examen</h5>
            </div>
            <div class="card-body">
                <div class="row" v-if="state && !showStructure">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-success mb-3" @click="addRow()">
                            <i class="fas fa-plus-circle"></i>
                            Agregar
                        </button>
                    </div>

                    <div class="col-7 col-md-6 text-end">
                        <button class="btn btn-primary mb-3" @click="store()">
                            <i class="fas fa-save"></i>
                            Guardar
                        </button>
                    </div>
                </div>
                <div class="row" v-else-if="state">
                    <div class="col-5 col-md-6">
                    </div>

                    <div class="col-7 col-md-6 text-end">
                        <button class="btn btn-danger mb-3" @click="destroy()">
                            <i class="fas fa-remove"></i>
                            Eliminar
                        </button>
                    </div>
                </div>

                <div class="row" v-if="showStructure">
                    <div class="col-md-12 order-2 order-sm-1" id="tableId">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-bordered table-sm">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th rowspan="2" width="100px">ORDEN DE PREGUNTAS</th>
                                        <th rowspan="2">CURSO</th>
                                        <th :colspan="areas.length">NÚMERO DE PREGUNTAS</th>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th v-for="(a, i) in areas" :key="i" width="100px">{{ a.name }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(c, i) in dataStructure" :key="i">
                                        <td>{{ i + 1 }}</td>
                                        <td>{{ c.name }}</td>
                                        <td v-for="(a, j) in areas" :key="j" :class="{'total-nothing-area': !c.areas[a.id]}">
                                            <div>
                                                {{ c.areas[a.id] ? c.areas[a.id].range : '' }}
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-end">TOTAL</th>
                                        <th v-for="(a, i) in areas" :key="i" width="100px">{{ totalStructure[a.id] }}</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row" v-else-if="state">
                    <div class="col-md-12 order-2 order-sm-1" id="tableId">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-bordered table-sm">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th rowspan="2" width="100px">ORDEN DE PREGUNTAS</th>
                                        <th rowspan="2">CURSO</th>
                                        <th :colspan="areas.length">NÚMERO DE PREGUNTAS</th>
                                        <th rowspan="2" width="100px"></th>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th v-for="(a, i) in areas" :key="i" width="100px">{{ a.name }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(c, i) in courses" :key="i">
                                        <td>{{ i + 1 }}</td>
                                        <template v-if="c.id">
                                            <td>{{ c.name }}</td>
                                            <td v-for="(a, j) in c.areas" :key="j">
                                                <div :title="a.range"> 
                                                    <input type="text" 
                                                            class="form-control text-center" 
                                                            style="padding: 0px;" 
                                                            v-model="a.total"
                                                            @keyup="controlField(i, j)" 
                                                            @click="controlField(i, j)" 
                                                            @blur="controlField(i, j, 1)"
                                                    /> 
                                                </div>
                                            </td>
                                        </template>
                                        <template v-else>
                                            <td>
                                                <div style="cursor: pointer; color: #2874a6;" @click="showModal(i)">
                                                    <i class="fas fa-plus-circle"></i> Seleccionar
                                                </div>
                                            </td>
                                            <td class="table-secondary" v-for="(a, j) in c.areas" :key="j"></td>
                                        </template>
                                        <td>
                                            <div style="cursor: pointer;" @click.prevent="removeRow(i)">
                                                <i class="fas fa-minus-circle text-danger" style="font-size: 20px;"></i>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-end">TOTAL</th>
                                        <th v-for="(a, i) in areas" :key="i" width="100px">{{ totalAreas[a.id].total }}</th>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="examAreaCourseIdModal" tabindex="-1" aria-labelledby="examAreaCourseModalLabel" aria-hidden="true" ref="examAreaCourseModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="examAreaCourseModalLabel">CURSOS</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <template v-for="(c, i) in dataCourses" :key="i">
                            <div class="select-course" @click="selectCourse(i)" v-if="!c.selected">{{ c.name }}</div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";

export default {
    name: "ExamAreaCourseComponent",
    props: {
        exam_id: Number,
        state: Number
    },
    setup(props) {
        const areas = ref([]);
        const courses = ref([]);
        const dataCourses = ref([]);
        const dataStructure = ref([]);
        const totalStructure = ref([]);
        const showStructure = ref(false);

        const indice = ref(null);
        
        const errors = ref({});
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const examAreaCourseModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getData();
            getDataAreas();
            getDataCourses();
            thisModal = new Modal(examAreaCourseModal.value);
        });

        const addRow = () => {
            let dataAreas = [];
            for(let i in areas.value)
            {
                dataAreas.push({
                    id: areas.value[i].id,
                    name: areas.value[i].name,
                    total: 0,
                    range: ''
                });
            }

            courses.value.push({
                id: null,
                name: null,
                exam_id: props.exam_id,
                indiceDataCourse: null,
                areas: dataAreas 
            });

        }

        const removeRow = (index) => {
            let course = courses.value[index];

            if(course.id){
                dataCourses.value[course.indiceDataCourse].selected = 0;
            }

            courses.value.splice(index, 1);

            if(courses.value.length === 0) {
                addRow();
            }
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

        const notyfError = (error = "Sucedió un error...") => {
            notyf.error({
                message: error,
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

        const showModal = (i) => {
            clear();
            indice.value = i;
            thisModal.show();
        };

        const clear = () => {
            errors.value = {};
        };

        const getDataAreas = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/"+props.exam_id+"/getAreasEnabled")
                .then((response) => {
                    areas.value = response.data;
                    addRow();
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getDataCourses = () => {
            axios.get("/registers/curricular-areas/courses")
                .then((response) => {
                    dataCourses.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getData = () => {
            showStructure.value = false;
            axios.get("/exams/" + props.exam_id + "/get-structure")
                .then((response) => {
                    dataStructure.value = response.data.structure;
                    totalStructure.value = response.data.totalStructure;
                    showStructure.value = response.data.show;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const selectCourse = (i) => {
            let course = dataCourses.value[i];
            courses.value[indice.value].id = course.id;
            courses.value[indice.value].name = course.name;
            courses.value[indice.value].indiceDataCourse = i;
            dataCourses.value[i].selected = 1;
            indice.value = null;
            thisModal.hide();
        }

        const totalAreas = computed(() => {
            let total = [];
            let a;
            let ca;
            let init = 0;
            let end = 0;

            for(let i in areas.value){
                a = areas.value[i];
                total[a.id] = {
                    total: 0,
                    totalRange: 1
                };
            }

            for(let i in courses.value){
                for(let j in courses.value[i].areas){
                    ca = courses.value[i].areas[j];

                    if(parseInt(ca.total)){
                        total[ca.id].total += parseInt(ca.total);
                        init = total[ca.id].totalRange;
                        end = total[ca.id].totalRange + parseInt(ca.total) - 1;
                        courses.value[i].areas[j].range = init + '-' + end;
                        total[ca.id].totalRange += parseInt(ca.total);
                    }else{
                        courses.value[i].areas[j].range = null;
                    }
                }
            }

            return total;
        });

        const controlField = (i, j, bool = 0) => {
            let number = courses.value[i].areas[j].total;
            if(isNaN(number)) courses.value[i].areas[j].total = null;

            if(bool){
                if(number == 0 || number == null) courses.value[i].areas[j].total = 0;
            }else{
                if(number == 0 || number == null) courses.value[i].areas[j].total = null;
            }
        }

        const store = () => {
            const loader = loading(false, formContainer.value);
            axios.post("/exams/structure/store", {courses: courses.value})
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
        };

        const destroy = () => {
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
                    axios.post("/exams/"+props.exam_id+"/delete-structure")
                        .then((response) => {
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
            areas,
            courses,
            dataCourses,
            totalAreas,
            showStructure,
            dataStructure,
            totalStructure,
            errors,
            examAreaCourseModal,
            thisModal,
            formContainer,
            tableContainer,
            notyfError,
            selectCourse,
            showModal,
            addRow,
            removeRow,
            controlField,
            clear,
            store,
            destroy,
        };
    },
};
</script>

<style scoped>
    .select-course{
        cursor: pointer;
        padding: 5px;
        margin: 5px 0px;
        background: #ebf5fb;
        color: #000;
    }

    .select-course:hover{
        background: #aed6f1;
    }

    .total-nothing-area{
        background: #fdedec;
        border: 1px solid #fadbd8;
        cursor: not-allowed;
    }
</style>