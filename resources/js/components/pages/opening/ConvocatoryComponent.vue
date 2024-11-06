<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Convocatorias</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <button class="btn btn-primary mb-3" @click="showModal(0)" v-if="showNew">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button>
            </div>

            <div class="col-7 col-md-6">
                <div class="input-group mb-3 d-flex justify-content-end">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por nombre de proceso" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body" ref="tableContainer">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th rowspan="2">Convocatoria</th>
                                        <th rowspan="2" title="Factor de Dificultad del Examen">F.D.E.</th>
                                        <th rowspan="2" title="Número de artículo de la inscripción automática">Inscripción Automática</th>
                                        <th colspan="2">Fecha y Hora</th>
                                        <th rowspan="2" title="Postulantes / Vacantes / Ingresantes">Post/Vac/Ing</th>
                                        <th rowspan="2">Estado</th>
                                        <th rowspan="2">Simulacro de admisión</th>
                                        <th rowspan="2">Modalidades de admisión</th>
                                        <th rowspan="2">Enlace de inscripción</th>
                                        <th rowspan="2" style="min-width: 120px;">Acciones</th>
                                    </tr>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th>Inicio</th>
                                        <th>Finalización</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="(convocatory, i) in convocatories" :key="i">
                                        <td> {{ convocatory.process.name }} - {{ convocatory.name }} </td>
                                        <td> Art. N° {{ convocatory.factor_item }} </td>
                                        <td> Art. N° {{ convocatory.automatic_item }}</td>
                                        <td> {{ dateFormat(convocatory.start_date, 'DD/MM/YYYY') }} <br/> {{ dateFormat(convocatory.start_date, 'h:mm a') }} </td>
                                        <td> {{ dateFormat(convocatory.end_date, 'DD/MM/YYYY') }} <br/> {{ dateFormat(convocatory.end_date, 'h:mm a') }} </td>
                                        <td class="table-action">
                                            <a :href="'/opening/convocatories/' + convocatory.id + '/statistics-vacancies'" target="_blank">
                                                <vue-feather
                                                    type="list"
                                                ></vue-feather>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="convocatory.state == 1">ACTIVO</span>
                                            <span class="badge badge-warning-light" v-else-if="convocatory.state == 2">PENDIENTE</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/opening/convocatories/' + convocatory.id + '/simulacrums'">
                                                <vue-feather type="settings"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <a :href="'/opening/convocatories/' + convocatory.id + '/settings'">
                                                <vue-feather type="settings"></vue-feather>
                                            </a>
                                        </td>
                                        <td class="table-action">
                                            <template v-if="convocatory.state">
                                                <span aria-hidden="true" class="me-3"></span>
                                                <a href="/inscription/presentially" target="_blank">
                                                    <vue-feather type="link"></vue-feather>
                                                </a>
                                            </template>
                                            <template v-else>
                                                <!-- <span aria-hidden="true" class="me-3"></span>
                                                <a href="/consulta" target="_blank">
                                                    <vue-feather type="link"></vue-feather>
                                                </a> -->
                                            </template>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Ver" @click.prevent="showModal(2, convocatory, i)">
                                                <vue-feather type="eye"></vue-feather>
                                            </a>
                                            <template v-if="i == 0">
                                                <span aria-hidden="true" class="me-3"></span>
                                                <a href="#" title="Editar" @click.prevent="showModal(1, convocatory, i)">
                                                    <vue-feather type="edit-2"></vue-feather>
                                                </a>
                                                <span aria-hidden="true" class="me-3"></span>
                                                <a href="#" title="Eliminar" @click.prevent="destroy(convocatory.id)">
                                                    <vue-feather type="trash"></vue-feather>
                                                </a>
                                            </template>
                                        </td>
                                    </tr>
                                    <tr v-if="convocatories.length == 0">
                                        <td colspan="16" class="text-center">No se encontró ningún registro...</td>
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

        <!-- Modal -->
        <div class="modal fade" id="convocatoryIdModal" tabindex="-1" aria-labelledby="convocatoryModalLabel" aria-hidden="true" ref="convocatoryModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="condition ? update() : store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="convocatoryModalLabel">{{ condition == 1 ? 'Modificar' : ( condition == 2 ? 'Ver' : 'Nueva') }} convocatoria de admisión</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Proceso de Admisión</label>
                                    <template v-if="condition == 2">
                                        <div> {{ convocatory.process_name }} </div>
                                    </template>
                                    <template v-else>
                                        <select class="form-select" v-model="convocatory.process_id"  :class="{ 'is-invalid': errors.process_id }">
                                            <option :value="p.id" v-for="(p, i) in processes" :key="i">{{ p.name }}</option>
                                        </select>
                                        <div class="invalid-feedback" v-if="errors.process_id">
                                            {{ errors.process_id[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="name" class="form-label">Nombre de la Convocatoria</label>
                                    <template v-if="condition == 2">
                                        <div> {{ convocatory.name }} </div>
                                    </template>
                                    <template v-else>
                                        <input type="text" v-model="convocatory.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                        <div class="invalid-feedback" v-if="errors.name">
                                            {{ errors.name[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="factor_item" class="form-label mb-0">{{ condition == 2 ? '' : 'Número de artículo del ' }}Factor de Dificultad del Examen</label>
                                    <template v-if="condition == 2">
                                        <div>Art. {{ convocatory.factor_item }} </div>
                                    </template>
                                    <template v-else>
                                        <div class="mb-3" style="font-style: italic;">Ingresa sólo el número, si tiene inciso agrégalo, (Ejemplo: 80 Inc. a)</div>
                                        <input type="text" v-model="convocatory.factor_item" class="form-control" id="factor_item" :class="{ 'is-invalid': errors.factor_item }"/>
                                        <div class="invalid-feedback" v-if="errors.factor_item">
                                            {{ errors.factor_item[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="automatic_item" class="form-label mb-0">Número de artículo de la Inscripción Automática</label>
                                    <template v-if="condition == 2">
                                        <div>Art. {{ convocatory.automatic_item }} </div>
                                    </template>
                                    <template v-else>
                                        <div class="mb-3" style="font-style: italic;">Ingresa sólo el número, si tiene inciso agrégalo, (Ejemplo: 23 Inc. a)</div>
                                        <input type="text" v-model="convocatory.automatic_item" class="form-control" id="automatic_item" :class="{ 'is-invalid': errors.automatic_item }"/>
                                        <div class="invalid-feedback" v-if="errors.automatic_item">
                                            {{ errors.automatic_item[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_date" class="form-label">Fecha de Inicio</label>
                                    <template v-if="condition == 2">
                                        <div> {{ convocatory.start_date }} </div>
                                    </template>
                                    <template v-else>
                                        <input type="datetime-local" v-model="convocatory.start_date" class="form-control" id="start_date" :class="{ 'is-invalid': errors.start_date }" :max="convocatory.end_date" step="1"/>
                                        <div class="invalid-feedback" v-if="errors.start_date">
                                            {{ errors.start_date[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_date" class="form-label">Fecha de Finalización</label>
                                    <template v-if="condition == 2">
                                        <div> {{ convocatory.end_date }} </div>
                                    </template>
                                    <template v-else>
                                        <input type="datetime-local" v-model="convocatory.end_date" class="form-control" id="end_date" :class="{ 'is-invalid': errors.end_date }" :min="convocatory.start_date" step="1"/>
                                        <div class="invalid-feedback" v-if="errors.end_date">
                                            {{ errors.end_date[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div v-if="condition == 2">
                                    <div class="mb-3">
                                        <label class="form-label">Resolución de la convocatoria</label>
                                        <div class="d-flex align-items-center">
                                            <a :href="'javascript:window.open(\''+convocatory.url_resolution_vacants+'\',\'Resolución de vacantes\',\'width=600,height=700\'); void 0'" id="urv">
                                                <i class="fa fa-file-pdf fa-2x" style="color: red"></i>
                                            </a>
                                            <label class="ms-2" for="urv">{{ convocatory.name_resolution_vacants }}</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Resolución del cronograma</label>
                                        <div class="d-flex align-items-center">
                                            <a :href="'javascript:window.open(\''+convocatory.url_resolution_cronogram+'\',\'Resolución de vacantes\',\'width=600,height=700\'); void 0'" id="urc">
                                                <i class="fa fa-file-pdf fa-2x" style="color: red"></i>
                                            </a>
                                            <label class="ms-2" for="urc">{{ convocatory.name_resolution_cronogram }}</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Prospecto de Admisión</label>
                                        <div class="d-flex align-items-center">
                                            <a :href="'javascript:window.open(\''+convocatory.url_resolution_prospect+'\',\'Resolución de vacantes\',\'width=600,height=700\'); void 0'" id="urp">
                                                <i class="fa fa-file-pdf fa-2x" style="color: red"></i>
                                            </a>
                                            <label class="ms-2" for="urp">{{ convocatory.name_resolution_prospect }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition == 1">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="change_file_vacant" value="1" v-model="convocatory.change_file_vacant">
										<label class="form-check-label" for="change_file_vacant">Actualizar resolución del cuadro general de vacantes</label>
									</div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="convocatory.change_file_vacant">
                                    <label for="name_resolution_vacants" class="form-label">N° de resolución de vacantes</label>
                                    <input type="text" v-model="convocatory.name_resolution_vacants" class="form-control" id="name_resolution_vacants" :class="{ 'is-invalid': errors.name_resolution_vacants }"/>
                                    <div class="invalid-feedback" v-if="errors.name_resolution_vacants">
                                        {{ errors.name_resolution_vacants[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="convocatory.change_file_vacant">
                                    <label for="file" class="form-label">Resolución de vacantes</label>
                                    <input type="file" @change="fileChangedVacant" class="form-control" id="file" :class="{ 'is-invalid': errors.file_vacant }"/>
                                    <div class="invalid-feedback" v-if="errors.file_vacant">
                                        {{ errors.file_vacant[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition == 1">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="change_file_cronogram" value="1" v-model="convocatory.change_file_cronogram">
										<label class="form-check-label" for="change_file_cronogram">Actualizar resolución del cronograma</label>
									</div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="convocatory.change_file_cronogram">
                                    <label for="name_resolution_cronogram" class="form-label">N° de resolución del cronograma</label>
                                    <input type="text" v-model="convocatory.name_resolution_cronogram" class="form-control" id="name_resolution_cronogram" :class="{ 'is-invalid': errors.name_resolution_cronogram }"/>
                                    <div class="invalid-feedback" v-if="errors.name_resolution_cronogram">
                                        {{ errors.name_resolution_cronogram[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="convocatory.change_file_cronogram">
                                    <label for="file" class="form-label">Resolución de cronograma</label>
                                    <input type="file" @change="fileChangedCronogram" class="form-control" id="file" :class="{ 'is-invalid': errors.file_cronogram }"/>
                                    <div class="invalid-feedback" v-if="errors.file_cronogram">
                                        {{ errors.file_cronogram[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition == 1">
                                    <div class="form-check form-switch">
										<input class="form-check-input" type="checkbox" id="change_file_prospect" value="1" v-model="convocatory.change_file_prospect">
										<label class="form-check-label" for="change_file_prospect">Actualizar el prospecto de admisión</label>
									</div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="convocatory.change_file_prospect">
                                    <label for="name_resolution_prospect" class="form-label">N° de resolución de prospecto</label>
                                    <input type="text" v-model="convocatory.name_resolution_prospect" class="form-control" id="name_resolution_prospect" :class="{ 'is-invalid': errors.name_resolution_prospect }"/>
                                    <div class="invalid-feedback" v-if="errors.name_resolution_prospect">
                                        {{ errors.name_resolution_prospect[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6" v-if="convocatory.change_file_prospect">
                                    <label for="file" class="form-label">Prospecto de Admisión</label>
                                    <input type="file" @change="fileChangedProspect" class="form-control" id="file" :class="{ 'is-invalid': errors.file_prospect }"/>
                                    <div class="invalid-feedback" v-if="errors.file_prospect">
                                        {{ errors.file_prospect[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-if="condition == 1 && !convocatory.state || condition == 2">
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label" style="font-weight: bold;">CONVOCATORIA</label>
                                        <div v-tooltip title="En caso de que se solicite un pago diferente a los postulantes que se inscribieron en la convocatoria a elegir.">
                                            <i class="fas fa-question-circle" style="color:#3498DB; cursor:pointer"></i>
                                        </div>
                                    </div>
                                    <div>
                                        {{ convocatory.convocatory_relation }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12" v-else>
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label">Elige una convocatoria</label>
                                        <div v-tooltip title="En caso de que se solicite un pago diferente a los postulantes que se inscribieron en la convocatoria a elegir.">
                                            <i class="fas fa-question-circle" style="color:#3498DB; cursor:pointer"></i>
                                        </div>
                                    </div>
                                    <select class="form-select" v-model="convocatory.convocatory_id"  :class="{ 'is-invalid': errors.convocatory_id }">
                                        <option value="">ELIGE</option>
                                        <option :value="convocatoryRelation.id" v-if="convocatoryRelation.id">
                                            {{ convocatoryRelation.process.name + " - " +  convocatoryRelation.name }}
                                        </option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.convocatory_id">
                                        {{ errors.convocatory_id[0] }}
                                    </div>
                                </div>
                                <hr>
                                <div class="mb-3 col-md-12">
                                    <label for=""><strong>Registrar postulantes aptos de CEPREUNU</strong></label>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="cepreunu_start_date" class="form-label">Fecha de Inicio</label>
                                    <template v-if="condition == 2">
                                        <div> {{ convocatory.cepreunu_start_date }} </div>
                                    </template>
                                    <template v-else>
                                        <input type="datetime-local" v-model="convocatory.cepreunu_start_date" class="form-control" id="cepreunu_start_date" :class="{ 'is-invalid': errors.cepreunu_start_date }" :max="convocatory.end_date" step="1"/>
                                        <div class="invalid-feedback" v-if="errors.cepreunu_start_date">
                                            {{ errors.cepreunu_start_date[0] }}
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="cepreunu_end_date" class="form-label">Fecha de Finalización</label>
                                    <template v-if="condition == 2">
                                        <div> {{ convocatory.cepreunu_end_date }} </div>
                                    </template>
                                    <template v-else>
                                        <input type="datetime-local" v-model="convocatory.cepreunu_end_date" class="form-control" id="cepreunu_end_date" :class="{ 'is-invalid': errors.cepreunu_end_date }" :min="convocatory.start_date" step="1"/>
                                        <div class="invalid-feedback" v-if="errors.cepreunu_end_date">
                                            {{ errors.cepreunu_end_date[0] }}
                                        </div>
                                    </template>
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

        <!-- PDF EMBEBIDO  -->
        <div class="modal fade" id="showFileModal" tabindex="-1" role="dialog" aria-labelledby="showFileModalTittle" ref="fileModal">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content vh-100">
                    <div class="modal-header">
                        <h5 class="modal-title" id="areaModalTittle">Resolución del Cuadro General de Vacantes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <embed height="100%" width="100%" name="embed_content" id="embed_file" src="" type="application/pdf"/>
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
import moment from 'moment';

export default {
    name: "ConvocatoryComponent",
    setup() {
        const convocatoryRelation = ref({});
        const convocatories = ref({});
        const processes  = ref({});
        const convocatory = ref({
            id: null,
            name: null,
            factor_item: null,
            automatic_item: null,
            start_date: null,
            end_date: null,
            cepreunu_start_date: null,
            cepreunu_end_date: null,
            name_resolution_vacants: null,
            path_resolution_vacants: null,
            url_resolution_vacants: null,
            name_resolution_cronogram: null,
            path_resolution_cronogram: null,
            url_resolution_cronogram: null,
            name_resolution_prospect: null,
            path_resolution_prospect: null,
            url_resolution_prospect: null,
            process_id: null,
            process_name: null,
            convocatory_id: '',
            convocatory_relation: '',
            state: 1,
            file_vacant: null,
            file_cronogram: null,
            file_prospect: null,
            change_file_vacant: false,
            change_file_cronogram: false,
            change_file_prospect: false,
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
        const showNew = ref(false);
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const convocatoryModal = ref(null);
        const fileModal = ref(null);

        let thisModal = null;
        let showFileModal = null;

        onMounted(() => {
            getProcesses();
            getData();
            thisModal = new Modal(convocatoryModal.value);
            showFileModal = new Modal(fileModal.value);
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

        const showModal = (c, data = null, i = null) => {
            clear();
            condition.value = c;
            thisModal.show();
            if(c){
                convocatory.value.id = data.id;
                convocatory.value.name = data.name;
                convocatory.value.factor_item = data.factor_item;
                convocatory.value.automatic_item = data.automatic_item;
                convocatory.value.process_id = data.process_id;
                convocatory.value.process_name = data.process.name;
                convocatory.value.convocatory_relation = data.convocatory_id ? data.process.name + ' - ' + data.convocatory.name: '';
                convocatory.value.start_date = data.start_date;
                convocatory.value.end_date = data.end_date;
                convocatory.value.cepreunu_start_date = data.cepreunu_start_date;
                convocatory.value.cepreunu_end_date = data.cepreunu_end_date;
                convocatory.value.convocatory_id = data.convocatory_id ? data.convocatory_id : '';
                convocatory.value.name_resolution_vacants = data.name_resolution_vacants;
                convocatory.value.url_resolution_vacants = data.url_resolution_vacants;
                convocatory.value.name_resolution_cronogram = data.name_resolution_cronogram;
                convocatory.value.url_resolution_cronogram = data.url_resolution_cronogram;
                convocatory.value.name_resolution_prospect = data.name_resolution_prospect;
                convocatory.value.url_resolution_prospect = data.url_resolution_prospect;
                convocatory.value.state = data.state;
                convocatory.value.indice = i;
            }else{
                convocatory.value.change_file_vacant = true;
                convocatory.value.change_file_cronogram = true;
                convocatory.value.change_file_prospect = true;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            convocatory.value.id = null;
            convocatory.value.name = null;
            convocatory.value.process_id = null;
            convocatory.value.factor_item = null;
            convocatory.value.automatic_item = null;
            convocatory.value.start_date = null;
            convocatory.value.end_date = null;
            convocatory.value.cepreunu_start_date = null;
            convocatory.value.cepreunu_end_date = null;
            convocatory.value.name_resolution_vacants = null;
            convocatory.value.path_resolution_vacants = null;
            convocatory.value.url_resolution_vacants = null;
            convocatory.value.name_resolution_cronogram = null;
            convocatory.value.path_resolution_cronogram = null;
            convocatory.value.url_resolution_cronogram = null;
            convocatory.value.name_resolution_prospect = null;
            convocatory.value.path_resolution_prospect = null;
            convocatory.value.url_resolution_prospect = null;
            convocatory.value.change_file_vacant = false;
            convocatory.value.change_file_cronogram = false;
            convocatory.value.change_file_prospect = false;
            convocatory.value.convocatory_id = '';
            convocatory.value.state = 1;
            convocatory.value.indice = null;
        };

        const getProcesses = () => {
            axios.get("/opening/processes/getDataEnable")
                .then((response) => {
                    processes.value = response.data;
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                });
        };

        const getData = () => {
            showNew.value = false;
            const loader = loading(false, tableContainer.value);
            axios.get("/opening/convocatories/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    convocatories.value = response.data.convocatories.data;
                    convocatoryRelation.value = response.data.convocatory;

                    if(convocatories.value.length && !convocatories.value[0].state) showNew.value = true;

                    updatePagination(response.data.convocatories);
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

        const fileChangedVacant = (e) => {
            convocatory.value.file_vacant = e.target.files[0];
        };

        const fileChangedCronogram = (e) => {
            convocatory.value.file_cronogram = e.target.files[0];
        };

        const fileChangedProspect = (e) => {
            convocatory.value.file_prospect = e.target.files[0];
        };

        const dateFormat = (date, format) => {
            return moment(date).format(format);
        };

        const store = () => {
            let data = convocatory.value;
            const loader = loading(false, formContainer.value);
            data['_method'] = '';
            axios.post("/opening/convocatories", data, {headers : {'content-type': 'multipart/form-data'}})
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

        const showFile = (convocatory) => {
            // this.form.path_resolution_vacants = convocatory.path_resolution_vacants;
            let oldEmbed = document.getElementById('embed_file');
            let newEmbed = oldEmbed.cloneNode(true);
            newEmbed.src = convocatory.url_resolution_vacants;
            oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
            showFileModal.show();
        };

        const update = () => {
            let data = convocatory.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios.post("/opening/convocatories/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
            axios.post("/opening/convocatories/search", {name: searchData.value})
                .then((response) => {
                    convocatories.value = response.data.data;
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
                        .delete("/opening/convocatories/" + id)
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
            processes,
            convocatories,
            convocatoryRelation,
            convocatory,
            searchData,
            pagination,
            query,
            errors,
            convocatoryModal,
            fileModal,
            thisModal,
            showFileModal,
            showNew,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            showFile,
            clear,
            dateFormat,
            getData,
            fileChangedVacant,
            fileChangedCronogram,
            fileChangedProspect,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
