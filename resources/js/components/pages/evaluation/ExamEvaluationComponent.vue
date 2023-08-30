<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Evaluación del examen</h5>
            </div>
            <div class="card-body">
                <div class="row">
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

                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr class="text-center" style="vertical-align: middle;">
                                <th>Total Fichas de Identificación</th>
                                <th>Total Fichas de Respuestas</th>
                                <th>Total Asistentes</th>
                                <th>Total Fichas no Identificadas</th>
                                <th>Total Postulantes retirados</th>
                                <th>Total Evaluados</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr>
                                <td>{{ exam.identification_sheets_count }}</td>
                                <td>{{ exam.answer_sheets_count }}</td>
                                <td>{{ exam.attendances_count }}</td>
                                <td>
                                    <span class="badge badge-danger-light" v-if="exam.unidentified_exam_code_sheets_count" style="font-size: 15px;">{{ exam.unidentified_exam_code_sheets_count }}</span>
                                    <span v-else>0</span>
                                </td>
                                <td>
                                    <span class="badge badge-danger-light" v-if="exam.attendances_count" style="font-size: 15px;">{{ exam.attendances_count }}</span>
                                    <span v-else>0</span>
                                </td>
                                <td class="table-success">
                                    <span class="badge badge-success-light text-dark"  style="font-size: 15px;"> {{ exam.evaluation_total }} </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
    name: "ExamEvaluationComponent",
    props: {
        exam_id: Number,
    },
    setup(props) {
        const exam = ref({
            id: null,
            document_type_id: null,
            document_number: null,
            fullname: null,
            payment_type_id: null,
            description: null,
            convocatory_modality_id: props.exam_id,
            state: 1,
            indice: null,
        });
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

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
