<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Lugares de inscripción</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-primary" @click="showModal(0)">
                            <i class="fas fa-circle-plus"></i>
                            AGREGAR
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered">
                        <thead>
                            <tr class="text-center" style="vertical-align: middle;">
                                <th rowspan="2"></th>
                                <th rowspan="2">Lugar de inscripción</th>
                                <th rowspan="2">Lugar de Examen</th>
                                <th colspan="2">Fecha de Inscripción</th>
                                <th colspan="2">Horario de inscripción</th>
                                <th rowspan="2">Días de inscripción</th>
                                <th rowspan="2">Inscripción</th>
                                <th rowspan="2" colspan="3">Acciones</th>
                            </tr>
                            <tr class="text-center" style="vertical-align: middle;">
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr v-for="(p, i) in data" :key="i">
                                <td class="table-action">
                                    <i class="fas fa-circle" :style="{color: stateColor[p.state_inscription]}"></i>
                                </td>
                                <td>{{ p.place.name }}</td>
                                <td>{{ p.exam_place.name }}</td>
                                <td>{{ dateFormat(p.start_date, 'DD/MM/YYYY') }}</td>
                                <td>{{ dateFormat(p.end_date, 'DD/MM/YYYY') }}</td>
                                <td>{{ p.start_time }}</td>
                                <td>{{ p.end_time }}</td>
                                <td>{{ getDayNames(p.days) }}</td>
                                <td>{{ p.inscription_type == 1 ? 'Presencial' : (p.inscription_type == 2 ? 'Virtual' : (p.inscription_type == 3 ? 'Presencial y Virtual' : '')) }}</td>
                                <td class="table-action">
                                    <a
                                        href="#"
                                        title="Editar"
                                        @click.prevent="
                                            showModal(1, p, i)
                                        "
                                    >
                                        <vue-feather
                                            type="edit-2"
                                        ></vue-feather>
                                    </a>
                                </td>
                                <td class="table-action">
                                    <a
                                        href="#"
                                        title="Eliminar"
                                        @click.prevent="
                                            destroy(p.id)
                                        "
                                    >
                                        <vue-feather
                                            type="trash"
                                        ></vue-feather>
                                    </a>
                                </td>
                            </tr>
                            <tr v-if="data.length == 0">
                                <td colspan="14" class="text-center">No se encontró ningún registro...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <strong>Leyenda:</strong>
                <hr>
                <div class="d-flex justify-content-between">
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[1]}"></i> Inscripción
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[5]}"></i> Esperando fechas
                    </div>
                    <div>
                        <i class="fas fa-circle" :style="{color: stateColor[0]}"></i> Culminado
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="placeIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" aria-labelledby="placeModalLabel" ref="placeModal" >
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
                            <h5 class="modal-title" id="placeModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} {{condition ? '('+place.name+')' : ' lugar de Inscripción'}}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12" v-if="!condition">
                                    <label for="places" class="form-label">Lugares de inscripción</label>
                                    <v-select multiple :options="cmPlaces" v-model="place.places" label="name" index="id" :class="{ 'is-invalid': errors.places }"></v-select>
                                    <div class="invalid-feedback" v-if="errors.places">
                                        {{ errors.places[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="exam_place_id" class="form-label">Lugar de examen</label>
                                    <select class="form-select" v-model="place.exam_place_id"  :class="{ 'is-invalid': errors.exam_place_id }">
                                        <option v-for="(p, i) in places" :value="p.id" :key="i">{{ p.name }}</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.exam_place_id">
                                        {{ errors.exam_place_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="inscription_type" class="form-label">Tipo de Inscripción</label>
                                    <select class="form-select" v-model="place.inscription_type"  :class="{ 'is-invalid': errors.inscription_type }">
                                        <option value="1">Presencial</option>
                                        <option value="2">Virtual</option>
                                        <option value="3">Presencial y Virtual</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.inscription_type">
                                        {{ errors.inscription_type[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_date" class="form-label">Fecha de Inicio</label>
                                    <input type="date" v-model="place.start_date" class="form-control" id="start_date" :class="{ 'is-invalid': errors.start_date }" :max="place.end_date"/>
                                    <div class="invalid-feedback" v-if="errors.start_date">
                                        {{ errors.start_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_date" class="form-label">Fecha de Finalización</label>
                                    <input type="date" v-model="place.end_date" class="form-control" id="end_date" :class="{ 'is-invalid': errors.end_date }" :min="place.start_date"/>
                                    <div class="invalid-feedback" v-if="errors.end_date">
                                        {{ errors.end_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="start_time" class="form-label">Hora de inicio</label>
                                    <input type="time" v-model="place.start_time" class="form-control" id="start_time" :class="{ 'is-invalid': errors.start_time }" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.start_time">
                                        {{ errors.start_time[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="end_time" class="form-label">Hora de finalización</label>
                                    <input type="time" v-model="place.end_time" class="form-control" id="end_time" :class="{ 'is-invalid': errors.end_time }" step="1"/>
                                    <div class="invalid-feedback" v-if="errors.end_time">
                                        {{ errors.end_time[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="days" class="form-label">Dias disponibles</label>
                                    <select class="form-select" v-model="place.days"  :class="{ 'is-invalid': errors.days }" multiple style="height: 140px;">
                                        <option value="Monday">Lunes</option>
                                        <option value="Tuesday">Martes</option>
                                        <option value="Wednesday">Miércoles</option>
                                        <option value="Thursday">Jueves</option>
                                        <option value="Friday">Viernes</option>
                                        <option value="Saturday">Sábado</option>
                                        <option value="Sunday">Domingo</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.days">
                                        {{ errors.days[0] }}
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

    </div>
</template>

<script>
    import { ref, onMounted, computed } from "vue";
    import { useLoading } from "vue-loading-overlay";
    import { Modal } from "bootstrap";
    import moment from 'moment';

    export default {
        name: "ConvocatoryModalityPlaceComponent",
        props: {
            simulacrum_id: Number
        },
        setup(props) {
            const data = ref([]);
            const bgBadge = ref(['badge-primary-light', 'badge-success-light', 'badge-info-light', 'badge-secondary-light', 'badge-warning-light', 'badge-dark-light']);
            const places = ref([]);
            const place = ref({
                id: null,
                name: null,
                start_date: null,
                end_date: null,
                start_time: null,
                end_time: null,
                inscription_type: null,
                days: [],
                simulacrum_id: props.simulacrum_id,
                places: null,
                exam_place_id: null,
                created_at: null,
                updated_at: null,
                indice: null,
            });

            const dayNames = {
                'Monday': 'Lunes',
                'Tuesday': 'Martes',
                'Wednesday': 'Miércoles',
                'Thursday': 'Jueves',
                'Friday': 'Viernes',
                'Saturday': 'Sábado',
                'Sunday': 'Domingo'
            };

            const query = ref("");
            const errors = ref({});
            const condition = ref(null); /* 1: edit; 2: save */
            const formContainer = ref(null);
            const tableContainer = ref(null);
            const $loading = useLoading();
            const placeModal = ref(null);

            const stateColor = ref(['#CB4335', '#1D8348', '#283747']);

            let thisModal = null;

            onMounted(() => {
                getData();
                getplaces();
                thisModal = new Modal(placeModal.value);
            });

            const cmPlaces = computed(() => {
                let p = places.value;
                let d = data.value;

                let newPlaces = [];
                for(let el1 of p){
                    let bool = true;
                    for(let el2 of d){
                        if(el1.id == el2.place_id){
                            bool = false;
                            break;
                        }
                    }
                    if(bool) newPlaces.push(el1);
                }

                return newPlaces;
            });

            const getDayNames = (days) => {
                if (!days) {
                    return '';
                }
                const dayArray = days.split(',').map(day => day.trim());
                const dataDays = dayArray.map(day => dayNames[day]);
                return dataDays.join(', ');
            }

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
                    place.value.id = data.id;
                    place.value.name = data.place.name;
                    place.value.exam_place_id = data.exam_place_id;
                    place.value.places = data.places;
                    place.value.start_date = data.start_date;
                    place.value.end_date = data.end_date;
                    place.value.start_time = data.start_time;
                    place.value.end_time = data.end_time;
                    place.value.inscription_type = data.inscription_type;
                    place.value.state_time_inscription = data.state_time_inscription;
                    place.value.state_inscription = data.state_inscription;
                    place.value.days = data.days.split(',');
                    place.value.indice = i;
                }
            };

            const clear = () => {
                condition.value = null;
                errors.value = {};
                place.value.name = null;
                place.value.start_date = null;
                place.value.end_date = null;
                place.value.start_time = '07:00:00';
                place.value.end_time = '23:59:59';
                place.value.inscription_type = null;
                place.value.state_time_inscription = null;
                place.value.state_inscription = null;
                place.value.days = null;
                place.value.exam_place_id = null;
                place.value.indice = null;
            };

            const dateFormat = (date, format) => {
                return moment(date).format(format);
            };

            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios
                    .get(
                        "/opening/convocatories/simulacrums/"+props.simulacrum_id+"/places/alldata"
                    )
                    .then((response) => {
                        data.value = response.data;
                        console.log(data.value);
                        loader.hide();
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loader.hide();
                    });
            };

            const getplaces = () => {
                axios
                    .get("/registers/places/get-data-enable")
                    .then((response) => {
                        places.value = response.data;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                    });
            }

            const store = () => {
                const loader = loading(false, formContainer.value);
                axios
                .post("/opening/convocatories/simulacrums/places", place.value)
                .then((response) => {
                    clear();
                    getData();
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
                const loader = loading(null, formContainer.value);
                axios
                    .put("/opening/convocatories/simulacrums/"+place.value.id+"/places", place.value)
                    .then((response) => {
                        clear();
                        getData();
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
                        axios.delete("/opening/convocatories/simulacrums/"+id+"/places")
                        .then(response => {
                            clear();
                            getData();
                            notyfSuccess(response.data.message);
                            loader.hide();
                        }).catch(e => {
                            notyfError();
                            loader.hide();
                        })
                    }
                });
            };

            return {
                stateColor,
                dayNames,
                data,
                places,
                cmPlaces,
                place,
                query,
                errors,
                placeModal,
                thisModal,
                condition,
                formContainer,
                tableContainer,
                bgBadge,
                getDayNames,
                notyfError,
                showModal,
                clear,
                dateFormat,
                getData,
                store,
                update,
                destroy,
            };
        },
    };
</script>

