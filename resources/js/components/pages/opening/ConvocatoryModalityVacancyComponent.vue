<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header mb-0">
                <h5 class="card-title mb-0">Vacantes</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4" v-if="!modality.culminated_evaluation">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" @click="store()" v-if="totalVacancies.bool">
                            <i class="fas fa-circle-plus"></i>
                            GUARDAR
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-responsive text-center d-print-block d-print-table">
				  	<thead>
					    <tr>
					      	<th scope="col" rowspan="2">
					      		UNU
					      	</th>
					      	<th scope="col" rowspan="2">
					      		<p style="padding: 0; margin: 0;">CARRERAS PROFESIONALES</p>
					      	</th>
					      	<th scope="col">
					      		MODALIDAD DE ADMISIÓN
					      	</th>
					    </tr>
					    <tr>
					      	<th>
                                {{ modality.name }}
                            </th>
					    </tr>
				  	</thead>
				  	<tbody>
                        <template v-for="(headquarter, i) in vacants" :key="i">
                            <tr>
                                <th scope="row" :rowspan="headquarter.careers_count + 1">
                                    {{ headquarter.headquarter_name }}
                                </th>
                            </tr>
                            <tr v-for="(career, j) in headquarter.careers" :key="j">
                                <td style="text-align: right">{{ career.career_name }}</td>
                                <td>
                                    <input type="text" v-model="career.total" class="form-control input text-center" :class="{'form-control-red': career.required, 'form-control-green': (!career.required && career.total > 0)}" @keypress.enter="store()" @keyup="controlField(i, j)" @click="controlField(i, j)" @blur="controlField(i, j, 1)" @keydown="eventKeyDown" :disabled="modality.culminated_evaluation">
                                </td>
                            </tr>
                        </template>
                        <tr>
                            <th class="table-warning" colspan="2">
                                TOTAL
                            </th>
                            <th class="table-warning">
                                <input type="text" v-model="totalVacancies.total" class="form-control text-center" disabled="" style="font-weight: bold">
                            </th>
                        </tr>
				  	</tbody>
				</table>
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
        name: "ConvocatoryModalityVacancyComponent",
        props: {
            modality: Object
        },
        setup(props, context) {
            const vacants = ref([]);
            const pagination = ref({
                current_page: null,
                last_page: null,
                path: null,
                from: null,
                to: null,
                total: null,
            });
            const query = ref("");
            const errors = ref({});
            const formContainer = ref(null);
            const tableContainer = ref(null);
            const $loading = useLoading();

            onMounted(() => {
                getData();
            });

            const totalVacancies = computed(() => {
                let headquarters = vacants.value;
                let careers;
                let allTotal = parseInt(0) || 0;
                let bool = true;
                for(let h in headquarters){
                    careers = headquarters[h]['careers'];
                    for(let c in careers){
                        let total = parseInt(careers[c]['total']) || 0;
                        let max = parseInt(careers[c]['max']) || 0;
                        if(total > max) {
                            careers[c]['required'] = 1;
                            if(bool) bool = false;
                        }else{
                            careers[c]['required'] = 0;
                            allTotal += total;
                        }
                    }
                }
                return {
                    'total': allTotal,
                    'bool': bool
                };
            });

            const controlField = (i, j, bool = 0) => {
                let number = vacants.value[i]['careers'][j].total;
                if(isNaN(number)) vacants.value[i]['careers'][j].total = null;

                if(bool){
                    if(number == 0 || number == null) vacants.value[i]['careers'][j].total = 0;
                }else{
                    if(number == 0 || number == null) vacants.value[i]['careers'][j].total = null;
                }
            }

            const eventKeyDown = (e) => {
                if(e.keyCode == 38) moveFocus(e, -1);
                if(e.keyCode == 40) moveFocus(e, 1);
            }

            const moveFocus = (event, to) => {
                let list = document.getElementsByClassName('input');
                let index = Array.prototype.indexOf.call(list, event.target);
                index = Math.max(0,index + to);
                list[index].focus();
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

            const notyfError = (text = "Sucedió un error...") => {
                notyf.error({
                    message: text,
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

            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios.post("/opening/processes/modality/vacancies/getalldata", props.modality)
                    .then((response) => {
                        vacants.value = response.data;
                        loader.hide();
                    }).catch((error) => {
                        notyfError();
                        loader.hide();
                    });
            };

            const store = () => {
                const loader = loading(false, formContainer.value);
                axios
                .post("/opening/convocatories/modalities/"+props.modality.cm_id+"/vacancies", {'vacants': vacants.value})
                .then((response) => {
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
            };

            const update = () => {
                const loader = loading(null, formContainer.value);
                axios
                    .put("/opening/convocatories/modalities/"+place.value.id+"/places", vacants.value)
                    .then((response) => {
                        clear();
                        getData();
                        notyfSuccess(response.data.message);
                        loader.hide();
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
                        axios.delete("/opening/convocatories/modalities/"+id+"/places")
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
                vacants,
                totalVacancies,
                pagination,
                query,
                errors,
                formContainer,
                tableContainer,
                notyfError,
                controlField,
                eventKeyDown,
                getData,
                store,
                update,
                destroy,
            };
        },
    };
</script>

<style scoped>

    .table > tbody > tr > td,  .table > thead > tr > th, .table > tbody > tr > th{
    	vertical-align: middle;
  	}

    .form-control{
        padding: 0 1px;
    }

    .form-control-green{
  		background: #E8F8F5;
  		border-color: #45B39D;
  		padding: 0 1px;
  		text-align: center;
  		min-width: 30px;
  	}

  	.form-control-green:hover, .form-control-green:focus{
  		background: #fff;
  		border-color: #45B39D;
  	}

    .form-control-red{
  		background: #FDEDEC;
  		border-color: #F1948A;
  		padding: 0 1px;
  		text-align: center;
  		min-width: 30px;
  	}

    .form-control-red:hover, .form-control-red:focus{
  		background: #FADBD8;
  		border-color: #F1948A;
  	}
</style>

