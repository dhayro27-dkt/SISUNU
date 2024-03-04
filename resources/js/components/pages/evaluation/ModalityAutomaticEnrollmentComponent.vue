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
                    <!-- <div class="col-md-12 mb-3">
                        <p>Ingrese la Modalidad de Admisión y el Lugar de Examen para realizar la inscripción automática de todos los postulantes que no ocuparon una vacante</p>
                    </div>
                    <div class="mb-3 col-md-4">
                        <label for="modality_id" class="form-label">Modalidad de admisión</label>
                        <select class="form-select" :class="{ 'is-invalid': errors.modality_id }" name="modality_id" id="modality_id" v-model="enrollment.modality_id" @change="getPaymentTypePlaces()">
                            <option v-for="(m, i) in modalities" :value="i" :key="i">{{ m.name }}</option>
                        </select>
                        <span class="invalid-feedback">{{ errors.modality_id }}</span>
                    </div>
                    <div class="mb-3 col-md-4">
                        <label for="payment_type_id" class="form-label">Tipo de pago</label>
                        <select class="form-select" :class="{ 'is-invalid': errors.payment_type_id }" name="payment_type_id" id="payment_type_id" v-model="enrollment.payment_type_id">
                            <option v-for="(pt, i) in payment_types" :value="pt.pt_id" :key="i">{{ pt.name }}</option>
                        </select>
                        <span class="invalid-feedback">{{ errors.payment_type_id }}</span>
                    </div>
                    <div class="mb-3 col-md-4">
                        <label for="place_id" class="form-label">Lugar de examen</label>
                        <select class="form-select" :class="{ 'is-invalid': errors.cmp_id }" name="cmp_id" id="cmp_id" v-model="enrollment.cmp_id" @change="getConvocatoryModalityId()">
                            <option v-for="(p, i) in places" :value="p.cmp_id" :key="i">{{ p.name }}</option>
                        </select>
                        <span class="invalid-feedback">{{ errors.cmp_id }}</span>
                    </div> -->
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
    },
    setup(props) {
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
            axios.get("/evaluations/modalities/"+props.convocatory_modality_id+"/automatic-enrollment")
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
            axios.post("/evaluations/modalities/automatic-enrollment", {convocatory_modality_id: props.convocatory_modality_id})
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
