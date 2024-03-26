<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Fotos</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-12">
                                <h5 class="card-title mb-0">Subir Fotos</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="dropzone-uploader">
                            <div ref="dropzoneRef" class="dropzone"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-12">
                                <h5 class="card-title mb-0">Fotos de postulantes / participantes</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-center">
                            <div v-for="(p, i) in photos" class="image-container" :key="i">
                                <vue-feather
                                    class="table-action"
                                    type="x-circle"
                                    style="cursor: pointer;"
                                    @click="removeImage(p.name)"
                                ></vue-feather>
                                <img :src="p.url" :key="i" alt="Imagen" class="img-thumbnail" width="130" style="margin: 5px;">
                            </div>
                            <span style="color: #808B96" v-if="photos.length == 0">No se encontraron imagenes disponibles</span>
                        </div>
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
    import Dropzone from 'dropzone';

    export default {
        name: "PhotosComponent",
        setup() {
            const dropzoneRef = ref(null);
            const imageData = ref(null);
            const uploadStatus = ref(null);

            const tableContainer = ref(null);
            const $loading = useLoading();
            const errors = ref({});
            const photos = ref([]);

            onMounted(() => {
                getData();
                const myDropzone = new Dropzone(dropzoneRef.value, {
                    url: '/opening/photos/upload',
                    headers: {
                        'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content
                    },
                    acceptedFiles: "image/.jpg,.JPG,.png",
                    thumbnailWidth: 100,
                    thumbnailHeight: 100,
                    dictDefaultMessage: 'Arrastra y suelta la imagen aquí',
                    queuecomplete: () => {
                        // console.log("actualizando fotos");
                        notyfSuccess('Fotos subidas');
                        getData();
                    }
                });

                myDropzone.on('complete', (file) => {
                    if (file.xhr && file.xhr.status === 200) {
                        const response = JSON.parse(file.xhr.response);
                        myDropzone.removeFile(file);
                        // notyfSuccess(response.message);
                        // uploadStatus.value = response.status;
                        // if (uploadStatus.value === 'OK') {
                        //     imageData.value = URL.createObjectURL(file);
                        // }
                    }
                    if (file.xhr && file.xhr.status === 422) {
                        const response = JSON.parse(file.xhr.response);
                        notyfError(response.message);
                    }
                });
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

            const notyfError = (error = "Sucedió un error...") => {
                notyf.error({
                    message: error,
                    position: {
                        x: "right",
                        y: "top",
                    },
                });
            };
            
            const getData = () => {
                const loader = loading(false, tableContainer.value);
                axios.get('/opening/photos/lists')
                    .then((response) => {
                        photos.value = response.data.imageUrls;
                        loader.hide();
                    }).catch((error) => {
                        console.log(error);
                        notyfError();
                        loader.hide();
                    });
            };

            const removeImage = (name) => {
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
                            .delete("/opening/photos/" + name + "/remove-temporary")
                            .then((response) => {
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
            }

            return {
                photos,
                tableContainer,
                dropzoneRef,
                imageData,
                uploadStatus,
                removeImage
            };
        },
    };
</script>

<style scoped>
.image-container {
  position: relative;
  display: inline-block;
}

.table-action {
  position: absolute;
  top: 10px;
  right: 10px;
  color: #566573;
}
</style>