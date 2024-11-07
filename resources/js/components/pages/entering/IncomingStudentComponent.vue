<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3 v-if="process"><strong>Proceso {{ process.name }} / Ingresantes</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-4">
                                <h5 class="card-title mb-0">Ingresantes</h5>
                            </div>
                            <div class="col-md-8 mt-3 mt-md-0">
                                <div class="card-actions d-sm-flex justify-content-between align-items-center">
                                    <div class="d-inline-block me-3 mb-2">
                                        <select name="process_id" id="process_id" v-model="process_index" class="form-select" @change="changeProcess()" style="min-width: 100px;">
                                            <option v-for="(p, i) in processes" :value="i" :key="i">{{ p.name }}</option>
                                        </select>
                                    </div>
                                    <div class="btn-group me-3 mb-2">
                                        <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            {{ action_value[action] }}
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" @click.prevent="getData(0)">Todos</a></li>
                                            <li><a class="dropdown-item" href="#" @click.prevent="getData(1)">Renunciantes</a></li>
                                            <li><a class="dropdown-item" href="#" @click.prevent="getData(2)">Anulados</a></li>
                                            <li><a class="dropdown-item" href="#" @click.prevent="getData(3)">Abandonos</a></li>
                                            <li><a class="dropdown-item" href="#" @click.prevent="getData(4)">No matriculados</a></li>
                                            <li><a class="dropdown-item" href="#" @click.prevent="getData(5)">Inmediatos inferiores</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item active" :href="'/inmediately-bellow/' + process.id" target="_blank">
                                                    Agregar no matriculados
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" placeholder="Buscar por Doc. Ident. o Nombres completos" v-model="searchData" @keyup.enter="search()">
                                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th class="text-center">CONSTANCIA</th>
                                        <th>#</th>
                                        <th>FOTO</th>
                                        <th>DOC. IDENT.</th>
                                        <th>NOMBRE COMPLETO</th>
                                        <th>CONTACTO</th>
                                        <th>CONVOCATORIA</th>
                                        <th>MODALIDAD</th>
                                        <th>CARRERA PROFESIONAL</th>
                                        <th>PUNTAJE FINAL</th>
                                        <th>ESTADO</th>
                                        <th>OPERACIÓN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="align-middle" v-for="(e, i) in incomingStudents" :key="i">
                                        <td class="text-center">
                                            <template v-if="e.is_reserve">
                                                <a href="#" target="_blank" v-if="e.state_regulation === 1" @click.prevent="showFile(e)">
                                                    <i class="fas fa-file-pdf fa-2x" style="color: #DE3C21;"></i>
                                                </a>
                                            </template>
                                            <template v-else>
                                                <a :href="e.file_url" target="_blank" v-if="e.state_regulation === 1">
                                                    <i class="fas fa-file-pdf fa-2x" style="color: #DE3C21;"></i>
                                                </a>
                                            </template>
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
                                        <td class="text-center">{{ e.final_score_value.toFixed(4) }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-secondary-light" v-if="e.state_regulation === 0" style="color: #000;">{{ e.state_regulation_value }}</span>
                                            <span class="badge badge-success-light" v-if="e.state_regulation === 1">{{ e.state_regulation_value }}</span>
                                            <span class="badge badge-danger-light" v-if="e.state_regulation === 2">{{ e.state_regulation_value }}</span>
                                            <span class="badge badge-warning-light" style="background: #F7DC6F; color: #000;" v-if="e.state_regulation === 3">{{ e.state_regulation_value }}</span>
                                            <span class="badge badge-warning-light" style="background: #F7DC6F; color: #000;" v-if="e.state_regulation === 4">{{ e.state_regulation_value }}</span>
                                            <span class="badge badge-primary-light" v-if="e.state_regulation === 5">{{ e.state_regulation_value }}</span>
                                            <span class="badge badge-dark-light" v-if="e.state_regulation === 6">{{ e.state_regulation_value }}</span>
                                        </td>
                                        <td class="table-action text-center">
                                            <a href="#" @click.prevent="showModal(e)">
                                                <vue-feather
                                                    type="check-circle"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="incomingStudents.length == 0" class="text-center">
                                        <td colspan="14">No se encontraron registros</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="search(0)"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="incomingStudentIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="incomingStudentModalLabel" aria-hidden="true" ref="incomingStudentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="update()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="incomingStudentModalLabel"><strong>MODIFICAR DATOS</strong></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <div class="headerShowData">CONVOCATORIA</div>
                                    <div>{{ incomingStudent.convocatory }}</div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <div class="headerShowData">MODALIDAD DE ADMISIÓN</div>
                                    <div>{{ incomingStudent.modality }}</div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <div class="headerShowData">N° DE DOCUMENTO</div>
                                    <div>{{ incomingStudent.identification_document }}</div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <div class="headerShowData">APELLIDOS Y NOMBRES</div>
                                    <div>{{ incomingStudent.fullname }}</div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <div class="headerShowData">CARRERA PROFESIONAL</div>
                                    <div>{{ incomingStudent.career }}</div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="incomingStudent.before_state_regulation != 3 && incomingStudent.before_state_regulation != 4  && incomingStudent.before_state_regulation != 6">
                                    <label for="state_regulation" class="form-label"><strong>ESTADO</strong></label>
                                    <select class="form-select" v-model="incomingStudent.state_regulation" :class="{ 'is-invalid': errors.state_regulation }">
                                        <option :value="sr.state_regulation" v-for="(sr, i) in stateRegulations" :key="i">{{ sr.state_regulation_value }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.state_regulation">
                                        {{ errors.state_regulation[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="reason" class="form-label"><strong>MOTIVO</strong></label>
                                    <textarea type="text" class="form-control" v-model="incomingStudent.reason" id="reason" :class="{ 'is-invalid': errors.reason }"> </textarea>
                                    <div class="invalid-feedback" v-if="errors.reason">
                                        {{ errors.reason[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="file" class="form-label"><strong>DOCUMENTO</strong></label>
                                    <input type="file" @change="fileChanged" class="form-control" id="file" :class="{ 'is-invalid': errors.file }"/>
                                    <div class="invalid-feedback" v-if="errors.file">
                                        {{ errors.file[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Modificar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PDF EMBEBIDO  -->
        <div class="modal fade" id="showFileModal" tabindex="-1" role="dialog" aria-labelledby="showFileModalTittle" ref="fileModal">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="showFileModalTittle">{{ process.name }} - {{ incomingStudent.convocatory }} / {{ incomingStudent.modality }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="mb-3 col-md-12">
                                <div>{{ incomingStudent.fullname }}</div>
                                <div>{{ incomingStudent.career }}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="row mb-3" v-if="incomingStudent.is_reserve">
                                <div class="col-md-12">
                                    <a :href="'/constancies/'+incomingStudent.convocatory_modality_id+ '/' + incomingStudent.id +'/one-reservation'" target="_blank">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="bg-light rounded-2">
                                                    <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <strong></strong>
                                                <div class="text-muted">
                                                    Constancia de reserva de vacante
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <a :href="'/constancies/' + incomingStudent.convocatory_modality_id + '/' + incomingStudent.id +'/one-entrance'" target="_blank">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="bg-light rounded-2">
                                                <i class="fas fa-file-pdf fa-2x" style="color: #E74C3C;"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <strong></strong>
                                            <div class="text-muted">
                                                Constancia de ingreso
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
    name: "IncomingStudentComponent",
    setup() {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const processes = ref([]);
        const process = ref({});
        const process_index = ref(null);
        const action = ref(0); //0->Todos | 1->Renunciantes | 2->Anulados | 3->Abandonos | 4->No matriculados | 5->Inmediatos Inferiores
        const action_value = ref(['Todos', 'Renunciantes', 'Anulados', 'Abandonos', 'No matriculados', 'Inmediatos inferiores']);

        const incomingStudents = ref([]);
        const incomingStudent = ref({
            id: null,
            fsId: null,
            convocatory_modality_id: null,
            convocatory: null,
            modality: null,
            identification_document: null,
            fullname: null,
            career: null,
            before_state_regulation: null,
            state_regulation: null,
            reason: null,
            file: null
        });
        const tableContainer = ref(null);

        const searchData = ref("");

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
        let showFileModal = null;

        const dataStateRegulation = ref([
            // { state_regulation: 1, state_regulation_value: 'INGRESÓ' },
            { state_regulation: 3, state_regulation_value: 'RENUNCIÓ' },
            { state_regulation: 4, state_regulation_value: 'ABANDONÓ' },
            // { state_regulation: 5, state_regulation_value: 'NO SE MATRICULÓ'},
            { state_regulation: 6, state_regulation_value: 'ANULADO' },
        ]);
        const stateRegulations = ref([]);
        const incomingStudentModal = ref(null);
        const fileModal = ref(null);
        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getProcesses();
            thisModal = new Modal(incomingStudentModal.value);
            showFileModal = new Modal(fileModal.value);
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

        const fileChanged = (e) => {
            incomingStudent.value.file = e.target.files[0];
        };

        const showModal = (data = null) => {
            clear();
            incomingStudent.value.id = data.id;
            incomingStudent.value.fsId = data.fsId;
            incomingStudent.value.convocatory = data.convocatory;
            incomingStudent.value.modality = data.modality;
            incomingStudent.value.identification_document = data.identification_document;
            incomingStudent.value.fullname = data.fullname;
            incomingStudent.value.career = data.career;
            incomingStudent.value.before_state_regulation = data.state_regulation;

            if(data.state_regulation !== 0){
                stateRegulations.value = dataStateRegulation.value.filter(item => item.state_regulation != data.state_regulation);
            }else{
                stateRegulations.value = dataStateRegulation.value.filter(item => item.state_regulation === 4);
            }
            thisModal.show();
            
        };

        const clear = () => {
            errors.value = {};
            incomingStudent.value.id = null;
            incomingStudent.value.fsId = null;
            incomingStudent.value.convocatory = null;
            incomingStudent.value.modality = null;
            incomingStudent.value.identification_document = null;
            incomingStudent.value.fullname = null;
            incomingStudent.value.career = null;
            incomingStudent.value.before_state_regulation = null;
            incomingStudent.value.state_regulation = null;
            incomingStudent.value.reason = null;
        };

        const changeProcess = () => {
            process.value = processes.value[process_index.value];
            pagination.value.current_page = 1;
            search();
        };

        const getProcesses = () => {
            axios.get("/opening/processes/getAllDataForSelect")
                .then((response) => {
                    processes.value = response.data;
                    if(processes.value.length){
                        process_index.value = 0;
                        process.value = processes.value[0];
                        search();
                    }
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };
        
        // const getData = () => {
        //     const loader = loading(false, tableContainer.value);
        //     axios.get("/incoming-students/" + process.value.id + "/getalldata?page=" + pagination.value.current_page)
        //         .then((response) => {
        //             incomingStudents.value = response.data.data;
        //             updatePagination(response.data);
        //             loader.hide();
        //         }).catch((error) => {
        //             console.log(error);
        //             notyfError();
        //             loader.hide();
        //         });
        // };

        const getData = (i) => {
            action.value = i;
            search();
        }

        const search = (i = 1) => {
            if(i) pagination.value.current_page = 1;
            const loader = loading(false, tableContainer.value);

            axios.post("/incoming-students/searchdata?page=" + pagination.value.current_page,
                        {process_id: process.value.id, data: searchData.value, action: action.value}
                )
                .then((response) => {
                    incomingStudents.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const showFile = (e) => {
            incomingStudent.value.id = e.id;
            incomingStudent.value.fsId = e.fsId;
            incomingStudent.value.is_reserve = e.is_reserve;
            incomingStudent.value.convocatory_modality_id = e.convocatory_modality_id;
            incomingStudent.value.convocatory = e.convocatory;
            incomingStudent.value.modality = e.modality;
            incomingStudent.value.identification_document = e.identification_document;
            incomingStudent.value.fullname = e.fullname;
            incomingStudent.value.career = e.career;
            incomingStudent.value.before_state_regulation = e.state_regulation;
            showFileModal.show();
        };

        const update = () => {
            Swal.fire({
                title: "Seguro que desea modificar?",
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
                    axios.post("/incoming-students/update", incomingStudent.value, {headers : {'content-type': 'multipart/form-data'}})
                        .then((response) => {
                            clear();
                            search();
                            notyfSuccess(response.data.message);
                            loader.hide();
                            thisModal.hide();
                        })
                        .catch((error) => {
                            if (error.response.status === 422) errors.value = error.response.data.errors;
                            else notyfError();
                            loader.hide();
                        });
                }
            });
        };

        return {
            userPermissions,
            action,
            action_value,
            processes,
            process,
            process_index,
            dataStateRegulation,
            stateRegulations,
            incomingStudents,
            incomingStudent,
            incomingStudentModal,
            fileModal,
            pagination,
            searchData,
            tableContainer,
            errors,
            fileChanged,
            showFile,
            showModal,
            changeProcess,
            getData,
            search,
            update,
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