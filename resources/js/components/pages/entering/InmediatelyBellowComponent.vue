<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Proceso {{ process.name }} / No Matriculados / Inmediatos inferiores</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-12">
                                <button class="btn btn-primary mb-3" @click="showModal(0)">
                                    <i class="fas fa-circle-plus"></i>
                                    Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-sm" style="width:100%; color: #000; font-size: 13px;">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th colspan="6" class="table-danger">INGRESANTES NO MATRICULADOS</th>
                                        <th colspan="7" class="table-success">POSTULANTES INGRESANTES INMEDIATO INFERIOR</th>
                                    </tr>
                                    <tr class="text-center align-middle">
                                        <th>#</th>
                                        <th>NUM. DOC.</th>
                                        <th>APELLIDOS Y NOMBRES</th>
                                        <th>CARRERA PROFESIONAL</th>
                                        <th>MODALIDAD</th>
                                        <th>CONVOCATORIA</th>
                                        <th>#</th>
                                        <th>NUM. DOC.</th>
                                        <th>APELLIDOS Y NOMBRES</th>
                                        <th>MODALIDAD</th>
                                        <th>PUNTAJE OBTENIDO</th>
                                        <th>CONVOCATORIA</th>
                                        <!-- <th></th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(e, i) in inmediatelyBellows" :key="i">
                                        <tr class="align-middle">
                                            <th :rowspan="e.total_ib + 1" class="text-center">{{ i + 1 }}</th>
                                            <td :rowspan="e.total_ib + 1" class="text-center">{{ e.document_type }}</td>
                                            <td :rowspan="e.total_ib + 1">{{ e.fullname }}</td>
                                            <td :rowspan="e.total_ib + 1">{{ e.career }}</td>
                                            <td :rowspan="e.total_ib + 1">{{ e.modality }}</td>
                                            <td :rowspan="e.total_ib + 1">{{ e.convocatory }}</td>
                                            <td v-if="e.total_ib === 0" colspan="6" class="table-warning"></td>
                                            <!-- <td v-if="e.total_ib === 0" class="table-action">
                                                <a href="#" @click.prevent="deleteIB(e.final_score_id)">
                                                    <vue-feather type="trash-2"></vue-feather>
                                                </a>
                                            </td> -->
                                        </tr>
                                        <template v-for="(ib, j) in e.inmediately_bellows" :key="j">
                                            <tr class="align-middle">
                                                <th class="text-center">{{ j + 1 }}</th>
                                                <td class="text-center">{{ ib.document_type }}</td>
                                                <td>{{ ib.fullname }}</td>
                                                <td>{{ ib.modality }}</td>
                                                <td class="text-center">{{ ib.final_score }}</td>
                                                <td class="text-center">{{ ib.convocatory }}</td>
                                                <!-- <td :rowspan="e.total_ib" v-if="j === 0" class="table-action">
                                                    <a href="#" @click.prevent="deleteIB(e.final_score_id)">
                                                        <vue-feather type="trash-2"></vue-feather>
                                                    </a>
                                                </td> -->
                                            </tr>
                                        </template>
                                    </template>
                                    <tr class="text-center" v-if="inmediatelyBellows.length === 0">
                                        <td colspan="">No se encontraron registros</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="inmediatelyBellowIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="inmediatelyBellowModalLabel" aria-hidden="true" ref="inmediatelyBellowModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="inmediatelyBellowModalLabel"><strong>REGISTRAR NO MATRICULADOS</strong></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="document_type_id">Tipo de Documento</label>
                                    <select class="form-select" id="document_type_id" v-model="notEnrollment.document_type_id"  :class="{ 'is-invalid': errors.document_type_id }">
                                        <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.document_type_id">
                                        {{ errors.document_type_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Documento de Identidad</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" v-model="notEnrollment.document_number" :class="{ 'is-invalid': errors.document_number }" @keydown.enter.prevent="getDataEnrollment()" @input="clearDataEnrollment()">
                                        
                                        <button class="btn btn-dark" type="button" @click="getDataEnrollment()">
                                            <i class="fas fa-search" > </i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" v-if="errors.document_number">
                                        {{ errors.document_number[0] }}
                                    </div>
                                </div>
                                <template v-if="notEnrollment.fullname">
                                    <div class="mb-3 col-md-6">
                                        <label for="fullname" class="form-label">Apellidos y Nombres</label>
                                        <input type="text" class="form-control" id="fullname" :value="notEnrollment.fullname" :class="{ 'is-invalid': errors.fullname }" disabled/>
                                        <div class="invalid-feedback" v-if="errors.fullname">
                                            {{ errors.fullname[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="modality" class="form-label">Modalidad de Admisión</label>
                                        <input type="text" class="form-control" id="modality" :value="notEnrollment.modality" :class="{ 'is-invalid': errors.modality }" disabled/>
                                        <div class="invalid-feedback" v-if="errors.modality">
                                            {{ errors.modality[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label for="career" class="form-label">Carrera Profesional</label>
                                        <input type="text" class="form-control" id="career" :value="notEnrollment.career" :class="{ 'is-invalid': errors.career }" disabled/>
                                        <div class="invalid-feedback" v-if="errors.career">
                                            {{ errors.career[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label for="reason" class="form-label">Motivo</label>
                                        <textarea type="text" class="form-control" id="reason" v-model="notEnrollment.reason" :class="{ 'is-invalid': errors.reason }"> </textarea>
                                        <div class="invalid-feedback" v-if="errors.reason">
                                            {{ errors.reason[0] }}
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="mb-2 col-md-12">
                                        <label for="" class="form-label"><strong>AGREGAR INMEDIATOS INFERIORES</strong></label>
                                    </div>
                                    <hr>

                                    <div class="mb-3 col-md-3">
                                        <label for="state" class="form-label">Convocatoria de Admisión</label>
                                        <select class="form-select" v-model="notEnrollment.new_convocatory_id" @change="getConvocatoryModalities()" :class="{ 'is-invalid': errors.convocatory_id }">
                                            <option value="">ELIGE</option>
                                            <option v-for="(c, i) in convocatories" :value="c.id" :key="i">{{ c.name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.convocatory_id">
                                            {{ errors.convocatory_id[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-3">
                                        <label for="state" class="form-label">Modalidades de Admisión</label>
                                        <select class="form-select" v-model="notEnrollment.new_convocatory_modality_id" :class="{ 'is-invalid': errors.convocatory_modality_id }">
                                            <option value="">ELIGE</option>
                                            <option v-for="(cm, i) in convocatory_modalities" :value="cm.id" :key="i">{{ cm.modality_name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.convocatory_modality_id">
                                            {{ errors.convocatory_modality_id[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-3">
                                        <label class="form-label" for="document_type_id">Tipo de Documento</label>
                                        <select class="form-select" id="document_type_id" v-model="notEnrollment.new_document_type_id" :class="{ 'is-invalid': errors.document_type_id }">
                                            <option :value="dt.id" v-for="(dt, i) in document_types" :key="i">{{ dt.abbreviation }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.new_document_type_id">
                                            {{ errors.new_document_type_id[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-3">
                                        <label class="form-label">Documento de Identidad</label>
                                        <input type="text" class="form-control" v-model="notEnrollment.new_document_number" :class="{ 'is-invalid': errors.document_number }" @keydown.enter.prevent="addInmediatelyBellow()">
                                        <div class="invalid-feedback" v-if="errors.new_document_number">
                                            {{ errors.new_document_number[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-12 text-end">
                                        <button class="btn btn-secondary" type="button" @click.prevent="addInmediatelyBellow()">
                                            <i class="fas fa-plus-circle"> Agregar </i>
                                        </button>
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <div class="table-reponsive">
                                            <table class="table table-bordered table-sm">
                                                <thead>
                                                    <tr class="text-center table-primary">
                                                        <th>#</th>
                                                        <th>DOC. IDENT.</th>
                                                        <th>APELLIDOS Y NOMBRES</th>
                                                        <th>MODALIDAD</th>
                                                        <th>CARRERA</th>
                                                        <th>PUNTAJE</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(ib, i) in inmediatelyBellow" :key="i">
                                                        <td>{{ i + 1 }}</td>
                                                        <td>{{ ib.document_type }}</td>
                                                        <td>{{ ib.fullname }}</td>
                                                        <td>{{ ib.modality }}</td>
                                                        <td>{{ ib.career }}</td>
                                                        <td class="text-center">{{ ib.score }}</td>
                                                        <td class="table-action text-center">
                                                            <a href="#" @click.prevent="deleteInmediatelyBellow(i)">
                                                                <vue-feather type="trash-2"></vue-feather>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <tr v-if="inmediatelyBellow.length === 0">
                                                        <td colspan="7" class="text-center">No hay registros agregados...</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button> -->
                            <button type="submit" class="btn btn-primary" v-if="notEnrollment.final_score_id" @click.prevent="store()">Registrar</button>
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
    name: "InmediatelyBellowComponent",
    props: {
        process: Object
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();
        
        const inmediatelyBellows = ref([]);
        const document_types = ref([]);
        const convocatories = ref([]);
        const convocatory_modalities = ref([]);

        const notEnrollment = ref({
            id: null,
            process_id: props.process.id,
            document_type_id: null,
            document_number: null,
            final_score_id: null,
            fullname: null,
            modality: null,
            career: null,
            headquarter_id: null,
            career_id: null,
            reason: null,
            new_convocatory_id: null,
            new_convocatory_modality_id: null,
            new_document_type_id: null,
            new_document_number: null,
        });

        const inmediatelyBellow = ref([]);

        const tableContainer = ref(null);

        const $loading = useLoading();

        let thisModal = null;

        const inmediatelyBellowModal = ref(null);
        const fileModal = ref(null);
        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getDocumentType();
            getConvocatories();
            getData();
            thisModal = new Modal(inmediatelyBellowModal.value);
        });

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

        const notyfError = (msg = "Sucedió un error...") => {
            notyf.error({
                message: msg,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const showModal = (data = null) => {
            clear();
            thisModal.show();
            
        };

        const clear = () => {
            errors.value = {};
            notEnrollment.value.document_type_id = null;
            notEnrollment.value.document_number = null;
            inmediatelyBellow.value = [];
            clearDataEnrollment();
            clearAddInmediatelyBellow();
        };

        const getConvocatories = () => {
            convocatories.value = [];
            convocatory_modalities.value = [];
            notEnrollment.value.new_convocatory_id = "";
            notEnrollment.value.new_convocatory_modality_id = "";
            axios.post("/opening/convocatories/getDataEnableForProcess", {process_id: props.process.id})
                .then((response) => {
                    convocatories.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getConvocatoryModalities = () => {
            convocatory_modalities.value = [];
            notEnrollment.value.new_convocatory_modality_id = "";
            axios.post("/opening/convocatories/modalities/alldataenableforconvocatory", {convocatory_id: notEnrollment.value.new_convocatory_id})
                .then((response) => {
                    convocatory_modalities.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }

        const getDocumentType = () => {
            axios.get("/registers/document-types/getDataEnable")
                .then((response) => {
                    document_types.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        }
        
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/inmediately-bellow/" + props.process.id + "/getalldata")
                .then((response) => {
                    inmediatelyBellows.value = response.data;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const clearDataEnrollment = () => {
            notEnrollment.value.final_score_id = null;
            notEnrollment.value.fullname = null;
            notEnrollment.value.modality = null;
            notEnrollment.value.career = null;
            notEnrollment.value.reason = null;
            notEnrollment.value.new_document_type_id = null;
            notEnrollment.value.new_document_number = null;
            notEnrollment.value.new_convocatory_id = null;
            notEnrollment.value.new_convocatory_modality_id = null;
        }

        const getDataEnrollment = () => {
            let data = {
                process_id: notEnrollment.value.process_id,
                document_type_id: notEnrollment.value.document_type_id,
                document_number: notEnrollment.value.document_number
            };
            const loader = loading(false, inmediatelyBellowModal.value);
            axios.post("/inmediately-bellow/not-enrollments", data)
                .then((response) => {
                    notEnrollment.value.final_score_id = response.data.final_score_id;
                    notEnrollment.value.fullname = response.data.fullname;
                    notEnrollment.value.modality = response.data.modality;
                    notEnrollment.value.career = response.data.career;
                    notEnrollment.value.headquarter_id = response.data.headquarter_id;
                    notEnrollment.value.career_id = response.data.career_id;
                    loader.hide();
                }).catch((error) => {console.log(error);
                    if(error.response.status === 404 || error.response.status === 409 || error.response.status === 404) notyfError(error.response.data.message);
                    else notyfError();
                    loader.hide();
                });
        }

        const clearAddInmediatelyBellow = () => {
            notEnrollment.value.new_convocatory_id = null;
            notEnrollment.value.new_convocatory_modality_id = null;
            notEnrollment.value.new_document_type_id = null;
            notEnrollment.value.new_document_number = null;
            convocatory_modalities.value = [];
        }

        const addInmediatelyBellow = () => {
            let data = {
                new_convocatory_id: notEnrollment.value.new_convocatory_id,
                new_convocatory_modality_id: notEnrollment.value.new_convocatory_modality_id,
                new_document_type_id: notEnrollment.value.new_document_type_id,
                new_document_number: notEnrollment.value.new_document_number,
                headquarter_id: notEnrollment.value.headquarter_id,
                career_id: notEnrollment.value.career_id,
            };
            const loader = loading(false, inmediatelyBellowModal.value);
            axios.post("/inmediately-bellow/new-incoming-students", data)
                .then((response) => {
                    inmediatelyBellow.value.push({
                        document_type: response.data.document_type,
                        final_score_id: response.data.final_score_id,
                        fullname: response.data.fullname,
                        modality: response.data.modality,
                        career: response.data.career,
                        score: response.data.score
                    });
                    clearAddInmediatelyBellow();
                    loader.hide();
                }).catch((error) => {
                    if(error.response.status === 404 || error.response.status === 409 || error.response.status === 404) notyfError(error.response.data.message);
                    else notyfError();
                    loader.hide();
                });
        }

        const deleteInmediatelyBellow = (i) => {
            inmediatelyBellow.value.splice(i, 1);
        }

        const store = () => {
            const loader = loading(false, inmediatelyBellowModal.value);
            const data = {
                process_id: props.process.id,
                final_score_id: notEnrollment.value.final_score_id,
                reason: notEnrollment.value.reason,
                inmediately_bellows: inmediatelyBellow.value
            };

            axios.post("/inmediately-bellow/store", data)
                .then((response) => {
                    clear();
                    getData();
                    notyfSuccess(response.data.message);
                    thisModal.hide();
                    loader.hide();
                }).catch((error) => {
                    notyfError(error.response.data.message);
                    loader.hide();
                });
        };

        const deleteIB = (id) => {

            Swal.fire({
                title: "Seguro que desea restablecer?",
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
                    const loader = loading(false, inmediatelyBellowModal.value);
                    const data = {final_score_id: id};

                    axios.post("/inmediately-bellow/destroy", data)
                        .then((response) => {
                            getData();
                            notyfSuccess(response.data.message);
                            loader.hide();
                        }).catch((error) => {
                            notyfError(error.response.data.message);
                            loader.hide();
                        });
                }
            });
            
        }

        return {
            userPermissions,
            document_types,
            inmediatelyBellows,
            convocatories,
            convocatory_modalities,
            notEnrollment,
            inmediatelyBellow,
            inmediatelyBellowModal,
            fileModal,
            tableContainer,
            errors,
            getConvocatoryModalities,
            clearDataEnrollment,
            store,
            deleteIB,
            getDataEnrollment,
            addInmediatelyBellow,
            deleteInmediatelyBellow,
            showModal,
            getData,
        };
    },
};
</script>
<style scoped>
    .headerShowData{
        background-color: #D1F2EB;
        border: 1px solid #A3E4D7;
        border-radius: 2px;
        padding: 3px;
        margin-bottom: 5px;
        font-weight: bold;
    }
</style>