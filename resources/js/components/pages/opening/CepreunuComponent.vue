<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong> {{ convocatory.process.name + '- ' + convocatory.name + ' /' }} CEPREUNU</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <div class="d-flex justify-content-between">
                    <div class="d-flex justify-content-between align-items-center" style="width: 200px">
                        <div data-bs-toggle="popover" data-bs-content="Descargar formato Excel" data-bs-placement="top" class="d-inline-block me-2">
                            <a :href="'/opening/cepreunu/'+convocatory.id+'/export-format'">
                                <i class="fa fa-file-excel" style="color: #17A589; font-size: 33px;"></i>
                            </a>
                        </div>
                        <button class="btn btn-primary" @click="showModal(0)">
                            <i class="fas fa-upload"></i>
                            Subir archivo
                        </button>
                    </div>
                    <button class="btn btn-secondary" @click="showModal(2)">
                        <i class="fas fa-image"></i>
                        Subir fotos
                    </button>
                </div>
            </div>

            <div class="col-7 col-md-6">
                <div class="input-group mb-3 d-flex justify-content-end">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por documento de identidad / nombres" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body" ref="tableContainer">
                        <div class="table table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr class="text-center">
                                        <th>#</th>
                                        <th style="text-align: justify">Foto</th>
                                        <th style="text-align: justify">Doc. Identidad</th>
                                        <th>Apellidos y Nombres</th>
                                        <th>Modalidad de admisión</th>
                                        <th>Carrera profesional</th>
                                        <th>Lugar de inscripción</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center"
                                        v-for="(enrollment, i) in enrollments"
                                        :key="i"
                                    >
                                        <td> {{ i + 1 }} </td>
                                        <td>  </td>
                                        <td style="text-align: justify"> {{ enrollment.person.document_type.abbreviation }} N° {{ enrollment.person.document_number }}</td>
                                        <td>{{ enrollment.person.first_surname }} {{ enrollment.person.second_surname }}, {{ enrollment.person.name }} </td>
                                        <td>{{ enrollment.convocatory_modality_place.convocatory_modality.modality.name }}</td>
                                        <td>{{ enrollment.convocatory_modality_vacancy.headquarter.name }} - {{ enrollment.convocatory_modality_vacancy.career.name }}</td>
                                        <td>{{ enrollment.convocatory_modality_place.place.name }}</td>
                                        <td class="table-action">

                                            <span aria-hidden="true">&nbsp;</span>
                                            <a
                                                href="#"
                                                title="Eliminar"
                                                @click.prevent="
                                                    destroy(enrollment.id)
                                                "
                                            >
                                                <vue-feather
                                                    type="trash"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="enrollments.length == 0">
                                        <td colspan="8" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="query === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUBIR ARCHIVOS EXCEL -->
        <div class="modal fade" id="enrollmentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="enrollmentModalLabel" aria-hidden="true" ref="enrollmentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form
                        @submit.prevent="
                            condition
                                ? update()
                                : store()
                        "
                        ref="formContainer"
                    >
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentModalLabel">Subir postulantes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label">Subir archivo</label>
                                    <input type="file" @change="fileChanged" class="form-control" id="file" :class="{ 'is-invalid': errors.file }" accept=".xlsx"/>
                                    <div class="invalid-feedback" v-if="errors.file">
                                        {{ errors.file[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                {{ condition ? "Modificar" : "Guardar" }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- SUBIR FOTOS -->
        <div class="modal fade" id="uploadPhotoIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="uploadPhotoModalLabel" aria-hidden="true" ref="uploadPhotoModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="uploadPhotos" ref="photosContainer">
                        <div class="modal-header bg-dark">
                            <h5 class="modal-title text-white" id="uploadPhotoModalLabel">Subir Fotos</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="clear"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <p>Las fotos deben estar con el número de documento de identidad del postulante.</p>
                                    <div class="alert alert-dismissible" :class="{'alert-success': upload_observation_count == 0, 'alert-warning': upload_observation_count > 0}" role="alert" v-if="upload_observation != null && upload_success != null">
                                        <button type="button" class="btn-close" @click.prevent="(() => {upload_success = null; upload_observation_count = null})"></button>
                                        <div class="alert-icon">
                                            <i class="far fa-fw fa-bell"></i>
                                        </div>
                                        <div class="alert-message">
                                            {{ upload_success }} fotos fueron subidos correctamente ys <span class="observation_photos" @click.prevent="downloadErrorsPhotosNotUploaded()"><strong>{{ upload_observation_count }} fotos tuvieron problemas</strong></span>
                                        </div>
                                    </div>
                                    <label for="file" class="form-label">Seleccionar imagenes</label>
                                    <input type="file" multiple class="form-control" id="file" :class="{ 'is-invalid': errors.file }" accept="image/png,image/jpeg" ref="uploadfiles"/>
                                    <div class="invalid-feedback" v-if="errors.file">
                                        {{ errors.file[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" @click="closeModalUploadPhotos()">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import moment from 'moment';
import { Popover } from "bootstrap";
// import DropzoneComponent from "../../partials/DropzoneComponent.vue";

export default {
    name: "CepreunuComponent",
    components: {
        // DropzoneComponent
    },
    props: {
        convocatory: Object
    },
    setup(props) {
        const paymentEntities = ref({});
        const accounts = ref({});
        const enrollments = ref({});
        const enrollment = ref({
            file: null,
            id: null,
            ruc: null,
            class_code: null,
            type_currency: null,
            date_process: null,
            enrollment_account: null,
            data_headboard: null,
            total_records: null,
            total_payments: null,
            total_deposits: null,
            total_arrears: null,
            data_totals: null,
            total_validated: null,
            percentage: null,
            pe_index: null,
            account_id: null,
            enrollment_details: null,
            indice: null,
        });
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
        const errors = ref({});
        const condition = ref(null);
        const formContainer = ref(null);
        const photosContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();

        const uploadPhotoModal = ref(null);

        const enrollmentModal = ref(null);
        const table_data = ref({});

        const uploadfiles = ref(null);
        const upload_success = ref(null);
        const upload_observation = ref(null);
        const upload_observation_count = ref(null);

        let thisModal = null;
        let thisDetailModal = null;
        let thisUploadPhotoModal = null;

        onMounted(() => {
            getData();
            new Popover(document.body, {
                selector: "[data-bs-toggle='popover']",
                trigger: 'focus hover',
            });
            thisModal = new Modal(enrollmentModal.value);
            thisUploadPhotoModal = new Modal(uploadPhotoModal.value);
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

        const closeModalUploadPhotos = () => {
            upload_success.value = null;
            upload_observation.value = null;
            upload_observation_count.value = null;
            thisUploadPhotoModal.hide();
        }

        const uploadPhotos = () => {
            const loader = loading(false, photosContainer.value);

            upload_success.value = null;
            upload_observation.value = null;
            upload_observation_count.value = null;

            let formData = new FormData();

            var files = uploadfiles.value.files;

            var totalfiles = files.length;
            for (var index = 0; index < totalfiles; index++) {
                formData.append("images[]", files[index]);
            }

            axios.post("/opening/photos/"+props.convocatory.id+"/store", formData, {headers: {"Content-Type": "multipart/form-data"}})
            .then(function (response) {
                upload_success.value = response.data.upload_count;
                upload_observation_count.value = response.data.observation_count;
                upload_observation.value = response.data.observation;
                downloadErrorsPhotosNotUploaded();
                loader.hide();
            })
            .catch(function (error) {
                console.log(error);
                loader.hide();
            });

        }

        const downloadErrorsPhotosNotUploaded = () => {
            const texto = upload_observation.value.map(item => `${item.file}: ${item.error}`).join('\n');
            console.log(upload_observation.value);
            const blob = new Blob([texto], { type: 'text/plain' });

            // Crear un enlace de descarga
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'observaciones-subida-fotos.txt';

            // Simular un clic en el enlace para iniciar la descarga
            a.click();

            // Liberar recursos después de la descarga
            window.URL.revokeObjectURL(url);
        };

        const showModal = (c, data = null, i = null, details = 0) => {
            clear();
            condition.value = c;
            if(details) thisDetailModal.show();

            if(c == 1){
                enrollment.value.id = data.id;
                enrollment.value.ruc = data.ruc;
                enrollment.value.indice = i;
            }else if(c == 2){
                thisUploadPhotoModal.show();
            }else thisModal.show();
        };

        const clear = () => {
            document.getElementById("file").value = null;
            condition.value = null;
            errors.value = {};
            enrollment.value.id = null;
            enrollment.value.ruc = null;
            enrollment.value.class_code = null;
            enrollment.value.type_currency = null;
            enrollment.value.date_process = null;
            enrollment.value.enrollment_account = null;
            enrollment.value.data_headboard = null;
            enrollment.value.total_records = null;
            enrollment.value.total_payments = null;
            enrollment.value.total_deposits = null;
            enrollment.value.total_arrears = null;
            enrollment.value.data_totals = null;
            enrollment.value.total_validated = null;
            enrollment.value.enrollment_details = null;
            enrollment.value.pe_index = null;
            enrollment.value.account_id = null;
            enrollment.value.file = null;
            enrollment.value.indice = null;
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        }

        const fileChanged = (e) => {
            enrollment.value.file = e.target.files[0];
            console.log(enrollment.value.file);
        };

        const getAccounts = () => {
            accounts.value = paymentEntities.value[enrollment.value.pe_index].accounts;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get(
                    "/opening/cepreunu/"+props.convocatory.id+"/getAllData?page=" +
                        pagination.value.current_page
                )
                .then((response) => {
                    enrollments.value = response.data.data;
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
            let data = {
                file: enrollment.value.file
            };

            const loader = loading(false, formContainer.value);
            axios
                .post("/opening/cepreunu/" + props.convocatory.id + "/store", data, {headers : {'content-type': 'multipart/form-data'}})
                .then((response) => {
                    pagination.value.current_page = 1;
                    getData();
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

        const update = () => {
            let data = enrollment.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/payments/payment-entities/" + data.id, data)
                .then((response) => {
                    getData();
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

        const search = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/payments/cepreunu/search", {description: searchData.value})
                .then((response) => {
                    enrollments.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const disable = (id, i, number) => {
            Swal.fire({
                title: '¿Seguro que desea inhabilitar? Mov. N°. ' + number,
                input: 'text',
                inputPlaceholder: 'Ingrese un motivo',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Inhabilitar",
                showLoaderOnConfirm: true,
                reverseButtons: true,
                preConfirm: (observation) => {
                    if (!observation) {
                        Swal.showValidationMessage(`Por favor ingrese un motivo`)
                    }
                    return { observation: observation }
                },
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    condition.value = 0;
                    let observation = result.value.observation;
                    const loader = loading(false, tableDetailContainer.value);
                    axios
                        .post("/payments/cepreunu/enrollment-details/"+id+"/disable", {state: 3, observation: observation})
                        .then((response) => {
                            let indice = enrollment.value.indice;
                            enrollment.value.enrollment_details[i].state = response.data.data.state;
                            enrollment.value.total_validated = response.data.data.total_validated;
                            enrollment.value.percentage = response.data.data.percentage;
                            enrollments.value[indice].percentage = response.data.data.percentage;
                            notyfSuccess(response.data.message);
                            loader.hide();
                            condition.value = 1;
                        })
                        .catch((error) => {
                            notyfError();
                            loader.hide();
                        });
                }
            })
        };

        const destroy = (id) => {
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
                    axios
                        .delete("/payments/cepreunu/" + id)
                        .then((response) => {
                            clear();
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
            table_data,
            accounts,
            paymentEntities,
            enrollments,
            enrollment,
            searchData,
            pagination,
            query,
            errors,
            thisUploadPhotoModal,
            uploadPhotoModal,
            enrollmentModal,
            thisModal,
            thisDetailModal,
            condition,
            formContainer,
            photosContainer,
            tableContainer,
            uploadfiles,
            upload_success,
            upload_observation_count,
            disable,
            dateFormat,
            getAccounts,
            fileChanged,
            uploadPhotos,
            notyfError,
            showModal,
            closeModalUploadPhotos,
            downloadErrorsPhotosNotUploaded,
            clear,
            getData,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>

<style scoped>
    .observation_photos{
        outline: none !important;
        text-decoration: none;
        padding: 2px 1px 0 !important;
    }

    .observation_photos:link {
        color: #A2D9CE;
        text-decoration: none;
    }

    .observation_photos:visited {
        color: #117864;
        text-decoration: none;
    }

    .observation_photos:focus {
        border-bottom: 1px solid;
    }

    .observation_photos:hover {
        border-bottom: 1px solid;
    }

    .observation_photos:active {
        background: #A2D9CE;
        color: #A2D9CE;
    }
</style>
