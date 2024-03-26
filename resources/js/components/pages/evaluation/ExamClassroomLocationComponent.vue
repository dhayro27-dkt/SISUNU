<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header pb-0">
                <h5 class="card-title mb-0">Ubicación de aula</h5>
            </div>
            <div class="card-body">
                <div class="" v-if="reports">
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
                            <tr v-if="state">
                                <td class="text-end">
                                    <button class="btn btn-danger" @click="destroy()">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else-if="state">
                    <form @submit.prevent="store()">
                        <div class="row">
                            <div class="col-md-12">
                                <p>Ingresa los datos solicitados para generar la ubicación de aula de los postulantes de este examen.</p>
                                <p><strong>Nota:</strong> El <strong>N° AULA</strong> se define por un rango de números de aulas separados por un guión. Ejemplo: <strong>1-6</strong>.</p>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center" style="background-color: #D6EAF8;">
                                                <th width="23%">N° PABELLÓN</th>
                                                <th width="23%">N° PISO</th>
                                                <th width="23%">N° AULA</th>
                                                <th width="23%">N° CARPETA</th>
                                                <th colspan="2"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in classroom_locations" :key="index">
                                                <td>
                                                    <input type="text" class="form-control text-center" v-model="item.pavilion" id="pavilion"/>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-center" v-model="item.floor" id="floor"/>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-center" v-model="item.classroom" id="classroom"/>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-center" v-model="item.desk" id="desk"/>
                                                </td>
                                                <td class="d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger" @click.prevent="removeRow(index)" :disabled="index === 0">
                                                        <i class="fas fa-times-circle"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-success" @click.prevent="addRow()">
                                                        <i class="fas fa-circle-plus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-end">
                                    <button class="btn btn-primary mb-3" type="submit">
                                        <i class="fas fa-save"></i>
                                        GENERAR
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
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
        name: "ExamClassroomLocationComponent",
        props: {
            exam_id: Number,
            state: Number
        },
        setup(props) {
            const reports = ref([]);
            const classroom_locations = ref([
                {
                    pavilion: null,
                    floor: null,
                    classroom: null,
                    desk: null,
                }
            ]);
            const query = ref("");
            const errors = ref({});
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

            const notyfError = (text = "Sucedió un error...") => {
                notyf.error({
                    message: text,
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

            const addRow = () => {
                classroom_locations.value.push({
                    pavilion: null,
                    floor: null,
                    classroom: null,
                    desk: null,
                });
            }

            const removeRow = (index) => {
                classroom_locations.value.splice(index, 1);
            }

            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios.get("/classroom_locations/" + props.exam_id)
                    .then((response) => {
                        reports.value = response.data.reports;
                        loader.hide();
                    }).catch((error) => {
                        notyfError();
                        loader.hide();
                    });
            };

            const store = () => {
                let data = {
                    exam_id: props.exam_id,
                    classroom_locations: classroom_locations.value
                };

                const loader = loading(false, formContainer.value);

                axios.post("/classroom_locations", data)
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
            };

            const destroy = () => {
                Swal.fire({
                    title: "Seguro que desea eliminar?",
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
                        axios.delete("/classroom_locations/" + props.exam_id)
                        .then(response => {
                            getData();
                            notyfSuccess(response.data.message);
                            loader.hide();
                        }).catch(e => {
                            notyfError();
                            loader.hide();
                        })
                    }
                });
            };

            return {
                classroom_locations,
                reports,
                query,
                errors,
                formContainer,
                tableContainer,
                addRow,
                removeRow,
                notyfError,
                getData,
                store,
                destroy,
            };
        },
    };
</script>


