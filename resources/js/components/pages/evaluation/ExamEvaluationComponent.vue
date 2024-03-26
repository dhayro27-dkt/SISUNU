<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Evaluación del examen</h5>
            </div>
            <div class="card-body">
                <div class="row" v-if="state">
                    <div class="col-md-12" v-if="!exam.evaluation_total">
                        <button class="btn btn-primary mb-3" @click="store()">
                            <i class="fas fa-edit"></i>
                            Evaluar examen
                        </button>
                    </div>
                    <div class="col-md-12 text-end" v-else>
                        <button class="btn btn-danger mb-3" @click="destroy()">
                            <i class="fas fa-trash"></i>
                            Eliminar evaluación
                        </button>
                    </div>
                </div>

                <div class="row" v-if="exam.evaluation_total">
                    <div class="col-md-12">
                        <div class="d-inline-block me-2 difficulty-index">
                            <a :href="'/indice_dificultad/' + exam.exam_code" class="d-flex align-items-center" target="_blank">
                                <i class="fa fa-file-pdf me-2" style="font-size: 33px;"></i>
                                <div>Indice de Dificultad del Examen</div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th colspan="7">TOTAL</th>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th>Postulantes</th>
                                        <th>Asistentes</th>
                                        <th>Fichas de Identificación</th>
                                        <th>Fichas de Respuestas</th>
                                        <th>Postulantes retirados</th>
                                        <th>Fichas no Evaluados</th>
                                        <th>Postulantes Evaluados</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr>
                                        <td>{{ exam.enrollments_count }}</td>
                                        <td>{{ exam.attendances_count }}</td>
                                        <td>{{ exam.identification_sheets_count }}</td>
                                        <td>{{ exam.answer_sheets_count }}</td>
                                        <td>
                                            <span class="badge badge-danger-light" v-if="exam.enrollments_withdrawn_count" style="font-size: 15px;">{{ exam.enrollments_withdrawn_count }}</span>
                                            <span v-else>0</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-danger-light" v-if="exam.unidentified_exam_code_sheets_count" style="font-size: 15px;">{{ exam.unidentified_exam_code_sheets_count }}</span>
                                            <span v-else>0</span>
                                        </td>
                                        <td :class="'table-' + exam.color_state_evaluation">
                                            <span class="badge text-dark" :class="'badge-' + exam.color_state_evaluation + '-light'"  style="font-size: 15px;"> {{ exam.evaluation_total }} </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <i class="fas fa-circle text-success"></i> Total de evaluación correcta
                    </div>
                    <div class="col-md-4 text-md-center">
                        <i class="fas fa-circle text-warning"></i> Total de evaluación requiere verificación
                    </div>
                    <div class="col-md-4 text-md-end">
                        <i class="fas fa-circle text-danger"></i> Total de evaluación incorrecta
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { Popover } from "bootstrap";

export default {
    name: "ExamEvaluationComponent",
    props: {
        exam_id: Number,
        state: Number,
    },
    setup(props) {
        const exam = ref({
            id: null,
            code: null,
            document_type_id: null,
            document_number: null,
            fullname: null,
            payment_type_id: null,
            description: null,
            state: 1,
            indice: null,
        });
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

        onMounted(() => {
            getData();
            new Popover(document.body, {
                selector: "[data-bs-toggle='popover']",
                trigger: 'focus hover',
            });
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

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/"+props.exam_id+"/evaluation")
                .then((response) => {
                    exam.value = response.data.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const store = () => {
            const loader = loading(false, formContainer.value);
            axios.post("/exams/evaluation", {exam_id: props.exam_id})
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const destroy = () => {
            Swal.fire({
                title: "Seguro que desea eliminar la evaluación?",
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
                    axios.delete("/exams/evaluation/" + props.exam_id + "/delete")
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
            exam,
            formContainer,
            tableContainer,
            getData,
            store,
            destroy,
        };
    },
};
</script>
<style scoped>
    .difficulty-index{
        margin-bottom: 10px;
    }

    .difficulty-index a{
        color: #2E86C1;
        text-decoration: none;
    }

    .difficulty-index a:hover{
        color: #3498DB;
    }
</style>