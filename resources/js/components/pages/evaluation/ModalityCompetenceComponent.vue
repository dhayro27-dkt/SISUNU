<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Evaluar competencias</h5>
            </div>
            <div class="card-body pt-0">
                <div class="row" v-if="reports">
                    <div class="col-md-12 mb-3">
                        <div data-bs-toggle="popover" data-bs-content="Descargar formato Excel" data-bs-placement="top" class="d-inline-block me-2">
                            <a :href="'/reports/statistics/' + convocatory_modality_id + '/competences'" class="d-flex align-items-center download">
                                <i class="fa fa-file-excel me-3" style="color: #17A589; font-size: 33px;"></i> 
                                <span class="download-competence">Descargar</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-sm">
                            <thead>
                                <tr class="text-center table-secondary">
                                    <th colspan="3">COMPETENCIAS</th>
                                </tr>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Denominación</th>
                                    <th>Cursos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(competence, i) in competences" :key="i">
                                    <td style="text-align: justify"> {{ competence.name }} </td>
                                    <td style="text-align: justify"> {{ competence.denomination }} </td>
                                    <td class="text-start">
                                        <li v-for="(c, j) in competence.courses" :key="j">{{ c.abbreviation }}</li>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="" v-if="reports">
                    <p class="text-end">
                        <button class="btn btn-danger">ELiminar evaluación</button>
                    </p>
                    <!-- <table class="table table-borderless my-0">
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
                                <td class="text-end">
                                    <button class="btn btn-danger" @click="destroy()">Eliminar Evaluación</button>
                                </td>
                            </tr>
                        </tbody>
                    </table> -->
                </div>
                <div class="row" v-else>
                    <div class="col-md-12 text-end">
                        <button class="btn btn-primary mb-3" @click="store()">
                            <i class="fas fa-edit"></i>
                            Evaluar
                        </button>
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

export default {
    name: "ModalityCompetenceComponent",
    props: {
        convocatory_modality_id: Number,
        competence_model_id: Number,
    },
    setup(props) {
        const competences = ref([]);
        const modalities = ref([]);
        const places = ref([]);
        const payment_types = ref([]);
        const enrollment = ref({
            modality_id: null,
            cm_id: null,
            cmp_id: null,
            pt_id: null,
        });
        const errors = ref([]);
        const reports = ref([]);
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

        onMounted(() => {
            getDataCompetences();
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

        const getDataCompetences = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/competence-models/"+props.competence_model_id+"/competences/alldata")
                .then((response) => {
                    competences.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/evaluations/modalities/"+props.convocatory_modality_id+"/competences")
                .then((response) => {
                    reports.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const store = () => {
            const loader = loading(false, formContainer.value);
            axios.post("/evaluations/modalities/competences", {convocatory_modality_id: props.convocatory_modality_id})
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
                    axios.delete("/evaluations/modalities/" + props.convocatory_modality_id + "/delete")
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
            competences,
            enrollment,
            places,
            payment_types,
            modalities,
            reports,
            errors,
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
    .download-competence{
        color: #17A589;
    }

    .download{
        text-decoration: none;
    }

    .download:hover, .download-competence:hover{
        opacity: .8;
    }
</style>
