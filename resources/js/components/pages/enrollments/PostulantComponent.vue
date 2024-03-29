<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Proceso {{ process.name }} / Inscripciones</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-6">
                                <h5 class="card-title mb-0">Postulantes</h5>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0">
                                <div class="card-actions d-flex justify-content-between align-items-center" v-if="userPermissions.includes('filter_enrollments_exam_place') || userPermissions.includes('search_postulants')">
                                    <div class="d-inline-block me-3" v-if="userPermissions.includes('filter_enrollments_exam_place')">
                                        <select name="exam_place" id="exam_place" v-model="search_exam_place_id" class="form-select" @change="search()">
                                            <option value="">ELIGE</option>
                                            <option v-for="(e,i) in exam_places" :value="e.id" :key="i">{{ e.name }}</option>
                                        </select>
                                    </div>
                                    <div class="input-group" v-if="userPermissions.includes('search_postulants')">
                                        <input type="text" class="form-control" placeholder="Buscar por Doc. Ident. o Nombres completos" v-model="searchData" @keyup.enter="search()">
                                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-hover" style="width:100%">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th class="text-center">FICHA</th>
                                        <th>#</th>
                                        <th>FOTO</th>
                                        <th>DOC. IDENT.</th>
                                        <th>NOMBRE COMPLETO</th>
                                        <th>CONTACTO</th>
                                        <th>CONVOCATORIA</th>
                                        <th>MODALIDAD</th>
                                        <th>CARRERA PROFESIONAL</th>
                                        <th>LUGAR DE EXAMEN</th>
                                        <th v-if="userPermissions.includes('user_registration_form_attention')">USUARIO DE ATENCIÓN</th>
                                        <th>ESTADO</th>
                                        <th>OPERACIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="align-middle" v-for="(e, i) in enrollments" :key="i">
                                        <td class="text-center" v-if="e.state === 2" style="cursor: pointer;" @click="confirmEnrollment(e)">
                                            <vue-feather
                                                type="check-circle"
                                                style="color: #2471A3;"
                                            ></vue-feather>
                                            <!-- <i class="fas fa-user-check" style="font-size: 20px;"></i> -->
                                        </td>
                                        <td class="text-center" title="Ficha de inscripción" v-else>
                                            <a href="#" @click.prevent="showEnrollmentForm(e)" v-if="e.scanning">
                                                <i class="fas fa-file-pdf fa-2x" style="color: #DE3C21;"></i>
                                            </a>
                                            <a :href="e.file_url" target="_blank" v-else>
                                                <i class="fas fa-file-pdf fa-2x" style="color: #DE3C21;"></i>
                                            </a>
                                        </td>
                                        <td>{{ e.id }}</td>
                                        <td>
                                            <img :src="e.photo_src" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td class="text-center">{{ e.identification_document }}</td>
                                        <td>{{ e.fullname }}</td>
                                        <td>{{ e.contact }}</td>
                                        <td>{{ e.convocatory }}</td>
                                        <td>{{ e.modality }}</td>
                                        <td>{{ e.career }}</td>
                                        <td class="text-center">{{ e.exam_place }}</td>
                                        <td class="text-center" v-if="userPermissions.includes('user_registration_form_attention')">
                                            {{ e.user.toUpperCase() }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success" v-if="e.state == 1">INSCRITO</span>
                                            <span class="badge bg-secondary" v-else-if="e.state == 2">PRE INSCRITO</span>
                                            <span class="badge bg-danger" v-else>RENUNCIÓ</span>
                                        </td>
                                        <td>
                                            <div class="d-flex" :class="e.classState">
                                                <div class="table-action text-center">
                                                    <a :href="'/enrollments/postulants/' + e.id + '/view'">
                                                        <vue-feather
                                                            type="eye"
                                                        ></vue-feather>
                                                    </a>
                                                </div>
                                                <div class="table-action text-center" v-if="e.state == 1 && e.registration_finished && (userPermissions.includes('update_postulants') || userPermissions.includes('view_deposits_postulants') || userPermissions.includes('update_careers_postulants') || userPermissions.includes('update_enrollments_postulants'))">
                                                    <a :href="'/enrollments/postulants/' + e.id + '/edit'">
                                                        <vue-feather
                                                            type="edit-2"
                                                        ></vue-feather>
                                                    </a>
                                                </div>
                                                <div class="table-action text-center" v-if="e.state == 2 && userPermissions.includes('delete_enrollments_postulants')">
                                                    <a href="#" @click.prevent="deleteEnrollment(e.id)">
                                                        <vue-feather
                                                            type="trash-2"
                                                        ></vue-feather>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="enrollments.length == 0" class="text-center">
                                        <td colspan="14">No se encontraron registros</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="searchData == '' || searchData == null ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="enrollmentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"  aria-labelledby="enrollmentModalLabel" aria-hidden="true" ref="verifyEnrollmentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="confirmEnrollmentStore()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="enrollmentModalLabel"><strong>PRE-INSCRIPCIÓN DEL POSTULANTE</strong></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Documento de Identidad: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.identification_document }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Nombre Completo: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.fullname }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Contacto: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.contact }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Año de egreso (I.E.): </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.graduation_year }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Postula por su: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.studied_university_value }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Modalidad de Admisión: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.modality }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Carrera Profesional: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.career }} </div>
                            </div>
                            <div class="mb-2 row">
                                <label class="col-sm-4 text-sm-end">
                                    <strong>Lugar de Examen: </strong>
                                </label>
                                <div class="col-sm-8"> {{ enrollment.exam_place }} </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Confirmar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="showEnrollmentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"  aria-labelledby="showEnrollmentEFModalLabel" aria-hidden="true" ref="showEnrollmentEFModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="showEnrollmentEFModalLabel"><strong>DOCUMENTOS DEL POSTULANTE</strong></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-borderless my-0">
                            <tbody>
                                <tr>
                                    <td>
                                        <a :href="fileEnrollmentGenerate" target="_blank">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-light rounded-2">
                                                        <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <strong></strong>
                                                    <div class="text-muted">Ficha de inscripción del postulante</div>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <a :href="fileEnrollmentScaning" target="_blank">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-light rounded-2">
                                                        <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <strong></strong>
                                                    <div class="text-muted">Documentos escaneados del postulante</div>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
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
import { usePermissions } from '../../modules/permissions';

export default {
    name: "EnrollmentPostulantComponent",
    props: {
        process: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const enrollments = ref([]);
        const exam_places = ref([]);
        const tableContainer = ref(null);

        const fileEnrollmentGenerate = ref(null);
        const fileEnrollmentScaning = ref(null);

        const enrollment = ref({});

        const searchData = ref(null);
        const search_exam_place_id = ref("");

        const $loading = useLoading();
        const pagination = ref({
            current_page: null,
            last_page: null,
            path: null,
            from: null,
            to: null,
            total: null,
        });

        let thisModal = null;
        let thisModalEF = null;
        const verifyEnrollmentModal = ref(null);
        const showEnrollmentEFModal = ref(null);
        const formContainer = ref(null);

        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getDataExamPlaces();
            getData();
            thisModal = new Modal(verifyEnrollmentModal.value);
            thisModalEF = new Modal(showEnrollmentEFModal.value);
        });

        const capitalizeWords = (text) => {
            return text.toLowerCase().replace(/(^|\s)\S/g, firstChar => firstChar.toUpperCase());
        }

        const showEnrollmentForm = (e) => {
            fileEnrollmentGenerate.value = e.file_url;
            fileEnrollmentScaning.value = e.file_url_scanning;
            thisModalEF.show();
        }

        const handleClick = (event, id) => {
            if (event.ctrlKey) {
                event.preventDefault(); // Previene el comportamiento predeterminado del clic en el enlace
                
                Swal.fire({
                    title: "Seguro que desea eliminar la ficha escaneada?",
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
                            .delete("/enrollments/forms/" + id + "/delete")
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
            }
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

        const confirmEnrollment = (e) => {
            enrollment.value = e;
            thisModal.show();
        };

        const confirmEnrollmentStore = (e) => {
            const loader = loading(false, formContainer.value);
            axios.post("/enrollments/postulants/confirm", {id: enrollment.value.id})
                .then((response) => {
                    notyfSuccess(response.data.message);
                    searchData === '' ? getData() : search()
                    thisModal.hide();
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        }

        const getDataExamPlaces = () => {
            axios.get("/opening/convocatories/getDataExamPlaces")
                .then((response) => {
                    exam_places.value = response.data.exam_places;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };
        
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/enrollments/postulants/" + props.process.id + "/getalldata?page=" + pagination.value.current_page)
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

        const search = () => {
            pagination.value.current_page = null;
            const loader = loading(false, tableContainer.value);
            axios.post("/enrollments/postulants/searchdata?page=" + pagination.value.current_page, 
                        {process_id: props.process.id, data: searchData.value, exam_place_id: search_exam_place_id.value}
                )
                .then((response) => {
                    enrollments.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const deleteEnrollment = (enrollment_id) => {
            Swal.fire({
                icon: "warning",
                title: "Seguro que desea eliminar la pre inscripción N° " + enrollment_id + "?",
                text: "Ingresa el motivo de la eliminación",
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                showLoaderOnConfirm: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#E74C3C",
                confirmButtonText: "Confirmar",
                reverseButtons: true,
                preConfirm: (reason) => {
                    
                    let data = {
                        reason: reason,
                        enrollment_id: enrollment_id,
                    }

                    return axios.post(`/enrollments/postulants/delete`, data)
                    .then(response => {
                        if (!response.data.ok) {
                            throw new Error(response.statusText)
                        }
                        return response.data;
                    })
                    .catch(error => {
                        if(error.response.status == 400){
                            Swal.showValidationMessage(
                            `Ingresa un motivo para continuar`);
                        }else{
                            Swal.showValidationMessage(
                            `Sucedió un error`);
                        }
                    })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                console.log("result: " + result);
                if (result.isConfirmed) {
                    getData();
                    Swal.fire({
                        icon: 'success',
                        title: 'Se eliminó correctamente.',
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            })
        }

        return {
            userPermissions,
            enrollments,
            enrollment,
            exam_places,
            search_exam_place_id,
            pagination,
            searchData,
            tableContainer,
            verifyEnrollmentModal,
            showEnrollmentEFModal,
            formContainer,
            fileEnrollmentGenerate,
            fileEnrollmentScaning,
            capitalizeWords,
            handleClick,
            showEnrollmentForm,
            getData,
            search,
            confirmEnrollment,
            confirmEnrollmentStore,
            deleteEnrollment
        };
    },
};
</script>
<style>
    .blue-table > thead > tr > th{
        color: #000;
        background-color: #AED6F1 !important;
        border: 1px solid #85C1E9 !important;
    }

    .blue-table > tbody > tr > td{
        border: 1px solid #D6EAF8 !important;
    }

    .green-table > thead > tr > th{
        color: #000;
        background-color: #45B39D !important;
        border: 1px solid #138D75 !important;
    }

    .green-table > tbody > tr > td{
        border: 1px solid #A2D9CE !important;
    }
</style>