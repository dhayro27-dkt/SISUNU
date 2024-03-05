<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="formContainer">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Renuncia de la inscripción</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="mt-3 col-md-12">
                                <label class="form-label" for="file_renounce">Documento de renuncia</label>
                                <input type="file" class="form-control" id="file_renounce" :class="{ 'is-invalid': errors.file_renounce }" @change="fileChanged()">
                                <div class="invalid-feedback" v-if="errors.file_renounce">
                                    {{ errors.file_renounce[0] }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        <button class="btn btn-danger" @click="store()">Renunciar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "PostulantChangeCareerComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number,
        convocatory_modality_id: Number,
    },
    setup(props) {
        const data = ref({
            file_renounce: null,
        });

        const tableContainer = ref(null);

        const $loading = useLoading();
        const errors = ref({});

        onMounted(async () => {
            const loader = loading(false, tableContainer.value);
            loader.hide();
        });

        const loading = (fullpage, container = null) => {
            return $loading.show({
                loader: "bars",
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

        const notyfError = (message = "Sucedió un error...") => {
            notyf.error({
                message: message,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const fileChanged = (e) => {
            data.value.file_renounce = e.target.files[0];
        };

        const store = () => {
            Swal.fire({
                title: "Seguro que desea renunciar?",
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
                    const loader = loading(false, formContainer.value);
                    axios.post("/opening/convocatories", data.value, {headers : {'content-type': 'multipart/form-data'}})
                        .then((response) => {
                            notyfSuccess(response.data.message);
                            loader.hide();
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
            data,
            errors,
            tableContainer,
            fileChanged,
            store,
        };
    },
};
</script>
