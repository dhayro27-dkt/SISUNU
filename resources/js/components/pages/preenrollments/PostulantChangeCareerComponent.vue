<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="tableContainer">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Carrera Profesional</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="mt-3 col-md-6">
                                <label class="form-label" for="headquarter_id">Sede o Filial</label>
                                <select class="form-select" v-model="data.headquarter_id" :class="{ 'is-invalid': errors.headquarter_id }" @change="getCareers(1)">
                                    <option v-for="(h, i) in headquarters" :key="i" :value="h.id">{{ h.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.headquarter_id">
                                    {{ errors.headquarter_id[0] }}
                                </div>
                            </div>
                            <div class="mt-3 col-md-6">
                                <label class="form-label" for="document_type_id">Carrera profesional</label>
                                <select class="form-select" v-model="data.convocatory_modality_vacancy_id" :class="{ 'is-invalid': errors.convocatory_modality_vacancy_id }">
                                    <option v-for="(c, i) in careers" :key="i" :value="c.id">{{ c.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.convocatory_modality_vacancy_id">
                                    {{ errors.convocatory_modality_vacancy_id[0] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" @click="updateCareer(2)">Modificar</button>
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
import Decimal from 'decimal.js';

export default {
    name: "PostulantChangeCareerComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number,
        convocatory_modality_id: Number,
    },
    setup(props) {
        const headquarters = ref([]);
        const careers = ref([]);

        const data = ref({
            id: null,
            headquarter_id: null,
            convocatory_modality_vacancy_id: null
        });

        const tableContainer = ref(null);

        const $loading = useLoading();
        const errors = ref({});

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            await getHeadquarters();
            await getData();
            loader.hide();
        });

        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "bars",
                color: "#4965F1",
                container: fullpage ? null : container,
                height: 50,
                width: 50,
                canCancel: false,
            });
        };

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

        const notyfError = (message = "Sucedió un error...") => {
            notyf.error({
                message: message,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getHeadquarters = async () => {
            await axios.get("/api/modality/vacancies/" + props.convocatory_modality_id + "/getalldata")
                .then((response) => {
                    headquarters.value = Object.values(response.data);
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getCareers = async (bool = 0) => {
            if(bool) data.value.convocatory_modality_vacancy_id = null;
            let h_id = data.value.headquarter_id;
            let headquarter = headquarters.value.find(h => h.id == h_id);
            careers.value = headquarter.careers;
        }

        const updateCareer = () => {
            let career = {
                enrollment_id: data.value.id,
                convocatory_modality_vacancy_id: data.value.convocatory_modality_vacancy_id
            };

            errors.value = [];

            const loader = loading(false, tableContainer.value);
            axios.post("/preenrollments/postulants/update-career", career)
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        }

        const getData = async () => {
            let bool = 0;
            await axios.get("/preenrollments/postulants/" + props.enrollment_id + "/show-career")
                .then((response) => {
                    data.value = response.data;
                    bool = 1;
                }).catch((error) => {
                    notyfError();
                });

            if(bool){
                await getCareers();
            }
        };

        return {
            data,
            headquarters,
            careers,
            errors,
            tableContainer,
            getCareers,
            updateCareer,
        };
    },
};
</script>
