<template>
    <div>
        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Evaluación de expediente</h5>
                    </div>
                    <div class="card-body" ref="tableContainer">
                        <div class="row" v-if="report">
                            <table class="table table-borderless my-0">
                                <thead>
                                    <tr>
                                        <th>REPORTES</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(r, i) in reports" :key="i">
                                        <td>
                                            <a :href="r.url" target="_blank">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0">
                                                        <div class="bg-light rounded-2">
                                                            <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <strong></strong>
                                                        <div class="text-muted">
                                                            {{ r.name }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-end" v-if="state_ef">
                                            <button class="btn btn-danger" @click="destroy()">Eliminar</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row" v-else>
                            <div class="col-md-12">
                                <div class="text-end mb-3">
                                    <button class="btn btn-primary" @click="store()">Evaluar</button>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered" style="color: #000;">
                                        <thead class="text-center" style="vertical-align: middle;">
                                            <tr>
                                                <th rowspan="2">#</th>
                                                <th rowspan="2">CÓDIGO</th>
                                                <th rowspan="2">APELLIDOS Y NOMRBES</th>
                                                <th rowspan="2">CARRERA PROFESIONAL</th>
                                                <th :colspan="variables.length" v-if="variables.length > 0">PUNTAJES</th>
                                                <th rowspan="2">CONDICIÓN</th>
                                                <th rowspan="2">OBSERVACIÓN</th>
                                            </tr>
                                            <tr v-if="variables.length > 0">
                                                <th v-for="(v, i) in variables" :key="i">{{ v.variable }}</th> 
                                            </tr>
                                        </thead>
                                        <tbody style="vertical-align: middle;">
                                            <tr v-for="(e, i) in evaluation_files" :class="{'table-danger': e.state_evaluation == 3}" :key="i">
                                                <th class="text-center">{{ i + 1 }}</th>
                                                <td>{{ e.exam_code }}</td>
                                                <td>{{ e.fullname }}</td>
                                                <td>
                                                    <div style="font-size: 13px; font-weight: bold; border-bottom: 1px solid #CCD1D1;">{{ e.headquarter_name }}</div>
                                                    <div style="font-size: 14px;">{{ e.career_name }}</div>
                                                </td>
                                                <td class="text-center" v-for="(s, j) in e.scores" style="min-width: 60px; max-width: 80px; color: #000;" :key="j">
                                                    <input type="text" 
                                                            class="form-control text-center" 
                                                            style="min-width: 60px; max-width: 80px; padding: 6px 4px; color: #000;" 
                                                            :class="{'added-score': s.score_value > 0}" 
                                                            v-model="s.score_value" 
                                                            @keyup="controlField(i,j)" 
                                                            @click="controlField(i,j)" 
                                                            @blur="controlField(i,j, 1)" v-if="e.state_evaluation == 1"
                                                    />
                                                </td>
                                                <td class="text-center" style="min-width: 170px;">
                                                    <button class="btn btn-sm me-2" 
                                                        :class="{'btn-square btn-success': e.state_evaluation == 1, 'btn-square btn-outline-secondary': e.state_evaluation == 3}" 
                                                        @click="() => { e.state_evaluation = 1 }">
                                                        APTO
                                                    </button>
                                                    <button class="btn btn-sm" 
                                                        :class="{'btn-square btn-danger': e.state_evaluation == 3, 'btn-square btn-outline-danger': e.state_evaluation == 1}" 
                                                        @click="() => { e.state_evaluation = 3 }">
                                                        NO APTO
                                                    </button>
                                                </td>
                                                <td>
                                                    <template v-if="e.state_evaluation == 3">
                                                        <input type="text" class="form-control" v-model="e.withdrawal_reason" :class="{ 'is-invalid': e.error }" @click="() => {e.error = ''}"/>
                                                        <div class="invalid-feedback" v-if="e.error">
                                                            {{ e.error }}
                                                        </div>
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr class="text-center" v-if="evaluation_files.length === 0">
                                                <td colspan="5">No hay registros para mostrar</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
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
import moment from 'moment';

export default {
    name: "FileComponent",
    props: {
        ef_id: Number,
        efm_id: Number,
        cm_id: Number,
        state: Number,
        state_ef: Number,
    }, 
    setup(props) {
        const files = ref([]);
        const variables = ref([]);
        const evaluation_files = ref([]);
        const modalities = ref([]);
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
        const errors = ref([]);
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const fileModal = ref(null);

        const report = ref(props.state);
        const reports = ref([]);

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

        const notyfError = (msg = "Sucedió un error...") => {
            notyf.error({
                message: msg,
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

            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = [];
        };

        const controlField = (i, j, w = 0) => {
            let number = evaluation_files.value[i].scores[j].score_value;
            if(isNaN(number)) evaluation_files.value[i].scores[j].score_value = null;

            if(w){
                if(number == 0 || number == null) evaluation_files.value[i].scores[j].score_value = 0;
            }else{
                if(number == 0 || number == null) evaluation_files.value[i].scores[j].score_value = null;
            }
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/evaluations/files/" + props.cm_id + "/" + props.efm_id + "/getEnrollments")
                .then((response) => {
                    evaluation_files.value = response.data.enrollments;
                    variables.value = response.data.variables;
                    reports.value = response.data.reports;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const store = () => {
            Swal.fire({
                title: "Seguro que desea evaluar?",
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

                    let bool = false;
                    evaluation_files.value.forEach(ef => {
                        if(ef.state_evaluation == 3 && !ef.withdrawal_reason){
                            ef.error = 'Ingrese una observación';
                            if(!bool) bool = true;
                        }
                    });

                    if(bool) {
                        notyfError('Por favor, complete los campos requeridos');
                        return;
                    }

                    let data = {
                        evaluation_file_id: props.ef_id,
                        evaluation_files: evaluation_files.value,
                        evaluation_file_modality_id: props.efm_id,
                    };

                    const loader = loading(false, tableContainer.value);
                    axios.post("/evaluations/files/evaluation", data)
                        .then((response) => {
                            clear();
                            getData();
                            notyfSuccess(response.data.message);
                            report.value = 1;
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
            evaluation_files,
            variables,
            files,
            searchData,
            pagination,
            query,
            errors,
            fileModal,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            modalities,
            report,
            reports,
            controlField,
            notyfError,
            showModal,
            clear,
            getData,
            store,
        };
    },
};
</script>
<style scoped>
    .color_invalid{
        color: #dd4045;
    }

    .mve{
        border: 1px solid #45B39D;
        background: #A2D9CE;
        color: #000;
        font-size: 12px;
        font-weight: bold;
        border-radius: 3px;
        padding: 2px;
        margin: 3px;
    }

    .table-green{
        background-color: #A2D9CE !important;
        border: 1px solid #45B39D !important;
        color: #000;
    }

    .table-blue{
        background-color: #AED6F1 !important;
        border: 1px solid #5DADE2 !important;
        color: #000;
    }

    .table-green-light{
        background-color: #D0ECE7 !important;
        border: 1px solid #A2D9CE !important;
        color: #000;
    }

    .modality-select{
        font-size: 13.4px;
        cursor: pointer;
    }

    .modality-select:hover{
        background-color: #EBF5FB !important;
    }

    .modality-selected{
        font-size: 13.4px;
        cursor: pointer;
        background-color: #E8F8F5 !important;
        border: 1px solid #A2D9CE !important;
        color: #0B5345;
        font-weight: bold;
    }
</style>