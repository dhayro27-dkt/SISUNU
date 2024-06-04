<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Estadística / {{ type === 'apllicants' ? 'Postulantes' : 'Ingresantes' }}</strong></h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="mb-3 col-md-4">
                                <label for="state" class="form-label">Proceso de Admisión</label>
                                <select class="form-select" v-model="applicant.process_id" @change="getConvocatories()">
                                    <option value="">ELIGE</option>
                                    <option v-for="(p, i) in processes" :value="p.id" :key="i">{{ p.name }}</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label for="state" class="form-label">Convocatoria de Admisión</label>
                                <select class="form-select" v-model="applicant.convocatory_id" @change="getConvocatoryModalities()">
                                    <option value="0">ELIGE</option>
                                    <option v-for="(c, i) in convocatories" :value="c.id" :key="i">{{ c.name }}</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label for="state" class="form-label">Modalidades de Admisión</label>
                                <select class="form-select" v-model="applicant.convocatory_modality_id" @change="getReportsModalities()">
                                    <option value="0">ELIGE</option>
                                    <option v-for="(cm, i) in convocatory_modalities" :value="cm.id" :key="i">{{ cm.modality_name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" v-if="applicant.process_id">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover">
                                <tbody>
                                    <tr v-for="(r, i) in reports" :key="i">
                                        <td>
                                            <a :href="r.url" target="_blank">
                                                <div class="d-flex justify-content-between">
                                                    <div>{{ r.name }}</div>
                                                    <div><i class="fa fa-file-excel fa-2x" style="color: #17A589;"></i></div>
                                                </div>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
    name: "StatisticsAEComponent",
    props: {
        type: String
    },
    setup(props) {
        const reports = ref([]);

        const processes = ref([]);
        const convocatories = ref([]);
        const convocatory_modalities = ref([]);
        const applicants = ref([]);
        const applicant = ref({
            process_id: "",
            convocatory_id: 0,
            convocatory_modality_id: 0,
        });
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

        onMounted(() => {
            getProcesses();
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

        const getReports = (id, i = 0) => {
            let typePE = props.type === 'applicants' ? 'postulantes' : 'ingresantes';
            let url = '/statistics/' + props.type + '/' + id + '/convocatories/modalities';

            if(i == 1) url = url.replace('convocatories/modalities', 'processes');
            else if(i == 2) url = url.replace('convocatories/modalities', 'convocatories');

            let dataReports = [
                {name: 'Total de ' + typePE + ' por sexo', url: url + '/for-sex'},
                {name: 'Total de ' + typePE + ' por edad', url: url + '/for-age'},
                {name: 'Total de ' + typePE + ' por país del colegio', url: url + '/for-country'},
                {name: 'Total de ' + typePE + ' por tipos de colegios', url: url + '/for-school-types'}
            ];

            reports.value = dataReports;
        }

        const getProcesses = () => {
            processes.value = [];
            convocatories.value = [];
            convocatory_modalities.value = [];
            applicant.value.process_id = "";
            applicant.value.convocatory_id = 0;
            applicant.value.convocatory_modality_id = 0;
            axios.get("/opening/processes/getAllDataForSelect")
                .then((response) => {
                    processes.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getConvocatories = () => {
            convocatories.value = [];
            convocatory_modalities.value = [];
            applicant.value.convocatory_id = 0;
            applicant.value.convocatory_modality_id = 0;
            reports.value = [];
            axios.post("/opening/convocatories/getDataEnableForProcess", {process_id: applicant.value.process_id})
                .then((response) => {
                    convocatories.value = response.data;
                    if(parseInt(applicant.value.process_id)) getReports(applicant.value.process_id, 1);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getConvocatoryModalities = () => {
            convocatory_modalities.value = [];
            applicant.value.convocatory_modality_id = 0;
            reports.value = [];
            axios.post("/opening/convocatories/modalities/alldataenableforconvocatory", {convocatory_id: applicant.value.convocatory_id})
                .then((response) => {
                    convocatory_modalities.value = response.data;
                    if(parseInt(applicant.value.convocatory_id)) getReports(applicant.value.convocatory_id, 2);
                    else getReports(applicant.value.process_id, 1);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getReportsModalities = () => {
            if(parseInt(applicant.value.convocatory_modality_id)) getReports(applicant.value.convocatory_modality_id);
            else getReports(applicant.value.convocatory_id, 2);
        }

        const store = () => {
            let data = {
                process_id: applicant.value.process_id,
                convocatory_id: applicant.value.convocatory_id,
                convocatory_modality_id: applicant.value.convocatory_modality_id,
                document_type: applicant.value.document_type,
                document_number: applicant.value.document_number,
            };

            const loader = loading(false, formContainer.value);
            axios.post("/historical/applicants/reports", data)
                .then((response) => {
                    loader.hide();
                    thisModal.hide();

                    const downloadLink = document.createElement('a');
                    downloadLink.href = response.data.url;
                    downloadLink.target = '_blank';
                    downloadLink.style.display = 'none';
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);
                    // window.location.href = url;
                    // window.open(url, "_blank");
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        return {
            processes,
            convocatories,
            convocatory_modalities,
            applicants,
            applicant,
            searchData,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            reports,
            getConvocatories,
            getConvocatoryModalities,
            getReportsModalities,
            notyfError,
            store,
        };
    },
};
</script>
