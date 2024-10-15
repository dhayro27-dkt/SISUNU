<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Pre Inscripciones</strong></h3>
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
                            <table class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th></th>
                                        <th>#</th>
                                        <th>FOTO</th>
                                        <th>DOC. IDENT.</th>
                                        <th>NOMBRE COMPLETO</th>
                                        <th>CONTACTO</th>
                                        <th>MODALIDAD</th>
                                        <th>CARRERA PROFESIONAL</th>
                                        <th>LUGAR DE EXAMEN</th>
                                        <th>USUARIO</th>
                                        <th colspan="2" v-if="userPermissions.includes('unlock_preenrollments_postulants') || userPermissions.includes('delete_preenrollments_postulants')">OPERACIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="align-middle" v-for="(e, i) in enrollments" :key="i" :class="{'table-warning': e.user}">
                                        <td class="text-center">
                                            <a :href="'/preenrollments/postulants/' + e.id + '/attend'" v-if="!e.user || e.user_id === e.user_auth">
                                                <vue-feather
                                                    type="check-circle"
                                                    style="color: #2471A3;"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td>{{ e.id }}</td>
                                        <td>
                                            <img :src="e.photo_src" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td class="text-center">{{ e.identification_document }}</td>
                                        <td>{{ e.fullname }}</td>
                                        <td>{{ e.contact }}</td>
                                        <td>{{ e.modality }}</td>
                                        <td :title="e.career">{{ e.career_abbreviation }}</td>
                                        <td class="text-center">{{ e.exam_place }}</td>
                                        <td class="text-center" :title="e.user.toUpperCase()">
                                            {{ e.user_abbreviation.toUpperCase() }}
                                        </td>
                                        <td v-if="userPermissions.includes('unlock_preenrollments_postulants') && e.user_id">
                                            <div class="table-action text-center">
                                                <a href="#" v-if="e.user_id" @click.prevent="unlockEnrollment(e)">
                                                    <vue-feather type="lock"></vue-feather>
                                                </a>
                                            </div>
                                        </td>
                                        <td :colspan="userPermissions.includes('unlock_preenrollments_postulants') && !e.user_id ? 2 : 1" v-if="userPermissions.includes('delete_preenrollments_postulants')">
                                            <div class="table-action text-center">
                                                <a href="#" @click.prevent="deleteEnrollment(e.id)">
                                                    <vue-feather type="trash-2"></vue-feather>
                                                </a>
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
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "PreEnrollmentPostulantComponent",
    props: {
        convocatory: Object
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

        const verifyEnrollmentModal = ref(null);
        const formContainer = ref(null);

        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getDataExamPlaces();
            getData();
        });

        const capitalizeWords = (text) => {
            return text.toLowerCase().replace(/(^|\s)\S/g, firstChar => firstChar.toUpperCase());
        }

        const unlockEnrollment = (e) => {
            Swal.fire({
                    title: "Seguro que desea liberar la inscripción?",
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
                        axios.post("/preenrollments/postulants/unlock-enrollment", {enrollment_id: e.id})
                        .then((response) => {
                            getData();
                            notyfSuccess(response.data.message);
                        })
                        .catch((error) => {
                            notyfError();
                        });
                    }
                });
            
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
                        axios.delete("/enrollments/forms/" + id + "/delete")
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

        const attendEnrollment = (e) => {
            if(e.user) return;
            
        };

        const attendEnrollmentStore = (e) => {
            const loader = loading(false, formContainer.value);
            axios.post("/preenrollments/postulants/confirm", {id: enrollment.value.id})
                .then((response) => {
                    notyfSuccess(response.data.message);
                    searchData === '' ? getData() : search()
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
            axios.get("/preenrollments/postulants/" + props.convocatory.id + "/getalldata?page=" + pagination.value.current_page)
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
            axios.post("/preenrollments/postulants/searchdata?page=" + pagination.value.current_page,
                        {convocatory_id: props.convocatory.id, data: searchData.value, exam_place_id: search_exam_place_id.value}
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

                    return axios.post(`/preenrollments/postulants/delete`, data)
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
            formContainer,
            fileEnrollmentGenerate,
            fileEnrollmentScaning,
            capitalizeWords,
            handleClick,
            unlockEnrollment,
            getData,
            search,
            attendEnrollment,
            attendEnrollmentStore,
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