<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Postulantes evaluados</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-5 col-md-6">
                        <!-- <button class="btn btn-primary mb-3" @click="showModal()">
                            <i class="fas fa-circle-plus"></i>
                            Retirar
                        </button> -->
                    </div>

                    <div class="col-7 col-md-6">
                        <div class="input-group mb-3 d-flex justify-content-end">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Código de Examen / Apellidos y Nombres" v-model="searchData" @keyup.enter="search()">
                                <button class="btn btn-primary" type="button" @click="search()"> <i class="fas fa-search"></i> Buscar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 order-2 order-sm-1" id="tableId">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-bordered">
                                <thead style="vertical-align: middle;">
                                    <tr class="text-center">
                                        <th rowspan="2">Foto</th>
                                        <th rowspan="2">Código de examen</th>
                                        <th rowspan="2">Nombre Completo</th>
                                        <th rowspan="2">Carrera profesional</th>
                                        <th colspan="3">Total de preguntas</th>
                                        <th colspan="2">Puntajes</th>
                                        <!-- <th rowspan="2"></th> -->
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th>Correcto</th>
                                        <th>Incorrecto</th>
                                        <th>Blanco</th>
                                        <th>Aptitud Académica</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(enrollment, i) in enrollments"
                                        :key="i"
                                    >
                                        <td> 
                                            <img :src="enrollment.photo_src" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td> {{ enrollment.exam_code }} </td>
                                        <td style="text-align: justify"> {{ enrollment.fullname }} </td>
                                        <td> {{ enrollment.career }} </td>
                                        <td> {{ enrollment.correct_score }} </td>
                                        <td> {{ enrollment.incorrect_score }} </td>
                                        <td> {{ enrollment.blank_score }} </td>
                                        <td> {{ enrollment.academic_aptitude_value }} </td>
                                        <td> {{ enrollment.score_value }} </td>
                                        <!-- <td class="table-action"> 
                                            <a href="#">
                                                <i class="fas fa-chart-line" style="font-size: 25px; color: #3498DB;"></i>
                                            </a>
                                        </td> -->
                                    </tr>
                                    <tr v-if="enrollments.length == 0">
                                        <td colspan="10" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="searchData === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "EvaluationEnrollmentComponent",
    props: {
        exam_id: Number,
    },
    setup(props) {
        const enrollments = ref({});
        const enrollment = ref({
            id: null,
            exam_code: null,
            withdrawal_reason: '',
            exam_id: props.exam_id,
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
        const searchData = ref('');
        const errors = ref({});
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const enrollmentModal = ref(null);

        let thisModal = null;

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

        const showModal = () => {
            clear();
            thisModal.show();
        };

        const clear = () => {
            errors.value = {};
            enrollment.value.id = null;
            enrollment.value.exam_code = null;
            enrollment.value.withdrawal_reason = '';
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/"+props.exam_id+"/evaluation/enrollments?page=" + pagination.value.current_page)
                .then((response) => {
                    enrollments.value = response.data.data;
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

        const search = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/exams/"+props.exam_id+"/evaluation/enrollments/search", {search: searchData.value})
                .then((response) => {
                    enrollments.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        return {
            enrollments,
            enrollment,
            searchData,
            pagination,
            errors,
            enrollmentModal,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            clear,
            getData,
            search,
        };
    },
};
</script>
