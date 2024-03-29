<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Fichas de Inscripción</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="row d-flex align-items-center">
                                    <div class="col-md-12">
                                        <h5 class="card-title mb-0">Subir fichas</h5>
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
                    <div class="col-md-12" v-if="users.length > 0">
                        <div class="card">
                            <div class="card-header pb-0">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Usuarios</th>
                                                    <th class="text-center">Fichas no Escaneadas</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(u, i) in users" :key="i" :class="{'users': !u.selected, 'users-select': u.selected}" @click="showEnrollments(i, !u.selected)">
                                                    <td>{{ u.fullname }}</td>
                                                    <td class="text-center">{{ u.total }}</td>
                                                </tr>
                                                <tr>
                                                    <th class="text-end">TOTAL</th>
                                                    <th class="text-center">{{ total }}</th>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row d-flex align-items-center">
                            <div class="col-md-12">
                                <h5 class="card-title mb-0">Fichas faltantes: {{ total_enrollments }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered text-center">
                                <thead style="vertical-align: middle;">
                                    <tr>
                                        <th>Código de Ficha</th>
                                        <th>Usuario</th>
                                        <th>Ver Ficha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(e, i) in enrollments" :key="i">
                                        <td>{{ e.id }}</td>
                                        <td>{{ truncateText(e.user.fullname, 20) }}</td>
                                        <td>
                                            <a :href="'/enrollments/forms/'+e.code" target="_blank">
                                                <i class="fas fa-file-pdf" style="color: #DE3C21;"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="enrollments.length == 0">
                                        <td colspan="3">No hay registros</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- <img v-for="(p, i) in enrollments" :src="p" :key="i" alt="Imagen" class="img-thumbnail" width="130" style="margin: 5px;">
                        <span style="color: #808B96" v-if="enrollments.length == 0">No se encontraron imagenes disponibles</span> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import Dropzone from 'dropzone';

export default {
    name: "EnrollmentFileComponent",
    setup() {
        const dropzoneRef = ref(null);
        const imageData = ref(null);
        const uploadStatus = ref(null);

        const users = ref([]);

        const tableContainer = ref(null);
        const $loading = useLoading();
        const errors = ref({});
        const enrollments = ref([]);
        const total_enrollments = ref(null);

        onMounted(() => {
            getData();
            const myDropzone = new Dropzone(dropzoneRef.value, {
                url: '/enrollments/forms/upload',
                headers: {
                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content
                },
                acceptedFiles: "application/pdf",
                thumbnailWidth: 100,
                thumbnailHeight: 100,
                dictDefaultMessage: 'Arrastra y suelta la imagen aquí',
                queuecomplete: () => {
                    console.log("actualizando fotos");
                    getData();
                }
            });

            myDropzone.on('complete', (file) => {
                if (file.xhr && file.xhr.status === 200) {
                    const response = JSON.parse(file.xhr.response);
                    // notyfSuccess(response.message);
                    // uploadStatus.value = response.status;
                    // if (uploadStatus.value === 'OK') {
                    //     imageData.value = URL.createObjectURL(file);
                    // }
                }
                if (file.xhr && file.xhr.status === 500 || file.xhr && file.xhr.status === 422) {
                    const response = JSON.parse(file.xhr.response);
                    notyfError(response.message);
                }
            });
        });

        const truncateText = (text, maxLength) => {
            if (text.length > maxLength) {
                let newText = capitalizeWords(text);
                return newText.substring(0, maxLength) + '...';
            }
            return capitalizeWords(text);
        }

        const total = computed(() => {
            let t = 0;
            users.value.forEach(u => t += u.total);
            return t;
        })

        const capitalizeWords = (text) => {
            return text.toLowerCase().replace(/(^|\s)\S/g, firstChar => firstChar.toUpperCase());
        }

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

        const notyfError = ($message = "Sucedió un error...") => {
            notyf.error({
                message: $message,
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const showEnrollments = (i, bool) => {
            users.value.forEach(u => u.selected = 0);

            users.value[i].selected = bool;
            if(users.value[i].selected) getDataUser(users.value[i].id);
            else getData(0);
        }
        
        const getData = (bool = 1) => {
            const loader = loading(false, tableContainer.value);
            axios.get('/enrollments/forms/get-missing-file')
                .then((response) => {
                    enrollments.value = response.data.enrollments;
                    total_enrollments.value = response.data.total;
                    if(bool) users.value = response.data.users;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const getDataUser = (user_id) => {
            const loader = loading(false, tableContainer.value);
            axios.get('/enrollments/forms/get-missing-file/' + user_id)
                .then((response) => {
                    enrollments.value = response.data.enrollments;
                    total_enrollments.value = response.data.total;
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        }

        return {
            enrollments,
            total_enrollments,
            tableContainer,
            dropzoneRef,
            imageData,
            uploadStatus,
            users,
            total,
            truncateText,
            showEnrollments
        };
    },
};
</script>
<style scoped>
    .users:hover{
        background: #F2F3F4;
        cursor: pointer;
    }

    .users-select{
        background: #FADBD8;
        border: 1px solid #FAE5D3;
        cursor: pointer;
    }
</style>