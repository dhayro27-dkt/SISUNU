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
                    <div class="d-flex align-items-center" style="cursor: pointer;" @click="showModal()" v-if="incomingStudent.process_id">
                        <div class="me-2">
                            <i class="fa fa-file-excel" style="color: #17A589; font-size: 33px;"></i>
                        </div>
                        <div>
                            Descargar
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
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(a, i) in incomingStudents" :key="i">
                                        <td> 
                                            <img :src="a.photo_url" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td> {{ a.document_type.abbreviation }} N° {{ a.document_number }}</td>
                                        <td style="text-align: justify"> {{ a.first_surname }} {{ a.second_surname }}, {{ a.name }}</td>
                                        <td> {{ a.cellphone }} </td>
                                        <td> {{ a.phone }} </td>
                                        <td  style="text-align: justify"> {{ a.email }}</td>
                                        <td class="table-action">
                                            <a href="#" title="Ver mas..." @click.prevent="showModal(1, a, i)">
                                                <vue-feather type="eye"></vue-feather>
                                            </a>
                                        </td>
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
        <div class="modal fade" id="areaIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="incomingStudentModalLabel" aria-hidden="true" ref="incomingStudentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="incomingStudentModalLabel">Descargar Ingresantes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3">
                                    <label for="">Seleccione los campos que desea descargar</label>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <tbody>
                                            <tr v-for="(d, i) in dataExport" style="cursor: pointer;" @click="changeSelected(i)">
                                                <td>{{ d.description }}</td>
                                                <td>
                                                    <input type="checkbox" :checked="d.selected" readonly>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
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
import { ref, onMounted } from "vue";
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
                selected: true,
            },
            document_type: {
                description: "TIPO_DOCUMENTO",
                selected: true,
            },
            document_number: {
                description: "NUMERO_DOCUMENTO",
                selected: true,
            },
            only_one_lastname: {
                description: "TIENE_SOLO_UN_APELLIDO",
                selected: true
            },
            first_surname: {
                description: "PRIMER_APELLIDO",
                selected: true,
            },
            second_surname: {
                description: "SEGUNDO_APELLIDO",
                selected: true,
            },
            name: {
                description: "NOMBRES",
                selected: true,
            },
            cellphone: {
                description: "CELULAR",
                selected: true,
            },
            phone: {
                description: "TELEFONO",
                selected: true,
            },
            email: {
                description: "CORREO_ELECTRÓNICO",
                selected: true,
            },
            civil_status: {
                description: "ESTADO_CIVIL",
                selected: true,
            },
            married_name: {
                description: "APELLIDO_CASADA",
                selected: true
            },
            gender: {
                description: "SEXO",
                selected: true,
            },
            country_birth: {
                description: "PAIS_NACIMIENTO",
                selected: true,
            },
            nationality: {
                description: "NACIONALIDAD",
                selected: true,
            },
            ubigeo_birth: {
                description: "UBIGEO_NACIMIENTO",
                selected: true,
            },
            department_birth: {
                description: "DEPARTAMENTO_NACIMIENTO",
                selected: true,
            },
            province_birth: {
                description: "PROVINCIA_NACIMIENTO",
                selected: true,
            },
            district_birth: {
                description: "DISTRITO_NACIMIENTO",
                selected: true,
            },
            birthdate: {
                description: "FECHA_NACIMIENTO",
                selected: true,
            },
            disabling_condition: {
                description: "CONDICIÓN_DISCAPACIDAD",
                selected: true,
            },
            disability: {
                description: "DISCAPACIDAD",
                selected: true,
            },
            ubigeo_address: {
                description: "UBIGEO_DOMICILIO",
                selected: true,
            },
            department_address: {
                description: "DEPARTAMENTO_DOMICILIO",
                selected: true,
            },
            province_address: {
                description: "PROVINCIA_DOMICILIO",
                selected: true,
            },
            district_address: {
                description: "DISTRITO_DOMICILIO",
                selected: true,
            },
            address: {
                description: "DIRECCIÓN",
                selected: true,
            },
            graduation: {
                description: "AÑO_GRADUACIÓN",
                selected: true,
            },
            school_country: {
                description: "PAIS_COLEGIO",
                selected: true,
            },
            school_code: {
                description: "CODIGO_MODULAR_COLEGIO",
                selected: true,
            },
            school_name: {
                description: "NOMBRE_COLEGIO",
                selected: true,
            },
            school_type: {
                description: "TIPO_COLEGIO",
                selected: true,
            },
            school_ubigeo_code: {
                description: "CODIGO_UBIGEO_COLEGIO",
                selected: true,
            },
            school_department: {
                description: "DEPARTAMENTO_COLEGIO",
                selected: true,
            },
            school_province: {
                description: "PROVINCIA_COLEGIO",
                selected: true,
            },
            school_district: {
                description: "DISTRITO_COLEGIO",
                selected: true,
            },
            post_unu: {
                description: "VECES_POSTULÓ_UNU",
                selected: true,
            },
            post_others: {
                description: "VECES_POSTULÓ_OTRAS_UNIVERSIDADES",
                selected: true
            },
            mother_tongue: {
                description: "LENGUA_MATERNA",
                selected: true
            },
            ethnic_identity: {
                description: "IDENTIDAD_ETNICA",
                selected: true
            },
            native_language: {
                description: "LENGUA_NATIVA",
                selected: true
            },
            foreign_language: {
                description: "LENGUA_EXTRANJERA",
                selected: true
            },
            process: {
                description: "PROCESO_ADMISIÓN",
                selected: true,
            },
            convocatory: {
                description: "CONVOCATORIA",
                selected: true,
            },
            modality: {
                description: "MODALIDAD_ADMISIÓN",
                selected: true,
            },
            exam_place: {
                description: "LUGAR_EXAMEN",
                selected: true,
            },
            headquarter: {
                description: "SEDE_O_FILIAL",
                selected: true,
            },
            career: {
                description: "CARRERA_PROFESIONAL",
                selected: true,
            },
            payment_type: {
                description: "TIPO_PAGO",
                selected: true,
            },
            studied_university: {
                description: "ESTUDIÓ_CARRERAS_PROFESIONALES",
                selected: true
            },
            preparation: {
                description: "PREPARACIÓN",
                selected: true
            },
            university: {
                description: "UNIVERSIDAD",
                selected: true
            },
            university_type: {
                description: "TIPO_UNIVERSIDAD",
                selected: true
            },
            cycle: {
                description: "CICLO_ACADÉMICO",
                selected: true
            },
            admission_date: {
                description: "FECHA_EXAMEN",
                selected: true,
            },
            score: {
                description: "PUNTAJE",
                selected: true,
            },
            for_evaluation: {
                description: "ESTADO_EVALUACIÓN",
                selected: true,
            },
            for_regulation: {
                description: "ESTADO_REGLAMENTO",
                selected: true,
            },
            registration_date: {
                description: "FECHA_INSCRIPCIÓN",
                selected: true,
            },
            order_merit_general: {
                description: "ORDEN_MERITO_GENERAL",
                selected: true,
            },
            order_merit_career: {
                description: "ORDEN_MERITO_CARRERA",
                selected: true,
            },
            order_merit_area: {
                description: "ORDEN_MERITO_AREA",
                selected: true,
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
        const tableContainer = ref(null);
        const $loading = useLoading();
        const incomingStudentModal = ref(null);

        let thisModal = null;

        onMounted(() => {
            getProcesses();
            thisModal = new Modal(incomingStudentModal.value);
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
            thisModal.show();
        };

        const getProcesses = () => {
            processes.value = [];
            convocatories.value = [];
            convocatory_modalities.value = [];
            incomingStudent.value.process_id = "";
            incomingStudent.value.convocatory_id = "";
            incomingStudent.value.convocatory_modality_id = "";
            axios.get("/opening/processes/getDataEnable")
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
            thisModal,
            condition,
            formContainer,
            tableContainer,
            getConvocatories,
            getConvocatoryModalities,
            changeSelected,
            getEntering,
            notyfError,
            showModal,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
