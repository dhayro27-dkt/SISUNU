<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Inscripción Automática</h5>
            </div>
            <div class="card-body pt-0">
                <div class="" v-if="reports">
                    <p>La inscripción automática de todos los postulantes que no lograron ocupar una vacante se realizó con éxito!</p>
                    <p><strong>Total: {{ reports }} Postulantes </strong></p>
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
                    <div class="col-md-12">
                        <p>Seleccione la Modalidad de Admisión y el Lugar de Examen para realizar la inscripción automática de todos los postulantes que no ocuparon una vacante</p>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="modality_id">Modalidad</label>
                        <select class="form-select" v-model="data.modality_id" :class="{ 'is-invalid': errors.modality_id }" @change="getPaymentTypesAndPlaces(1)">
                            <option v-for="(m, i) in modalities" :key="i" :value="m.m_id">{{ m.name }}</option>
                        </select>
                        <div class="invalid-feedback" v-if="errors.modality_id">
                            {{ errors.modality_id[0] }}
                        </div>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="convocatory_modality_place_id">Lugar de Examen</label>
                        <select class="form-select" v-model="data.convocatory_modality_place_id" :class="{ 'is-invalid': errors.convocatory_modality_place_id }" @change="changeConvocatoryModality()">
                            <template v-for="(p, i) in places" :key="i">
                                <optgroup :label="'Lugar de Inscripción: ' + p.p_name">
                                    <option :value="p.cmp_id">{{ p.p_exam_name }}</option>
                                </optgroup>
                            </template>
                        </select>
                        <div class="invalid-feedback" v-if="errors.convocatory_modality_place_id">
                            {{ errors.convocatory_modality_place_id[0] }}
                        </div>
                    </div>
                    <div class="col-md-12 text-end">
                        <button class="btn btn-primary mb-3" @click="store()">
                            <i class="fas fa-edit"></i>
                            Aplicar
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
    name: "ExamEvaluationComponent",
    props: {
        convocatory_modality_id: Number,
        convocatory_id: Number,
    },
    setup(props) {
        const data = ref({
            modality_id: null,
            convocatory_modality_id: null,
            convocatory_modality_place_id: null,
            cm_id: props.convocatory_modality_id
        });
        const modalities = ref([]);
        const places = ref([]);

        const errors = ref([]);
        const reports = ref([]);
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            await getModalities();
            await getData();
            loader.hide();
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

        const getModalities = async () => {
            await axios.get("/opening/convocatories/" + props.convocatory_id + "/getmodalities-automatic-registration")
                .then((response) => {
                    modalities.value = Object.values(response.data);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getPaymentTypesAndPlaces = async (bool = 0) => {
            if(bool) {
                data.value.convocatory_modality_place_id = null;
            }

            let m_id = data.value.modality_id;
            let modality = modalities.value.find((m) => m.m_id === m_id);

            places.value = modality.places;
        }

        const changeConvocatoryModality = () => {
            let m_id = data.value.modality_id;
            let cmp_id = data.value.convocatory_modality_place_id;
            let modality = modalities.value.find((m) => m.m_id === m_id);
            let place = modality.places.find((p) => p.cmp_id === cmp_id);
            data.value.convocatory_modality_id = place.cm_id;
        }

        const getData = async () => {
            const loader = loading(false, tableContainer.value);
            await axios.get("/evaluations/modalities/"+props.convocatory_modality_id+"/automatic-enrollment")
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

            axios.post("/evaluations/modalities/automatic-enrollment", data.value)
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    notyfError(error.response.data.message);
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
            data,
            places,
            modalities,
            reports,
            errors,
            formContainer,
            tableContainer,
            getModalities,
            changeConvocatoryModality,
            getPaymentTypesAndPlaces,
            store,
            destroy,
        };
    },
};
</script>
