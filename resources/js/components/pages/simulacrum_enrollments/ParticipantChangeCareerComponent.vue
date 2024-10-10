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
                            <div class="mt-3 col-md-12">
                                <label class="form-label" for="document_type_id">Carrera profesional</label>
                                <select class="form-select" v-model="data.career_id" :class="{ 'is-invalid': errors.career_id }" id="document_type_id">
                                    <option v-for="(c, i) in careers" :key="i" :value="c.id">{{ c.name }}</option>
                                </select>
                                <div class="invalid-feedback" v-if="errors.career_id">
                                    {{ errors.career_id[0] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-primary" @click="updateCareer()">Modificar</button>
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
    name: "ParticipantChangeCareerComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number,
    },
    setup(props) {
        const careers = ref([]);

        const data = ref({});

        const tableContainer = ref(null);

        const $loading = useLoading();
        const errors = ref({});

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            await getCareers();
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

        const getCareers = async () => {
            await axios.get("/api/careers/" + props.convocatory.process_id + "/get-all-data-enabled")
                .then((response) => {
                    careers.value = response.data;
                }).catch((error) => {
                    notyfError();
                });
        }

        const updateCareer = () => {
            let career = {
                enrollment_id: data.value.id,
                career_id: data.value.career_id
            };

            const loader = loading(false, tableContainer.value);
            axios.post("/enrollments/participants/update-career", career)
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

        const getData = async () => {
            axios.get("/enrollments/participants/" + props.enrollment_id + "/show-career")
                .then((response) => {
                    data.value = response.data;
                }).catch((error) => {
                    notyfError();
                });
        }

        return {
            data,
            careers,
            errors,
            tableContainer,
            updateCareer,
        };
    },
};
</script>
