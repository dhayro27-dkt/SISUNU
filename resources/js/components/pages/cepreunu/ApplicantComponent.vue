<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto" v-if="convocatory">
                <h3><strong>{{ convocatory.process.name + '- ' + convocatory.name + ' /' }} Cepreunu / Postulantes</strong></h3>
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
                                <div class="card-actions d-flex justify-content-between align-items-center" v-if="userPermissions.includes('search_postulants')">
                                    <div data-bs-toggle="popover" data-bs-content="Descargar formato Excel" data-bs-placement="top" class="d-inline-block me-5" v-if="convocatory">
                                        <a :href="'/reports/cepreunu/'+convocatory.id+'/eligible'" target="_blank">
                                            <i class="fa fa-file-pdf" style="color: #F23623; font-size: 33px;"></i>
                                        </a>
                                    </div>
                                    <div class="d-inline-block me-3">
                                        <select name="exam_place" id="exam_place" v-model="convocatory_index" class="form-select" @change="changeConvocatory()">
                                            <option v-for="(c, i) in convocatories" :value="i" :key="i">{{ c.process.name }} - {{ c.name }}</option>
                                        </select>
                                    </div>
                                    <div class="input-group" v-if="userPermissions.includes('search_postulants')">
                                        <input type="text" class="form-control" placeholder="Buscar por Doc. Ident. o Nombres completos" v-model="searchData" @keyup.enter="search()">
                                        <button class="btn btn-primary" type="button" @click="search(1)">BUSCAR</button>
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
                                        <th>FOTO</th>
                                        <th>DOC. IDENT.</th>
                                        <th>NOMBRE COMPLETO</th>
                                        <th>CONTACTO</th>
                                        <th>MODALIDAD</th>
                                        <th>CARRERA PROFESIONAL</th>
                                        <th>LUGAR DE EXAMEN</th>
                                        <th>ESTADO</th>
                                        <!-- <th colspan="3">OPERACIÓN</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="align-middle" v-for="(e, i) in enrollments" :key="i">
                                        <td>
                                            <img :src="e.photo_src" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td class="text-center">{{ e.identification_document }}</td>
                                        <td>{{ e.fullname }}</td>
                                        <td>{{ e.contact }}</td>
                                        <td>{{ e.modality }}</td>
                                        <td>{{ e.career }}</td>
                                        <td class="text-center">{{ e.exam_place }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success" v-if="e.state">ACTIVO</span>
                                            <span class="badge bg-danger" v-else>NO ACTIVO</span>
                                        </td>
                                        <!-- <td class="table-action text-center">
                                            <a :href="'/enrollments/postulants/' + e.id + '/view'">
                                                <vue-feather type="eye"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action text-center" v-if="e.convocatory_state && (userPermissions.includes('update_postulants') || userPermissions.includes('view_deposits_postulants') || userPermissions.includes('update_careers_postulants') || userPermissions.includes('update_enrollments_postulants'))">
                                            <a :href="'/enrollments/postulants/' + e.id + '/edit'">
                                                <vue-feather type="edit-2"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action text-center" v-if="userPermissions.includes('delete_enrollments_postulants') && e.convocatory_state">
                                            <a href="#" @click.prevent="deleteEnrollment(e.id)">
                                                <vue-feather type="trash-2"></vue-feather>
                                            </a>
                                        </td> -->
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
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "ApplicantComponent",
    setup() {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const convocatory = ref(null);

        const enrollments = ref([]);
        const convocatories = ref([]);
        const tableContainer = ref(null);
        const convocatory_index = ref(null);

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
        const verifyEnrollmentModal = ref(null);
        const formContainer = ref(null);

        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getConvocatories();
            thisModal = new Modal(verifyEnrollmentModal.value);
        });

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

        const getConvocatories = () => {
            axios.get("/cepreunu/convocatories")
                .then((response) => {
                    convocatories.value = response.data.convocatories;
                    if(convocatories.value.length){
                        convocatory_index.value = 0;
                        convocatory.value = convocatories.value[0];
                        getData();
                    }
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const changeConvocatory = () => {
            convocatory.value = convocatories.value[convocatory_index.value];
            getData();
        };
        
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/cepreunu/applicants/" + convocatory.value.id + "/getAllData?page=" + pagination.value.current_page)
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

        const search = (page = 0) => {
            if(page) pagination.value.current_page = null;
            const loader = loading(false, tableContainer.value);
            axios.post("/cepreunu/applicants/searchdata?page=" + pagination.value.current_page,
                        {convocatory_id: convocatory.value.id, search: searchData.value}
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
                title: "Seguro que desea eliminar la inscripción N° " + enrollment_id + "?",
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
            convocatories,
            convocatory,
            convocatory_index,
            search_exam_place_id,
            pagination,
            searchData,
            changeConvocatory,
            tableContainer,
            verifyEnrollmentModal,
            formContainer,
            handleClick,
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