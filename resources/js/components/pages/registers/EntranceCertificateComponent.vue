<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h3><strong>Modelos de Constancias</strong></h3>
            </div>
        </div>

        <div class="row">
            <div class="col-5 col-md-6">
                <button class="btn btn-primary mb-3" @click="showModal(0)">
                     <i class="fas fa-circle-plus"></i>
                     NUEVO
                </button>
            </div>

            <div class="col-7 col-md-6">
                <!-- <div class="input-group mb-3 d-flex justify-content-end">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar por position_init / Nombre completo" v-model="searchData" @keyup.enter="search()">
                        <button class="btn btn-primary" type="button" @click="search()">BUSCAR</button>
                    </div>
                </div> -->
            </div>
        </div>

        <div class="row">
            <div class="col-12 order-2 order-sm-1" id="tableId">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-bordered table-hover">
                                <thead style="vertical-align: middle;">
                                    <tr class="text-center">
                                        <th>Nombre</th>
                                        <th>Fondo</th>
                                        <th>Sello</th>
                                        <th>Posición de inicio</th>
                                        <th>Posición de firma</th>
                                        <th>Color de texto en la firma</th>
                                        <th>Vista previa</th>
                                        <th>Estado</th>
                                        <th>Opciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center" style="vertical-align: middle;">
                                    <tr v-for="(ec, i) in entrance_certificates" :key="i">
                                        <td> {{ ec.name }} </td>
                                        <td> <img :src="ec.background_image_url" width="40" height="40" class="img-fluid" alt="Imagen de Fondo"> </td>
                                        <td> <img :src="ec.stamp_image_url" width="40" height="40" class="img-fluid" alt="Imagen de Sello"> </td>
                                        <td> {{ ec.position_init }} mm</td>
                                        <td> {{ ec.position_signature }} mm</td>
                                        <td>
                                            <div :style="{'background': ec.color_signature}" style="width: 100px; height: 30px;" class="d-inline-block"></div>    
                                        </td>
                                        <td class="table-action"> 
                                            <a :href="'javascript:window.open(\''+ec.report_constancy_preview+'\',\'Resolución\',\'width=600,height=700\'); void 0'">
                                                <vue-feather type="eye"></vue-feather>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-success-light" v-if="ec.state">ACTIVO</span>
                                            <span class="badge badge-danger-light" v-else>NO ACTIVO</span>
                                        </td>
                                        <td class="table-action">
                                            <a href="#" title="Editar" @click.prevent=" showModal(1, ec, i)">
                                                <vue-feather type="edit-2"></vue-feather>
                                            </a>
                                            <span aria-hidden="true">&nbsp;</span>
                                            <a href="#" title="Eliminar" @click.prevent=" destroy(ec.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="entrance_certificates.length == 0">
                                        <td colspan="9" class="text-center">No se encontró ningún registro...</td>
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
        <div class="modal fade" id="entrance_certificateIdModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="entrance_certificateModalLabel" aria-hidden="true" ref="entrance_certificateModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form @submit.prevent="condition ? update() : store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="entrance_certificateModalLabel">{{ condition ? 'Modificar' : 'Nuevo' }} concepto de pago</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="row">
                                        <div class="mb-3 col-md-12">
                                            <label for="name" class="form-label">Nombre del modelo</label>
                                            <input type="text" v-model="entrance_certificate.name" class="form-control" id="name" :class="{ 'is-invalid': errors.name }"/>
                                            <div class="invalid-feedback" v-if="errors.name">
                                                {{ errors.name[0] }}
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="position_init" class="form-label">Posición de inicio (mm.)</label>
                                            <input type="text" v-model="entrance_certificate.position_init" class="form-control" id="position_init" :class="{ 'is-invalid': errors.position_init }"/>
                                            <div class="invalid-feedback" v-if="errors.position_init">
                                                {{ errors.position_init[0] }}
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="position_signature" class="form-label">Posición de firma (mm.)</label>
                                            <input type="text" v-model="entrance_certificate.position_signature" class="form-control" id="position_signature" :class="{ 'is-invalid': errors.position_signature }"/>
                                            <div class="invalid-feedback" v-if="errors.position_signature">
                                                {{ errors.position_signature[0] }}
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <label for="color_signature" class="form-label">Color de texto en la firma</label>
                                            <input type="color" v-model="entrance_certificate.color_signature" class="form-control" id="color_signature" :class="{ 'is-invalid': errors.color_signature }"/>
                                            <div class="invalid-feedback" v-if="errors.color_signature">
                                                {{ errors.color_signature[0] }}
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12" v-if="condition">
                                            <label for="state" class="form-label">Estado:</label>
                                            <select class="form-select" v-model="entrance_certificate.state"  :class="{ 'is-invalid': errors.state }">
                                                <option value="1">ACTIVO</option>
                                                <option value="0">NO ACTIVO</option>
                                            </select>
                                            <div class="invalid-feedback" v-if="errors.state">
                                                {{ errors.state[0] }}
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="save_file_signature" value="1" v-model="entrance_certificate.save_file_signature">
                                                <label class="form-check-label" for="save_file_signature">Agregar imagen de sello</label>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12" v-if="entrance_certificate.save_file_signature">
                                            <label for="file_signature" class="form-label">Imagen de Sello (916px por 916px) - Formato PNG</label>
                                            <input type="file" @change="fileChangedStamp" class="form-control" id="file_signature" :class="{ 'is-invalid': errors.stamp_image }" accept=".png"/>
                                            <div class="invalid-feedback" v-if="errors.stamp_image">
                                                {{ errors.stamp_image[0] }}
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="save_file_background" value="1" v-model="entrance_certificate.save_file_background">
                                                <label class="form-check-label" for="save_file_background">Agregar imagen de fondo</label>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12" v-if="entrance_certificate.save_file_background">
                                            <label for="file_background" class="form-label">Imagen de fondo (2480px por 3508px)</label>
                                            <input type="file" @change="fileChangedBackground" class="form-control" id="file_background" :class="{ 'is-invalid': errors.background_image }" accept=".jpg, .jpeg, .png"/>
                                            <div class="invalid-feedback" v-if="errors.background_image">
                                                {{ errors.background_image[0] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="row">
                                        <div class="mb-3 col-md-12">
                                            <p>
                                                Personaliza las constancias agregando variables que serán reemplazadas por datos del postulante, si quieres que se muestre en negrita, debes ponerlo en negrita:
                                            </p>
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">1. [TIPO_DOCUMENTO]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">2. [NUMERO_DOCUMENTO]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">3. [APELLIDOS]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">4. [NOMBRES]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">5. [PROCESO_ADMISION]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">6. [CONVOCATORIA]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">7. [SEDE_FILIAL]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">8. [CARRERA_PROFESIONAL]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">9. [MODALIDAD_ADMISION]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">10. [PUNTAJE_OBTENIDO]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">11. [LUGAR_INSCRIPCION]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">12. [FECHA_EXAMEN]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">13. [LUGAR_EXAMEN]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">14. [SEMESTRE_ACADEMICO]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">15. [ORDEN_MERITO_GENERAL]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">16. [FECHA_VIGENCIA]</div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-4">17. [FECHA_ACTUAL]</div>
                                            </div>
                                        </div>
                                        <div class="mb-3 col-md-12">
                                            <label for="" class="mb-3"><strong>Contenido:</strong></label>
                                            <ckeditor :editor="editor" v-model="entrance_certificate.content" :config="editorConfig" :class="{ 'is-invalid': errors.content }"></ckeditor>
                                            <div class="invalid-feedback" v-if="errors.content">
                                                {{ errors.content[0] }}
                                            </div>
                                        </div>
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
import { ClassicEditor } from '@ckeditor/ckeditor5-editor-classic';

import { Essentials } from '@ckeditor/ckeditor5-essentials';
import { Bold, Italic } from '@ckeditor/ckeditor5-basic-styles';
import { Link } from '@ckeditor/ckeditor5-link';
import { Paragraph } from '@ckeditor/ckeditor5-paragraph';
import { Alignment } from '@ckeditor/ckeditor5-alignment';
import { Font } from '@ckeditor/ckeditor5-font';
import { SourceEditing } from '@ckeditor/ckeditor5-source-editing';

export default {
    name: "EntranceCertificateComponent",
    setup() {
        const entrance_certificates = ref([]);
        const entrance_certificate = ref({
            id: null,
            name: null,
            content: '',
            position_init: '',
            position_signature: '',
            color_signature: '',
            state: 1,
            save_file_background: false,
            save_file_signature: false,
            background_image: null,
            stamp_image: null,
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
        const searchData = ref(null);
        const query = ref("");
        const errors = ref({});
        const condition = ref(null); /* 1: edit; 2: save; 3: search */
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const entrance_certificateModal = ref(null);

        const editor = ref(ClassicEditor);
        const editorConfig = ref({
            plugins: [
                Essentials,
                Bold,
                Italic,
                Link,
                Paragraph,
                Alignment,
                Font,
                SourceEditing,
            ],
            fontSize: {
                options: ['default', 8, 10, 12, 14, 16, 17, 18, 20, 22, 24, 28, 30],
            },
            toolbar: {
                items: [
                    'undo',
                    'redo',
                    'bold',
                    'italic',
                    'link',
                    'alignment',
                    'fontFamily',
                    'fontSize',
                    'fontColor',
                    'sourceEditing'
                ]
            },
        });

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(entrance_certificateModal.value);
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

        const fileChangedStamp = (e) => {
            entrance_certificate.value.stamp_image = e.target.files[0];
        };

        const fileChangedBackground = (e) => {
            entrance_certificate.value.background_image = e.target.files[0];
        };

        const showModal = (c, data = null, i = null) => {
            clear();
            condition.value = c;
            thisModal.show();
            if(c){
                entrance_certificate.value.id = data.id;
                entrance_certificate.value.name = data.name;
                entrance_certificate.value.content = data.content;
                entrance_certificate.value.color_signature = data.color_signature;
                entrance_certificate.value.position_init = data.position_init;
                entrance_certificate.value.position_signature = data.position_signature;
                entrance_certificate.value.state = data.state;
                entrance_certificate.value.indice = i;
            }
        };

        const clear = () => {
            condition.value = null;
            errors.value = {};
            entrance_certificate.value.id = null;
            entrance_certificate.value.name = null;
            entrance_certificate.value.content = '';
            entrance_certificate.value.color_signature = null;
            entrance_certificate.value.position_init = null;
            entrance_certificate.value.position_signature = null;
            entrance_certificate.value.background_image = null;
            entrance_certificate.value.stamp_image = null;
            entrance_certificate.value.save_file_background = false;
            entrance_certificate.value.save_file_signature = false;
            entrance_certificate.value.state = 1;
            entrance_certificate.value.indice = null;
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/registers/entrance-certificates/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    entrance_certificates.value = response.data.data;
                    updatePagination(response.data);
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

        const store = () => {
            let data = entrance_certificate.value;
            data['_method'] = '';
            const loader = loading(false, formContainer.value);
            axios.post("/registers/entrance-certificates", data, {headers : {'content-type': 'multipart/form-data'}})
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

        const update = () => {
            let data = entrance_certificate.value;
            data['_method'] = 'PUT';
            const loader = loading(null, formContainer.value);
            axios.post("/registers/entrance-certificates/" + data.id, data, {headers : {'content-type': 'multipart/form-data'}})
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
            axios.post("/registers/entrance-certificates/search", {search: searchData.value})
                .then((response) => {
                    entrance_certificate.value = response.data.data;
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
                        .delete("/registers/entrance-certificates/" + id)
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
            entrance_certificates,
            entrance_certificate,
            entrance_certificateModal,
            editor,
            editorConfig,
            searchData,
            pagination,
            query,
            errors,
            thisModal,
            condition,
            formContainer,
            tableContainer,
            notyfError,
            showModal,
            clear,
            fileChangedStamp,
            fileChangedBackground,
            getData,
            store,
            update,
            search,
            destroy,
        };
    },
};
</script>
