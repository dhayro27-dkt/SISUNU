<template>
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Simulacros de admisión</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-5 mb-4 col-md-6">
                        <button class="btn btn-primary" @click="showModal(0)" v-if="convocatory.state && simulacrums.length == 0">
                            <i class="fas fa-circle-plus"></i>
                            AGREGAR
                        </button>
                    </div>
                </div>
                <div class="table-responsive" ref="tableContainer">
                    <table class="table table-sm table-hover table-bordered">
                        <thead>
                            <tr class="text-center" style="vertical-align: middle;">
                                <th></th>
                                <th>Descripción</th>
                                <th>Lugares de Inscripción</th>
                                <th>Fecha de examen</th>
                                <th>N° Beneficiados</th>
                                <th>Monto de pago</th>
                                <th colspan="3" v-if="convocatory.state">Acciones</th>
                                <th  v-else></th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr v-for="(s, i) in simulacrums" :key="i" :class="{'bgGreenLight': (simulacrum_id == s.id) && stateConfig}">
                                <td class="table-action">
                                    <template v-for="s in s.state">
                                        <i class="fas fa-circle ms-1" v-if="s.value" :style="{color: stateColor[s.code]}" :key="s.code"></i>
                                    </template>
                                </td>
                                <td>{{ s.description }}</td>
                                <td>
                                    <span v-for="(p, j) in s.places" :key="j" class="badge ms-1" :class="bgBadge[j]">{{ p.name }}</span>
                                </td>
                                <td>{{ dateFormat(s.exam_date, 'DD/MM/YYYY') }}</td>
                                <td class="table-action">
                                    {{ s.beneficiaries }}
                                </td>
                                <td class="table-action">
                                    S/ {{ s.amount_format }}
                                </td>
                                <td class="table-action">
                                    <a @click.prevent="changeStateConfigFn(s)">
                                        <vue-feather
                                            type="settings"
                                        ></vue-feather>
                                    </a>
                                </td>
                                <td class="table-action" v-if="convocatory.state">
                                    <a
                                        href="#"
                                        title="Editar"
                                        @click.prevent="showModal(1, s, i)"
                                    >
                                        <vue-feather
                                            type="edit-2"
                                        ></vue-feather>
                                    </a>
                                </td>
                                <td class="table-action" v-if="convocatory.state">
                                    <a
                                        href="#"
                                        title="Eliminar"
                                        @click.prevent="
                                            destroy(s.id)
                                        "
                                    >
                                        <vue-feather
                                            type="trash"
                                        ></vue-feather>
                                    </a>
                                </td>
                            </tr>
                            <tr v-if="simulacrums.length == 0">
                                <td colspan="9">No se encontraron registros</td>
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
                        <i class="fas fa-circle" :style="{color: stateColor[2]}"></i> Evaluación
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
        <div class="modal fade" id="modalityIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" aria-labelledby="simulacrumModalLabel" ref="simulacrumModal" >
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
                            <h5 class="modal-title" id="simulacrumModalLabel">{{ condition ? 'Modificar' : 'Agregar' }} Simulacro de Admisión</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="description" class="form-label">Descripción del Simulacro</label>
                                    <input type="text" v-model="simulacrum.description" class="form-control" id="description" :class="{ 'is-invalid': errors.description }"/>
                                    <div class="invalid-feedback" v-if="errors.description">
                                        {{ errors.description[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="exam_date" class="form-label">Fecha de Examen</label>
                                    <input type="date" v-model="simulacrum.exam_date" class="form-control" id="exam_date" :class="{ 'is-invalid': errors.exam_date }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_date">
                                        {{ errors.exam_date[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="evaluation_formula_id" class="form-label">Formula de evaluación:</label>
                                    <select class="form-select" v-model="simulacrum.evaluation_formula_id"  :class="{ 'is-invalid': errors.evaluation_formula_id }">
                                        <option v-for="(ef, i) in evaluationFormulas" :value="ef.id" :key="i">
                                            PTE = {{ ef.formula }} / (en caso de empate {{ ef.tie_variable ? ' utilizar ' + ef.tie_variable : 'ambos se benefician' }}).
                                        </option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.evaluation_formula_id">
                                        {{ errors.evaluation_formula_id[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="beneficiaries" class="form-label">N° de beneficiarios</label>
                                    <input type="text" v-model="simulacrum.beneficiaries" class="form-control" id="beneficiaries" :class="{ 'is-invalid': errors.beneficiaries }"/>
                                    <div class="invalid-feedback" v-if="errors.beneficiaries">
                                        {{ errors.beneficiaries[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="amount" class="form-label">Monto requerido</label>
                                    <input type="text" v-model="simulacrum.amount" class="form-control" id="amount" :class="{ 'is-invalid': errors.amount }"/>
                                    <div class="invalid-feedback" v-if="errors.amount">
                                        {{ errors.amount[0] }}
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
    import { ref, onMounted } from "vue";
    import { useLoading } from "vue-loading-overlay";
    import { Modal } from "bootstrap";
    import moment from 'moment';

    export default {
        name: "ConvocatorySimulacrumComponent",
        props: {
            convocatory: Object,
            stateConfig: Boolean,
            simulacrum: Object,
        },
        emits: ["changeStateConfig"],
        setup(props, context) {
            const bgBadge = ref(['badge-primary-light', 'badge-success-light', 'badge-info-light', 'badge-secondary-light', 'badge-warning-light', 'badge-dark-light']);
            const simulacrums = ref([]);
            const stateColor = ref(['#CB4335', '#1D8348', '#F1C40F', '#E67E22', '#2E86C1', '#283747']);
            const simulacrum = ref({
                id: null,
                description: null,
                evaluation_formula_id: null,
                exam_date: null,
                beneficiaries: null,
                amount: null,
                convocatory_id: props.convocatory.id,
                places: null,
                state: null,
                created_at: null,
                updated_at: null,
                indice: null,
            });
            const evaluationFormulas = ref([]);
            const query = ref("");
            const errors = ref({});
            const condition = ref(null);
            const formContainer = ref(null);
            const tableContainer = ref(null);
            const $loading = useLoading();
            const simulacrumModal = ref(null);
            const simulacrum_id = ref(props.simulacrum.id);

            let thisModal = null;

            onMounted(() => {
                getData();
                getEvaluationFormulas();
                thisModal = new Modal(simulacrumModal.value);
            });

            const getEvaluationFormulas = () => {
                axios
                    .get("/registers/evaluation-formulas/get-data-enable")
                    .then((response) => {
                        evaluationFormulas.value = response.data;
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                    });
            }

            const changeStateConfigFn = (s) => {
                simulacrum_id.value = s.id;
                context.emit("changeStateConfig", {id: s.id, description: s.description, state: s.state});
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
                if(c === 1){
                    simulacrum.value.id = data.id;
                    simulacrum.value.description = data.description;
                    simulacrum.value.evaluation_formula_id = data.evaluation_formula_id;
                    simulacrum.value.beneficiaries = data.beneficiaries;
                    simulacrum.value.amount = data.amount;
                    simulacrum.value.exam_date = data.exam_date;
                    simulacrum.value.convocatory_id = data.convocatory_id;
                    simulacrum.value.state = data.state;
                    simulacrum.value.indice = i;
                    simulacrum.value.places = data.places;
                }
                
                thisModal.show();
            };

            const clear = () => {
                condition.value = null;
                errors.value = {};
                simulacrum.value.id = null;
                simulacrum.value.description = null;
                simulacrum.value.evaluation_formula_id = null;
                simulacrum.value.beneficiaries = null;
                simulacrum.value.amount = null;
                simulacrum.value.exam_date = null;
                simulacrum.value.convocatory_id = props.convocatory.id;
                simulacrum.value.state = null;
                simulacrum.value.indice = null;
            };

            const dateFormat = (date, format) => {
                return moment(date).format(format);
            };

            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios
                    .get(
                        "/opening/convocatories/"+props.convocatory.id+"/simulacrums/alldata"
                    )
                    .then((response) => {
                        simulacrums.value = response.data;
                        loader.hide();
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loader.hide();
                    });
            };

            const store = () => {
                const loader = loading(false, formContainer.value);
                axios
                .post("/opening/convocatories/"+props.convocatory.id+"/simulacrums", simulacrum.value)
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

            const update = () => {
                const loader = loading(null, formContainer.value);
                axios
                    .put("/opening/convocatories/simulacrums/"+simulacrum.value.id+"/", simulacrum.value)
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
                        axios({
                            method: 'DELETE',
                            url: "/opening/convocatories/" + id + "/simulacrums/delete",
                            data: {
                                payment_type_id: id,
                            }
                        }).then(response => {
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
                evaluationFormulas,
                stateColor,
                simulacrums,
                simulacrum,
                query,
                errors,
                simulacrumModal,
                thisModal,
                condition,
                formContainer,
                tableContainer,
                simulacrum_id,
                bgBadge,
                changeStateConfigFn,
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

<style scoped>
    .bgGreenLight{
        background: #FCF3CF;
    }
</style>

