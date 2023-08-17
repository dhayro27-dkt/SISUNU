<template>
    <div>
        <p><strong class="text-intense-green">ENTREGA DE DOCUMENTOS</strong></p>
        <div class="card">
            <form @submit.prevent="onSubmit()">
                <div class="card-body">
                    <div class="row" v-if="data.length">
                        <div class="py-2">
                            <strong>Por favor ingrese los documentos solicitados en formato PDF:</strong>
                        </div>
                        <div class="mt-3 mb-3" v-for="(req, i) in data" :key="i">
                            <div class="px-2" style="border: 1px solid #45B39D;">
                                <label :for="'file'+i" style="cursor: pointer;" class="mb-1 mt-3"><strong>{{ req.requirement_name }} <span class="isrequired" v-if="req.is_required"> (Obligatorio)</span> </strong></label>
                                <div class="input-group mb-3">
                                    <div>
                                        <label :for="'file'+i" class="upload-file">
                                            <i class="fas fa-cloud-upload-alt"></i> Subir archivo
                                        </label>
                                        <input class="form-control d-none" type="file" :id="'file'+i" accept="application/pdf" @change="((event) => uploadFile(event, i))">
                                    </div>
                                </div>
                            </div>
                            <div class="py-2 px-3" style="border: 1px solid #45B39D; border-style: dotted; background: #D0ECE7; border-radius: 0 0 10px 10px;">
                                <strong>Archivo:</strong> <span v-text="req.file_name"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="pt-2 pb-4">
                            <strong>Los documentos solicitados deben ser entregados de manera presencial en la Dirección de admisión.</strong>
                        </div>
                    </div>
                    <div class="text-center" v-if="showError">
                        <p style="color: red;">Ingresa todos los datos solicitados</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'admission-step-five'}"><i class="fas fa-arrow-circle-left"></i> Anterior</router-link>
                        <button type="submit" class="btn bg-green">Continuar <i class="fas fa-arrow-circle-right"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>

import { ref, onMounted, computed } from "vue";
import { useStore } from "vuex";
import { useRoute, useRouter } from "vue-router";

export default {
    name: 'StepSixView',
    setup(){
        const store = useStore();
        const route = useRoute();
        const router = useRouter();

        const modeParam = ref({
            mode: route.params.mode,
            type: route.params.type
        });

        const data_stepsix = computed(() => store.state.data_stepsix);
        const data = ref([]);

        const showError = ref(false);

        onMounted(() => {
            store.dispatch("getStepNow", 6);
            data.value = data_stepsix.value;
        });

        const uploadFile = (event, i) => {
            let file = event.target.files[0];

            if(file){
                if(file.type === "application/pdf"){
                    let reader = new FileReader();
                    reader.onloadend = (file) => {
                        data.value[i].file = reader.result;
                    }
                    reader.readAsDataURL(file);

                    data.value[i].file_name = file.name;
                }
            }
        }

        const onSubmit = () => {

            showError.value = false;

            for(let i in data.value){
                if(!data.value[i].file && data.value[i].is_required) {
                    showError.value = true;
                    break;
                }
            }

            if(!showError.value){
                store.dispatch('getNextStepSeven', {data: data.value});
                router.push({ name: 'admission-step-seven', params: { mode: modeParam.value.mode, type: modeParam.value.type } });
            }
        }

        return {
            data,
            showError,
            uploadFile,
            onSubmit
        };
    }
}
</script>

<style scoped>
    label{
        color: #044839;
    }
    
    .bg-blue{
        background: #2471A3;
        color: #fff;
    }

    .bg-blue:hover{
        background: #2980B9;
        color: #fff;
    }

    .card, .card-header{
        border-radius: 0;
    }

    .card{
        border: 1px solid #73C6B6;
        border-radius: 4px;
        box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
        background: #73C6B6;
    }

    .upload-file{
        cursor: pointer;
        background: #E74C3C;
        border-radius: 5px;
        padding: 5px;
        color: #fff;
    }

    .upload-file:hover{
        opacity: .9;
    }
</style>
