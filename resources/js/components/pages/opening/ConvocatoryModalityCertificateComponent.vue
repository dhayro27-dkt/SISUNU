<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="tableContainer">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Constancia de Ingreso</h5>
                    </div>
                    <div class="card-body">
                        <form @submit.prevent="storeMessage()">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <p>
                                        Personaliza la constancia de ingreso agregando variables que serán reemplazadas por datos del postulante:
                                    </p>
                                    <ol>
                                        <li>[APELLIDOS]</li>
                                        <li>[NOMBRES]</li>
                                        <li>[MODALIDAD]</li>
                                        <li>[CARRERA_PROFESIONAL]</li>
                                        <li>[SEDE_FILIAL]</li>
                                        <li>[LUGAR_EXAMEN]</li>
                                        <li>[FECHA_EXAMEN]</li>
                                    </ol>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="" class="mb-3"><strong>Mensaje de Presentación:</strong></label>
                                    <ckeditor :editor="editor" v-model="query.presentation" :config="editorConfig"></ckeditor>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <label for="" class="mb-3"><strong>Mensaje de Cierre:</strong></label>
                                    <ckeditor :editor="editor" v-model="query.closing" :config="editorConfig"></ckeditor>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="enrollment_form" v-model="query.enrollment_form">
                                        <label class="form-check-label" for="enrollment_form">Ficha de inscripción del postulante</label>
                                    </div>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prospect" v-model="query.prospect">
                                        <label class="form-check-label" for="prospect">Prospecto de Admisión</label>
                                    </div>
                                </div>

                                <div class="mb-3 col-md-12 text-end">
                                    <button class="btn btn-primary">Guardar</button>
                                </div>
                            </div>
                        </form>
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
import { usePermissions } from '../../modules/permissions';
import { ClassicEditor } from '@ckeditor/ckeditor5-editor-classic';

import { Essentials } from '@ckeditor/ckeditor5-essentials';
import { Bold, Italic } from '@ckeditor/ckeditor5-basic-styles';
import { Link } from '@ckeditor/ckeditor5-link';
import { Paragraph } from '@ckeditor/ckeditor5-paragraph';
import { Alignment } from '@ckeditor/ckeditor5-alignment';
import { Font } from '@ckeditor/ckeditor5-font';
import { SourceEditing } from '@ckeditor/ckeditor5-source-editing';


export default {
    name: "CertificateModalityCertificateComponent",
    props: {
        modality_id: Number,
        type: String,
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();

        const query = ref({
            id: null,
            modality_id: props.modality_id,
            presentation: '',
            closing: '',
            enrollment_form: false,
            prospect: false,
            sketch: false,
            type: props.type
        });

        const tableContainer = ref(null);
        const $loading = useLoading();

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
                options: ['default', 8, 10, 12, 14, 16, 18, 20, 24, 28, 30, 36],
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
            }
        });

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
            getData();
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

        const formatData = (edit, data) => {
            if(edit){
                query.value.id = data.id;
                query.value.presentation = data.presentation;
                query.value.closing = data.closing;
                query.value.enrollment_form = data.enrollment_form ? true : false;
                query.value.prospect = data.prospect ? true : false;
                query.value.sketch = data.sketch ? true : false;
            }else{
                query.value.id = null;
                query.value.presentation = '';
                query.value.closing = '';
                query.value.enrollment_form = false;
                query.value.prospect = false;
                query.value.sketch = false;
            }
        }

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .get("/opening/message/" + props.modality_id + "/modalities/" + props.type)
                .then((response) => {
                    formatData(response.data.edit, response.data.query);
                    loader.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                });
        };

        const storeMessage = () => {
            const loader = loading(false, tableContainer.value);
            axios
                .post("/opening/message/modalities/enrollments", query.value)
                .then((response) => {
                    formatData(true, response.data.query);
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    if (error.response.status === 422) errors.value = error.response.data.errors;
                    else notyfError();
                    loader.hide();
                });
        }

        return {
            query,
            userPermissions,
            editor,
            editorConfig,
            tableContainer,
            storeMessage
        };
    },
};
</script>
