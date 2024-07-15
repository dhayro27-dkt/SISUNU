<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Proceso de admisión {{process.name}} / {{ redistributed ? 'Redistribución de vacantes' : 'Vacantes Generales' }}</strong></h3>
            </div>
        </div>

        <div class="row d-flex align-items-center" v-if="process.state">
            <div class="col d-flex align-items-center justify-content-between">
                <div data-bs-toggle="popover" data-bs-content="Descargar formato Excel" data-bs-placement="top" class="d-inline-block me-2">
                    <a href="/opening/processes/vacancies/export-format">
                        <i class="fa fa-file-excel fa-3x" style="color: #17A589;"></i>
                    </a>
                </div>
                <div class="d-inline-block w-75">
                    <input class="form-control" type="file" @change="uploadFile">
                </div>
            </div>
            <div class="col d-flex justify-content-end">
                <!-- <button class="btn btn-danger" :disabled="loading" @click="destroy()">
                    <i class="fas fa-remove"></i>
                    &nbsp;ELIMINAR
                </button> -->
                &nbsp;&nbsp;
                <button class="btn btn-primary" :disabled="loading" @click="store()" v-if="process.state">
                    <i class="fas fa-save"></i>
                    &nbsp;GUARDAR
                </button>
            </div>
        </div>
        <hr />
        <div  v-if="loading" class="d-flex justify-content-center">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        </div>
        <div class="card" v-else>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12 text-end">
                        <a :href="'/opening/processes/' + process.id + '/vacancies/' + (redistributed ? 0 : 1)">
                            {{ redistributed ? 'Vacantes Generales' : 'Redistribución de vacantes' }}
                        </a>
                    </div>
                </div>
                <div class="table-responsive" ref="tableContainer">
                    <table class="table table-bordered table-responsive text-center w-100 d-print-block d-print-table">
                        <thead>
                            <tr>
                                <th scope="col" rowspan="2">
                                    UNU
                                </th>
                                <th scope="col" rowspan="2" height="150px">
                                    <p class="verticalText" style="padding: 0; margin: 0;">CARRERAS PROFESIONALES</p>
                                </th>
                                <th scope="col" rowspan="2" class="table-warning">
                                    <span class="verticalText">TOTAL</span>
                                </th>
                                <th scope="col" :colspan="count_modalities">
                                    MODALIDADES DE ADMISIÓN
                                </th>
                            </tr>
                            <tr>
                                <th scope="col" v-for="(modality, index) in modalities" @click="notModality(modality.id)" class="handMouse" :class="{'table-danger': !modality.active}" :key="index" data-bs-toggle="popover" :data-bs-content="modality.name" data-bs-placement="top">
                                    <label class="handMouse">{{ modality.code }}</label>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(headquarter, ih) in vacants">
                                <tr v-for="(vacant, index) in headquarter" :key="index">
                                    <th scope="row" :rowspan="vacant.careers_count" v-if="vacant.careers_count != 0">
                                        {{ vacant.headquarter_name }}
                                    </th>
                                    <th class="handMouse" @click="notCareer(ih, vacant.career_id)" :class="{'table-danger': !vacant.active}"  data-bs-toggle="popover" :data-bs-content="vacant.career_name" data-bs-placement="left">
                                        <label class="handMouse">{{ vacant.career_code }}</label>
                                    </th>
                                    <td class="table-warning" :class="{'table-danger': !vacant.active}">
                                        <input type="text" :value="vacant.career_total" class="form-control form-control-green" disabled="">
                                    </td>
                                    <template v-for="(modality, ind) in vacant.modalities" :key="ind">
                                        <td :class="{'table-danger': (!modalities[ind].active || !vacant.active)}">
                                            <input type="text" v-model="modality.total" class="form-control input" :title="vacant.career_name"
                                                :class="{'form-control-green': (!modalities[ind].active || modality.total || !vacant.active), 'form-control-red': (modalities[ind].active && !modality.total && vacant.active)}"
                                                :disabled="!process.state || !modalities[ind].active || !vacant.active" @keyup="controlField(ih, index, ind)"
                                                @click="controlField(ih, index, ind)" @blur="controlField(ih, index, ind, 1)" @keydown="eventKeyDown"
                                                @keypress.enter="store()" data-bs-trigger="click" data-bs-toggle="popover" :data-bs-title="vacant.careers_name"
                                                :data-bs-content="modality.name" data-bs-placement="top">
                                        </td>
                                    </template>
                                </tr>
                            </template>
                            <tr>
                                <th class="table-warning" colspan="2">
                                    TOTAL
                                </th>
                                <th class="table-warning">
                                    <input type="text" :value="totalVacants" class="form-control form-control-green" disabled="" style="font-weight: bold">
                                </th>
                                <template v-for="(modality, m) in modalities" :key="m">
                                    <td class="table-warning" :class="{'table-danger': !modality.active}">
                                        <input type="text" :value="modality.total" class="form-control form-control-green" disabled="">
                                    </td>
                                </template>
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
import { Popover } from "bootstrap";

