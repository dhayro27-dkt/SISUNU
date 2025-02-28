<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Histórico / Ingresantes</strong></h3>
            </div>
        </div>
        <form @submit.prevent="getEntering(1)">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="mb-3 col-md-4">
                                    <label for="state" class="form-label">Proceso de Admisión</label>
                                    <select class="form-select" v-model="incomingStudent.process_id" @change="getConvocatories()">
                                        <option value="">ELIGE</option>
                                        <option v-for="(p, i) in processes" :value="p.id" :key="i">{{ p.name }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="state" class="form-label">Convocatoria de Admisión</label>
                                    <select class="form-select" v-model="incomingStudent.convocatory_id" @change="getConvocatoryModalities()">
                                        <option value="">ELIGE</option>
                                        <option v-for="(c, i) in convocatories" :value="c.id" :key="i">{{ c.name }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="state" class="form-label">Modalidades de Admisión</label>
                                    <select class="form-select" v-model="incomingStudent.convocatory_modality_id">
                                        <option value="">ELIGE</option>
                                        <option v-for="(cm, i) in convocatory_modalities" :value="cm.id" :key="i">{{ cm.modality_name }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label for="document_number" class="form-label">Número de Documento de Identidad</label>
                                    <input type="text" v-model="incomingStudent.document_number" class="form-control" id="document_number"/>
                                </div>
                                <div class="mb-3 col-md-8">
                                    <label for="fullname" class="form-label">Apellidos Y Nombres</label>
                                    <input type="text" v-model="incomingStudent.fullname" class="form-control" id="fullname"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-5 col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center" style="cursor: pointer;" @click="showModal()" v-if="incomingStudent.process_id">
                                <div class="me-2">
                                    <i class="fa fa-file-excel" style="color: #17A589; font-size: 33px;"></i>
                                </div>
                                <div>
                                    Descargar
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center" style="cursor: pointer;" @click="showModalPhotos()" v-if="incomingStudent.process_id">
                                <div class="me-2">
                                    <i class="fa fa-image" style="color: #E74C3C; font-size: 33px;"></i>
                                </div>
                                <div>
                                    Descargar
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-7 col-md-6">
                    <div class="input-group mb-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary mb-3">
                            <i class="fas fa-search"></i>
                            Buscar
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th>Foto</th>
                                        <th>Documento Identidad</th>
                                        <th style="text-align: justify">Nombres completos</th>
                                        <th>Celular</th>
                                        <th>Telefono</th>
                                        <th>Correo</th>
                                        <!-- <th>Acciones</th> -->
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(a, i) in incomingStudents" :key="i">
                                        <td> 
                                            <img :src="a.photo_url" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td> {{ a.document_type.abbreviation }} N° {{ a.document_number }}</td>
                                        <td style="text-align: justify"> {{ a.first_surname }} {{ a.second_surname }}, {{ a.name }}</td>
                                        <td> {{ a.postulant.cellphone }} </td>
                                        <td> {{ a.postulant.phone }} </td>
                                        <td  style="text-align: justify"> {{ a.postulant.email }}</td>
                                        <!-- <td class="table-action">
                                            <a href="#" title="Ver mas..." @click.prevent="showModal(1, a, i)">
                                                <vue-feather type="eye"></vue-feather>
                                            </a>
                                        </td> -->
                                    </tr>
                                    <tr v-if="incomingStudents.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate= getEntering()
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="enrollmentsIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="incomingStudentModalLabel" aria-hidden="true" ref="incomingStudentModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form @submit.prevent="store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="incomingStudentModalLabel">Descargar Ingresantes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-3 text-center">
                                    <label for="" style="color: #CB4335;">Seleccione los campos que desea descargar</label>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12" style="cursor: pointer;" @click="selectAllData()">
                                        <input type="checkbox" :checked="selectAll" readonly class="me-3"> <span style="color: #1B4F72;">SELECCIONAR TODOS LOS CAMPOS</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-4 col-lg-6 mt-1" v-for="(d, i) in dataExport" :key="i" style="cursor: pointer;" @click="changeSelected(i)">
                                        <input type="checkbox" :checked="d.selected" readonly class="me-3"> {{ d.description }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                Descargar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="photosIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="photosModalLabel" aria-hidden="true" ref="photosModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="downloadPhotos()" ref="formContainerPhoto">
                        <div class="modal-header">
                            <h5 class="modal-title" id="photosModalLabel">Descargar fotos de los ingresantes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <div style="background-color: #E8F6F3; color: #000; padding: 3px; border-radius: 3px; border-bottom: 3px solid #A2D9CE;">[NUM_DOC_IDENT]</div>
                                    <div>Es la variable que será reemplazada por el <strong>Número de Documento de Identidad</strong> del ingresante.</div>
                                </div>
                                <div class="col-md-12">
                                    <label class="mb-2" for="formatNamePhoto" style="font-weight: bold;">Modifica el formato del nombre de la foto:</label>
                                    <div class="input-group mb-3">
                                        <input type="text" v-model="formatPhotoName" class="form-control" id="formatNamePhoto" aria-describedby="format_name_photo">
                                        <span class="input-group-text" id="format_name_photo">.jpg</span>
                                    </div>
                                    <!-- <input type="text" v-model="formatPhotoName" class="form-control" id="formatNamePhoto"/> -->
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                Descargar
                            </button>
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
    name: "IncomingStudentComponent",
    setup() {
        const processes = ref([]);
        const convocatories = ref([]);
        const convocatory_modalities = ref([]);
        const incomingStudents = ref([]);
        const incomingStudent = ref({
            process_id: "",
            convocatory_id: "",
            convocatory_modality_id: "",
            document_number: "",
            fullname: "",
        });
        const dataExport = ref({
            enrollment_id: {
                description: "CODIGO_INSCRIPCION",
                selected: false,
            },
            document_type: {
                description: "TIPO_DOCUMENTO",
                selected: false,
            },
            document_number: {
                description: "NUMERO_DOCUMENTO",
                selected: false,
            },
            only_one_lastname: {
                description: "TIENE_SOLO_UN_APELLIDO",
                selected: false
            },
            first_surname: {
                description: "PRIMER_APELLIDO",
                selected: false,
            },
            second_surname: {
                description: "SEGUNDO_APELLIDO",
                selected: false,
            },
            name: {
                description: "NOMBRES",
                selected: false,
            },
            cellphone: {
                description: "CELULAR",
                selected: false,
            },
            phone: {
                description: "TELEFONO",
                selected: false,
            },
            email: {
                description: "CORREO_ELECTRÓNICO",
                selected: false,
            },
            civil_status: {
                description: "ESTADO_CIVIL",
                selected: false,
            },
            married_name: {
                description: "APELLIDO_CASADA",
                selected: false
            },
            gender: {
                description: "SEXO",
                selected: false,
            },
            country_birth: {
                description: "PAIS_NACIMIENTO",
                selected: false,
            },
            nationality: {
                description: "NACIONALIDAD",
                selected: false,
            },
            ubigeo_birth: {
                description: "UBIGEO_NACIMIENTO",
                selected: false,
            },
            department_birth: {
                description: "DEPARTAMENTO_NACIMIENTO",
                selected: false,
            },
            province_birth: {
                description: "PROVINCIA_NACIMIENTO",
                selected: false,
            },
            district_birth: {
                description: "DISTRITO_NACIMIENTO",
                selected: false,
            },
            birthdate: {
                description: "FECHA_NACIMIENTO",
                selected: false,
            },
            disabling_condition: {
                description: "CONDICIÓN_DISCAPACIDAD",
                selected: false,
            },
            disability: {
                description: "DISCAPACIDAD",
                selected: false,
            },
            ubigeo_address: {
                description: "UBIGEO_DOMICILIO",
                selected: false,
            },
            department_address: {
                description: "DEPARTAMENTO_DOMICILIO",
                selected: false,
            },
            province_address: {
                description: "PROVINCIA_DOMICILIO",
                selected: false,
            },
            district_address: {
                description: "DISTRITO_DOMICILIO",
                selected: false,
            },
            address: {
                description: "DIRECCIÓN",
                selected: false,
            },
            graduation: {
                description: "AÑO_GRADUACIÓN",
                selected: false,
            },
            school_country: {
                description: "PAIS_COLEGIO",
                selected: false,
            },
            school_code: {
                description: "CODIGO_MODULAR_COLEGIO",
                selected: false,
            },
            school_name: {
                description: "NOMBRE_COLEGIO",
                selected: false,
            },
            school_type: {
                description: "TIPO_COLEGIO",
                selected: false,
            },
            school_ubigeo_code: {
                description: "CODIGO_UBIGEO_COLEGIO",
                selected: false,
            },
            school_department: {
                description: "DEPARTAMENTO_COLEGIO",
                selected: false,
            },
            school_province: {
                description: "PROVINCIA_COLEGIO",
                selected: false,
            },
            school_district: {
                description: "DISTRITO_COLEGIO",
                selected: false,
            },
            post_unu: {
                description: "VECES_POSTULÓ_UNU",
                selected: false,
            },
            post_others: {
                description: "VECES_POSTULÓ_OTRAS_UNIVERSIDADES",
                selected: false
            },
            mother_tongue: {
                description: "LENGUA_MATERNA",
                selected: false
            },
            ethnic_identity: {
                description: "IDENTIDAD_ETNICA",
                selected: false
            },
            native_language: {
                description: "LENGUA_NATIVA",
                selected: false
            },
            foreign_language: {
                description: "LENGUA_EXTRANJERA",
                selected: false
            },
            process: {
                description: "PROCESO_ADMISIÓN",
                selected: false,
            },
            convocatory: {
                description: "CONVOCATORIA",
                selected: false,
            },
            modality: {
                description: "MODALIDAD_ADMISIÓN",
                selected: false,
            },
            exam_place: {
                description: "LUGAR_EXAMEN",
                selected: false,
            },
            headquarter: {
                description: "SEDE_O_FILIAL",
                selected: false,
            },
            career: {
                description: "CARRERA_PROFESIONAL",
                selected: false,
            },
            payment_type: {
                description: "TIPO_PAGO",
                selected: false,
            },
            studied_university: {
                description: "ESTUDIÓ_CARRERAS_PROFESIONALES",
                selected: false
            },
            preparation: {
                description: "PREPARACIÓN",
                selected: false
            },
            university: {
                description: "UNIVERSIDAD",
                selected: false
            },
            university_type: {
                description: "TIPO_UNIVERSIDAD",
                selected: false
            },
            cycle: {
                description: "CICLO_ACADÉMICO",
                selected: false
            },
            admission_date: {
                description: "FECHA_EXAMEN",
                selected: false,
            },
            score: {
                description: "PUNTAJE",
                selected: false,
            },
            for_evaluation: {
                description: "ESTADO_EVALUACIÓN",
                selected: false,
            },
            for_regulation: {
                description: "ESTADO_REGLAMENTO",
                selected: false,
            },
            registration_date: {
                description: "FECHA_INSCRIPCIÓN",
                selected: false,
            },
            order_merit_general: {
                description: "ORDEN_MERITO_GENERAL",
                selected: false,
            },
            order_merit_career: {
                description: "ORDEN_MERITO_CARRERA",
                selected: false,
            },
            order_merit_area: {
                description: "ORDEN_MERITO_AREA",
                selected: false,
            },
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
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const formContainerPhoto = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const formatPhotoName = ref('[NUM_DOC_IDENT]');
        
        const incomingStudentModal = ref(null);
        const photosModal = ref(null);

        let thisModal = null;
        let thisPhotoModal = null;

        onMounted(() => {
            getProcesses();
            thisModal = new Modal(incomingStudentModal.value);
            thisPhotoModal = new Modal(photosModal.value);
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

        const notyfError = (msg = "Sucedió un error...") => {
            notyf.error({
                message: msg,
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
            thisModal.show();
        };

        const showModalPhotos = () => {
            formatPhotoName.value = '[NUM_DOC_IDENT]';
            thisPhotoModal.show();
        }

        const getProcesses = () => {
            processes.value = [];
            convocatories.value = [];
            convocatory_modalities.value = [];
            incomingStudent.value.process_id = "";
            incomingStudent.value.convocatory_id = "";
            incomingStudent.value.convocatory_modality_id = "";
            axios.get("/opening/processes/getAllDataForSelect")
                .then((response) => {
                    processes.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getConvocatories = () => {
            convocatories.value = [];
            convocatory_modalities.value = [];
            incomingStudent.value.convocatory_id = "";
            incomingStudent.value.convocatory_modality_id = "";
            axios.post("/opening/convocatories/getDataEnableForProcess", {process_id: incomingStudent.value.process_id})
                .then((response) => {
                    convocatories.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getConvocatoryModalities = () => {
            convocatory_modalities.value = [];
            incomingStudent.value.convocatory_modality_id = "";
            axios.post("/opening/convocatories/modalities/alldataenableforconvocatory", {convocatory_id: incomingStudent.value.convocatory_id})
                .then((response) => {
                    convocatory_modalities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const selectAll = computed(() => {
            let bool = true;
            for(let d in dataExport.value) {
                if(!dataExport.value[d].selected){
                    bool = false;
                    break;
                }
            }

            return bool;
        });

        const selectAllData = () => {
            let state = !selectAll.value;
            
            for(let d in dataExport.value) dataExport.value[d].selected = state;
        }

        const changeSelected = (i) => {
            dataExport.value[i].selected = !dataExport.value[i].selected;
        }

        const getEntering = ($page) => {
            if($page) pagination.value.current_page = 1;
            const loader = loading(false, tableContainer.value);
            axios.post("/historical/incoming-students/search?page=" + pagination.value.current_page, incomingStudent.value)
                .then((response) => {
                    incomingStudents.value = response.data.data;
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

        const downloadPhotos = async () => {

            const loader = loading(false, formContainerPhoto.value);

            try {
                let data = {
                    process_id: incomingStudent.value.process_id,
                    convocatory_id: incomingStudent.value.convocatory_id,
                    convocatory_modality_id: incomingStudent.value.convocatory_modality_id,
                    document_type: incomingStudent.value.document_type,
                    document_number: incomingStudent.value.document_number,
                    dataExport: dataExport.value,
                    format: formatPhotoName.value
                };

                const response = await axios.post('/historical/incoming-students/download-photos', data, {
                    responseType: 'blob',
                });

                const url = window.URL.createObjectURL(new Blob([response.data]));

                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', 'fotos_ingresantes.zip');
                document.body.appendChild(link);

                link.click();

                window.URL.revokeObjectURL(url);
                document.body.removeChild(link);
                loader.hide();
            } catch (error) {
                // console.error('Error al descargar fotos:', error);
                notyfError("Error al descargar fotos...");
                loader.hide();
            }
        }

        const store = () => {
            let data = {
                process_id: incomingStudent.value.process_id,
                convocatory_id: incomingStudent.value.convocatory_id,
                convocatory_modality_id: incomingStudent.value.convocatory_modality_id,
                document_type: incomingStudent.value.document_type,
                document_number: incomingStudent.value.document_number,
                dataExport: dataExport.value
            };

            const loader = loading(false, formContainer.value);
            axios.post("/historical/incoming-students/reports", data)
                .then((response) => {
                    loader.hide();
                    thisModal.hide();

                    const downloadLink = document.createElement('a');
                    downloadLink.href = response.data.url;
                    downloadLink.target = '_blank';
                    downloadLink.style.display = 'none';
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);
                    // window.location.href = url;
                    // window.open(url, "_blank");
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        };

        const update = () => {
            let data = incomingStudent.value;
            const loader = loading(null, formContainer.value);
            axios
                .put("/registers/areas/" + data.id, data)
                .then((response) => {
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
            axios.post("/registers/areas/search", {name: searchData.value})
                .then((response) => {
                    areas.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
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
                        .delete("/registers/areas/" + id)
                        .then((response) => {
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
            processes,
            convocatories,
            convocatory_modalities,
            dataExport,
            incomingStudents,
            incomingStudent,
            searchData,
            pagination,
            query,
            errors,
            incomingStudentModal,
            photosModal,
            condition,
            formContainer,
            formContainerPhoto,
            tableContainer,
            selectAll,
            formatPhotoName,
            selectAllData,
            downloadPhotos,
            getConvocatories,
            getConvocatoryModalities,
            changeSelected,
            getEntering,
            notyfError,
            showModal,
            showModalPhotos,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
