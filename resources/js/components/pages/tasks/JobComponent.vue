<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Tareas pendientes</strong></h3>
            </div>
        </div>

        <!-- <div class="row">
            <div class="col-5 col-md-12">
                <button class="btn btn-primary mb-3" @click="store()">
                     <i class="fas fa-play-circle"></i>
                     Ejecutar
                </button>
            </div>
        </div> -->

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>Tarea</th>
                                        <!-- <th>Carga útil</th> -->
                                        <th>Intentos</th>
                                        <th>Reservado en</th>
                                        <th>Disponible en</th>
                                        <th>Creado en</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(db, i) in dataJobs" :key="i">
                                        <td> {{ i + 1 }} </td>
                                        <td> {{ db.data_payload.job }} </td>
                                        <!-- <td> {{ db.payload }} </td> -->
                                        <td> {{ db.attempts }} </td>
                                        <td> {{ db.reserved_at }} </td>
                                        <td> {{ db.available_at }} </td>
                                        <td> {{ db.created_at }} </td>
                                    </tr>
                                    <tr v-if="dataJobs.length == 0">
                                        <td colspan="6" class="text-center">No se encontró ningún registro...</td>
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

export default {
    name: "JobComponent",
    setup() {
        const dataJobs = ref({});
        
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
            axios.get("/jobs/getAllData")
                .then((response) => {
                    dataJobs.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const store = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/jobs/store")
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

        return {
            dataJobs,
            tableContainer,
            store,
        };
    },
};
</script>