export default {
    name: "ProcessVacancyComponent",
    props: {
        process: Object,
        redistributed: Number
    },
    setup(props) {
        const vacants = ref([]);
        const modalities = ref([]);
        const count_modalities = ref(0);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const loading = ref(1);

        onMounted(async () => {
            await getData();
            new Popover(document.body, {
                selector: "[data-bs-toggle='popover']",
                trigger: 'focus hover',
            });
        });

        const totalVacants = computed(() => {
    		let headquarters = vacants.value;
    		let careers;
    		let mods;
    		let total = 0;
    		let allTotal = parseInt(0) || 0;
    		let dataModalities = modalities.value;

    		for(let m in dataModalities){
    			dataModalities[m].total = parseInt(0) || 0;
    		}

    		for(let h in headquarters){

    			careers = headquarters[h];

	    		for(let c in careers){
	    			mods = careers[c].modalities;
	    			total = parseInt(0) || 0;

					for(let m in mods){
						total += parseInt(mods[m].total) || 0;
						dataModalities[m].total += parseInt(mods[m].total) || 0;
					}

					headquarters[h][c].career_total = total;
					allTotal += parseInt(total) || 0;
				}

	    	}

            modalities.value = dataModalities;
            vacants.value = headquarters;

			return allTotal;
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

        const notyfError = (error = "Sucedió un error...") => {
            notyf.error({
                message: error,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const getData = async () => {
            loading.value = 1;
	  		await axios.get('/opening/processes/'+props.process.id+'/vacancies/' + props.redistributed + '/alldata/')
				 .then(response => {
				 	vacants.value = response.data.vacants;
				 	modalities.value = response.data.modalities;
				 	count_modalities.value = response.data.count_modalities;
                    loading.value = 0;
				 })
				 .catch(e => {
				 	console.log(e);
                    loading.value = 0;
				 })
        };

        const notModality = (m) => {
            if(!props.process.state) return;

			let headquarters = vacants.value;
			let careers;
			modalities.value[m].active = !modalities.value[m].active;

			for(let i in headquarters){
				careers = headquarters[i];
				for(let c in careers) careers[c].modalities[m].total = 0;
			}

		};

		const notCareer = (h, c) => {
            if(!props.process.state) return;
            
			let careers = vacants.value[h][c];

			careers.active = !careers.active;

			for(let i in careers.modalities){
				careers.modalities[i].total = 0;
			}
		};

        const controlField = (ih, index, ind, i = 0) => {
            let number = vacants.value[ih][index]['modalities'][ind].total;
            if(isNaN(number)) vacants.value[ih][index]['modalities'][ind].total = null;

            if(i){
                if(number == 0 || number == null) vacants.value[ih][index]['modalities'][ind].total = 0;
            }else{
                if(number == 0 || number == null) vacants.value[ih][index]['modalities'][ind].total = null;
            }
        }

        const eventKeyDown = (e) => {
            if(e.keyCode == 37) moveFocus(e, -1);
            if(e.keyCode == 38) moveFocus(e, -count_modalities.value);
            if(e.keyCode == 39) moveFocus(e, 1)
            if(e.keyCode == 40) moveFocus(e, count_modalities.value);
        }

        const moveFocus = (event, to) => {
            let list = document.getElementsByClassName('input');
            let index = Array.prototype.indexOf.call(list, event.target);
            index = Math.max(0,index + to);
            list[index].focus();
        }

        const uploadFile = (e) => {
            let file = e.target.files[0];
            if(file){
                loading.value = 1;
                axios.post("/opening/processes/"+ props.process.id +"/vacancies/upload", 
                            {'file': file, 'redistributed': props.redistributed}, 
                            {headers : {'content-type': 'multipart/form-data'}
                    })
                    .then((response) => {
                        vacants.value = response.data.vacants;
                        modalities.value = response.data.modalities;
                        count_modalities.value = response.data.count_modalities;
                        loading.value = 0;
                    })
                    .catch((error) => {
                        if (error.response.status === 422) errors.value = error.response.data.errors;
                        else notyfError();
                        loading.value = 0;
                    });
            }
        };

        const store = () => {
            Swal.fire({
			  	title: 'Seguro que desea guardar?',
			  	text: "No podrás revertir esto!",
			  	icon: 'warning',
			  	showCancelButton: true,
                cancelButtonColor: "#909497",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#17A589",
                confirmButtonText: "Confirmar",
	  		}).then((result) => {
	  		  	if (result.value) {
					loading.value = 1;
					axios.post('/opening/processes/'+props.process.id+'/vacancies', {
					    vacants: vacants.value,
                        modalities: modalities.value,
                        headquarters: vacants.value,
                        redistributed: props.redistributed,
					})
					.then((response) => {
                        getData();
						notyfSuccess(response.data);
						loading.value = 0;
					})
					.catch(function (error) {
						notyfError(error.response.data.message);
						loading.value = 0;
					});
				}
			})
        };

        const update = () => {
        };

        const search = () => {
        };

        const destroy = () => {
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
                    loading.value = 1;
					axios.delete('/opening/processes/'+props.process.id+'/vacancies')
					.then(function (response) {
						Swal.fire(
			              	'Genial!',
			              	'Se guardo con éxito!',
			              	'success'
			            )
						getData();
						loading.value = 1;
					})
					.catch(function (error) {
						Swal.fire(
			              	'Error!',
			              	'Algo salio mal, intente nuevamente mas tarde.',
			              	'error'
			            )
						loading.value = 1;
					});
                }
            });
        };

        return {
            totalVacants,
            vacants,
            modalities,
            count_modalities,
            query,
            errors,
            condition,
            formContainer,
            tableContainer,
            loading,
            eventKeyDown,
            notyfError,
            getData,
            controlField,
            notModality,
            notCareer,
            uploadFile,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>

<style lang="css" scoped>
	.table > tbody > tr > td,  .table > thead > tr > th, .table > tbody > tr > th{
    	vertical-align: middle;
  	}

  	.form-check-label{
		cursor: pointer;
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

	.handMouse{
		cursor:pointer;
	}

  	.table-danger .form-control-green{
  		background: #F7C6C5 !important;
  	}

  	.verticalText {
		writing-mode: vertical-lr;
		transform: rotate(180deg);
	}

	.table-warning .form-control-green{
		background: #FFFACC;
		border: 2px solid #45B39D;
	}

    .tooltip.bs-tooltip-top .tooltip-arrow::before {
        border-top-color: #2f4fff !important;
    }


</style>

<style>
    .popover-header{
        background-color: #76D7C4 !important;
        color: #0E6251;
    }

    .popover{
        border: #1ABC9C 2px solid !important;
    }

    .bs-popover-top > .popover-arrow::after, .bs-popover-auto[data-popper-placement^=top] > .popover-arrow::after {
        border-top-color: #1ABC9C;
    }

    .bs-popover-start > .popover-arrow::after, .bs-popover-auto[data-popper-placement^=left] > .popover-arrow::after {
        border-left-color: #1ABC9C;
    }

</style>
