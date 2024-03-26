<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>{{ convocatory.process.name + '- ' + convocatory.name + ' /' }} Cepreunu / Postulantes</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-hover table-sm" style="width:100%">
                                <thead>
                                    <tr class="text-center align-middle" style="vertical-align: middle;">
                                        <template  v-for="(h,i) in header" :key="i">
                                            <th rowspan="3" v-if="i === 0" style="width: 150px;">UNU</th>
                                            <th rowspan="3" v-if="i === 0" style="min-width: 500px;">CARRERA PROFESIONAL</th>
                                            <th :colspan="h.places.length + 1">
                                                {{ h.modality_name }}
                                            </th>
                                        </template>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <template v-for="(h, i) in header" :key="i">
                                            <th rowspan="2">VACANTES</th>
                                            <th :colspan="h.places.length">POSTULANTES</th>
                                        </template>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <template v-for="(h, i) in header" :key="i">
                                            <th v-for="(p,j) in h.places" :key="j">{{ p.place_name }}</th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <template v-for="(b, i) in body" :key="i">
                                        <tr v-for="(c, j) in b.careers" :key="j">
                                            <td :rowspan="b.careers.length" v-if="j === 0" class="text-center">{{ b.headquarter_name }}</td>
                                            <td class="text-start">{{ c.career_name }}</td>
                                            <template v-for="(m, k) in dataParticipants(c.modalities)" :key="k">
                                                <td>{{ m.vacancy_total }}</td>
                                                <td v-for="(p, w) in m.places" :key="w">{{ p.applicant_count }}</td>
                                            </template>
                                        </tr>
                                    </template>

                                    <tr v-if="body.length != 0" >
                                        <template v-for="(h, i) in header" :key="i">
                                            <th colspan="2" v-if="i == 0">TOTAL</th>
                                            <th>{{ total[h.convocatory_modality_id].vacancy }}</th>
                                            <th v-for="p in h.places" :key="p">
                                                {{ total[h.convocatory_modality_id].place[p.convocatory_modality_place_id] }}
                                            </th>
                                        </template>
                                    </tr>
                                    
                                    <tr v-if="body.length == 0" class="text-center">
                                        <td colspan="14">No se encontraron registros</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { usePermissions } from '../../modules/permissions';

export default {
    name: "CepreunuStatisticComponent",
    props: {
        convocatory: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const header = ref([]);
        const body = ref([]);
        const total = ref([]);

        const enrollments = ref([]);
        const exam_places = ref([]);
        const tableContainer = ref(null);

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
            getDataStatistics();
            getData(1);
            thisModal = new Modal(verifyEnrollmentModal.value);
        });

        const dataParticipants = (participants) => {
            let dataPart = header.value;
            let data = [];

            let dataPlace = {};
            participants.forEach(pa => {
                let plc = {};
                pa.places.forEach(p => {
                    plc[p.convocatory_modality_place_id] = {
                        applicant_count: p.applicant_count
                    };
                });

                dataPlace[pa.convocatory_modality_id] = {
                    convocatory_modality_id: pa.convocatory_modality_id,
                    modality_name: pa.modality_name,
                    vacancy_total: pa.vacancy_total,
                    places: plc,
                };
            });

            dataPart.forEach(dp => {
                
                let place = dataPlace[dp.convocatory_modality_id];
                
                let places = [];

                if(dp.convocatory_modality_id in dataPlace){
                    dp.places.forEach(p => {
                        if(p.convocatory_modality_place_id in place.places){
                            places.push({
                                applicant_count: place.places[p.convocatory_modality_place_id].applicant_count,
                            });
                        }else{
                            places.push({
                                applicant_count: 0,
                            });
                        }
                    });
                }else{
                    places.push({
                        applicant_count: 0,
                    });
                }

                data.push({
                    vacancy_total: place ? place.vacancy_total : 0,
                    modality_name: dp.modality_name,
                    places: places,
                });
            });

            return data;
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

        const getDataStatistics = () => {
            axios.get("/cepreunu/statistics/" + props.convocatory.id + "/getApplicants")
                .then((response) => {
                    header.value = response.data.header;
                    body.value = response.data.body;
                    total.value = response.data.total;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };
        
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/cepreunu/applicants/" + props.convocatory.id + "/getAllData?page=" + pagination.value.current_page)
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
                        {convocatory_id: props.convocatory.id, search: searchData.value}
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
            header,
            body,
            total,
            enrollments,
            enrollment,
            exam_places,
            search_exam_place_id,
            pagination,
            searchData,
            tableContainer,
            verifyEnrollmentModal,
            formContainer,
            dataParticipants,
            handleClick,
            getData,
            search,
            confirmEnrollment,
            confirmEnrollmentStore,
            deleteEnrollment,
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