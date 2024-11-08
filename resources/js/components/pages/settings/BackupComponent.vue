<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Copias de seguridad</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-12">
                <button class="btn btn-primary mb-3" @click="showModal()">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-header" v-if="diskCapacity">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center;">
                                <i class="fas fa-hdd" style="font-size: 24px; color: #2874a6; margin-right: 10px;"></i>
                                <span style="font-size: 14px; color: #1b4f72;">Capacidad de Disco</span>
                            </div>
                            <div style="text-align: right;">
                                <span style="color: #0b5345; font-size: 14px;">Espacio libre: </span>
                                <strong style="color: #0b5345;">{{ diskCapacity.free_space }}</strong>
                            </div>
                        </div>
                        <div class="progress" style="height: 20px; background-color: #f0f0f0; margin-top: 15px;">
                            <div class="progress-bar" 
                                :style="{ width: usedPercentage + '%', backgroundColor: progressBarColor }"
                                role="progressbar" 
                                :aria-valuenow="usedPercentage" 
                                aria-valuemin="0" 
                                aria-valuemax="100">
                                {{ usedPercentage }}% usado
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th>Nombre del Archivo</th>
                                        <th>Contenido</th>
                                        <th>Tamaño</th>
                                        <th>Fecha</th>
                                        <th colspan="2">Opciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(db, i) in dataBackups" :key="i">
                                        <td> {{ i + 1 }} </td>
                                        <td> {{ db.file_name }} </td>
                                        <td> {{ db.file_type }} </td>
                                        <td> {{ db.file_size }} </td>
                                        <td> {{ db.last_modified }} </td>
                                        <td class="table-action">
                                            <a :href="'/settings/backups/download/' + db.fullname" title="Descargar" target="_blank">
                                                <vue-feather type="download"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Eliminar" @click.prevent="destroy(db.fullname)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="dataBackups.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="getData()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="documentTypeIdModal" tabindex="-1" aria-labelledby="backupModalLabel" aria-hidden="true" ref="backupModal">
            <div class="modal-dialog modal-xs">
                <div class="modal-content">
                    <form @submit.prevent="store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="backupModalLabel">Nueva copia de seguridad</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="form-label" class="mb-3">Selecciona las opciones para realizar la copia de seguridad</label>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" value="" id="database" v-model="backupDB">
                                        <label class="form-check-label" for="database" style="cursor: pointer;">
                                            Base de datos
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="files" v-model="backupFile">
                                        <label class="form-check-label" for="files" style="cursor: pointer;">
                                            Archivos
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12" v-if="sizeDBFile">
                                    <p>El tamaño aproximado de la copia de seguridad es de <strong>{{ sizeDBFile }}</strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" v-if="sizeDBFile">Generar</button>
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

export default {
    name: "BackupComponent",
    setup() {
        const dataBackups = ref({});
        const pagination = ref({
            current_page: 1,
            last_page: null,
            path: null,
            from: null,
            to: null,
            total: null,
        });
        
        const query = ref("");
        const errors = ref({});
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const backupModal = ref(null);
        const backupSize = ref({});
        const diskCapacity = ref({});

        const backupDB = ref(false);
        const backupFile = ref(false);

        let thisModal = null;

        onMounted(() => {
            getData();
            getBackupSize();
            getDiskCapacity();
            thisModal = new Modal(backupModal.value);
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

        const showModal = () => {
            clear();
            thisModal.show();
        };

        const clear = () => {
            errors.value = {};
            backupDB.value = false;
            backupFile.value = false;
        };

        const sizeDBFile = computed(() => {
            if(backupDB.value && backupFile.value) return backupSize.value.dbFile_size;
            if(backupDB.value) return backupSize.value.db_size;
            if(backupFile.value) return backupSize.value.file_size;

            return null;
        });

        const usedPercentage = computed(() => {
            const total = diskCapacity.value.total_space_value;
            const free = diskCapacity.value.free_space_value;
            const used = total - free;
            return Math.round((used / total) * 100);
        });

        const progressBarColor = computed(() => {
            if (usedPercentage.value <= 50) {
                return '#28B463';  // Verde
            } else if (usedPercentage.value <= 75) {
                return '#F39C12';  // Amarillo
            } else if (usedPercentage.value <= 90) {
                return '#e67e22';  // Naranja
            } else {
                return '#E74C3C';  // Rojo
            }
        });

        const getBackupSize = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/settings/backups/size")
                .then((response) => {
                    backupSize.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getDiskCapacity = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/settings/backups/getDiskCapacity")
                .then((response) => {
                    diskCapacity.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/settings/backups/getAllData?page=" + pagination.value.current_page)
                .then((response) => {
                    dataBackups.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const updatePagination = (res) => {
            let data = {
                current_page: res.current_page,
                last_page: res.last_page,
                path: res.path,
                from: res.from,
                to: res.to,
                total: res.total,
            };

            pagination.value = data;
        };

        const store = () => {
            let backup = 0;
            
            if(backupDB.value && !backupFile.value) backup = 1;
            if(!backupDB.value && backupFile.value) backup = 2;

            const loader = loading(false, formContainer.value);
            axios.post("/settings/backups/store", {backup: backup})
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
                    getDiskCapacity();
                    clear();
                    notyfSuccess(response.data.message);
                    loader.hide();
                    thisModal.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const destroy = (fullname) => {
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
                    axios.post("/settings/backups/delete", {file_name: fullname})
                        .then((response) => {
                            clear();
                            getData();
                            getDiskCapacity();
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
            diskCapacity,
            usedPercentage,
            progressBarColor,
            sizeDBFile,
            backupDB,
            backupFile,
            dataBackups,
            pagination,
            query,
            errors,
            backupModal,
            thisModal,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            clear,
            getData,
            store,
            destroy,
        };
    },
};
</script>
