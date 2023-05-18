<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Fotos</strong></h3>
            </div>
        </div>

        <hr />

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
                        <vue-dropzone ref="dropzone" id="dropzone" :options="dropzoneOptions" @vdropzone-complete="afterComplete"></vue-dropzone>
                        <!-- <DropzoneComponent url="/opening/photos"/> -->
                        <!-- <DropZone
                            :maxFiles="Number(10000000000)"
                            url="http://localhost:5000/item"
                            :uploadOnDrop="true"
                            :multipleUpload="true"
                            :parallelUpload="3"
                            :acceptedFiles="['jpg']"
                        /> -->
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
import vue2Dropzone from 'vue2-dropzone';
import 'vue2-dropzone/dist/vue2Dropzone.min.css';

// import DropzoneComponent from "../../partials/DropzoneComponent.vue";

export default {
    name: "PostulantComponent",
    component: {
        // DropzoneComponent
        vueDropzone: vue2Dropzone
    },
    setup() {

        const tableContainer = ref(null);
        const $loading = useLoading();
        const errors = ref({});
        const photos = ref([]);

        const dropzoneOptions = {
            url: '/api/fotos/store',
            thumbnailWidth: 150,
            maxFilesize: 0.5,
            headers: {
                'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content
            },
            dictDefaultMessage: "Arrastre una imagen al recuadro para subirlo",
            acceptedFiles: "image/.jpg,.JPG",
            maxFilesize: 0.3,
            // paramName: '' // nombre del imput file
            addRemoveLinks: false,
        }

        onMounted(() => {
            getData();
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

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };
        
        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get('')
                .then((response) => {
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getPhotos = () => {
            photos.value = [];
            axios
            .get('/api/fotos/all')
            .then(response => (photos.value = response.data))
            .catch(error => console.log(error))
        };

        const afterComplete = (file) => {
            getPhotos();
        };

        return {
            tableContainer,
            photos,
            dropzoneOptions,
            afterComplete,
        };
    },
};
</script>
