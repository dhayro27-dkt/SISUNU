<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="card" ref="tableContainer">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">Documentos de Inscripción</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-center align-items-center" style="border: 1px solid #ccc; color: #808B96; width: 100%; height: 550px;">
                                    <embed height="100%" width="100%" name="embed_content" id="embed_file" src="" type="application/pdf"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#tab-1" aria-current="page" data-bs-toggle="tab" role="tab" @click.prevent="changeMenu(1)">
                                            Agregar Documentos (PDF)
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#tab-2" data-bs-toggle="tab" role="tab" @click.prevent="changeMenu(2)">
                                            Eliminar Páginas (PDF)
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab-1" role="tabpanel">
                                        <div class="row mt-3" v-if="menu == 1">
                                            <div class="col-md-12">
                                                <label class="form-label" for="file_renounce">Selecciona documento (PDF)</label>
                                                <input type="file" class="form-control" id="file_renounce" accept="application/pdf" :class="{ 'is-invalid': errors.file_renounce }" @change="fileChanged">
                                                <div class="invalid-feedback" v-if="errors.file_renounce">
                                                    {{ errors.file_renounce[0] }}
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-3">
                                                <p>Agregar el nuevo documento:</p>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" v-model="positionDocument" value="-1">
                                                    <label class="form-check-label" for="exampleRadios1">
                                                        Al principio del PDF
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios2" v-model="positionDocument" value="0">
                                                    <label class="form-check-label" for="exampleRadios2">
                                                        Al final del PDF
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <div class="d-inline-block me-3">
                                                        <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios3" v-model="positionDocument" value="-2">
                                                        <label class="form-check-label" for="exampleRadios3">
                                                                Despues de la página: 
                                                        </label>
                                                    </div>
                                                    <div class="d-inline-block" v-if="positionDocument === '-2'">
                                                        <input type="number" style="width: 100px;" v-model="data.position" class="form-control" min="1" max="10">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-3 text-end">
                                                <div class="d-flex justify-content-between">
                                                    <button class="btn btn-secondary" @click.prevent="previewAddDocument()"><i class="fas fa-eye"></i> Vista previa</button>
                                                    <button class="btn btn-primary" @click.prevent="storeAddDocument()"><i class="fas fa-save"></i> Guardar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab-2" role="tabpanel">
                                        <div class="row mt-3" v-if="menu == 2">
                                            <div class="col-md-12">
                                                <label class="form-label" for="pageKill">Agrega las páginas que deseas eliminar:</label>

                                                <div class="form-check form-switch mt-3">
                                                    <input class="form-check-input" type="checkbox" id="range_page" value="1" v-model="page.range">
                                                    <label class="form-check-label" for="range_page">Definir rango de fecha</label>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="mt-2" :class="{'col-md-4': page.range, 'col-md-8': !page.range}">
                                                        <input type="text" class="form-control" id="pageKill" v-model="page.to" :placeholder=" page.range ? 'Desde' : 'Número de página'">
                                                    </div>
                                                    <div class="col-md-4 mt-2" v-if="page.range">
                                                        <input type="text" class="form-control" id="pageKill" v-model="page.from" placeholder="Hasta">
                                                    </div>

                                                    <div class="col-md-4 mt-2">
                                                        <button class="btn btn-success" @click.prevent="addPages()"> <i class="fas fa-circle-plus"></i> Agregar</button>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12 mt-3">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered text-center">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Página(s) a eliminar</th>
                                                                        <th></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(p, i) in pages" :key="i">
                                                                        <td>{{ p }}</td>
                                                                        <td>
                                                                            <button class="btn btn-danger btn-sm" @click.prevent="removePages(i)">Eliminar</button>
                                                                        </td>
                                                                    </tr>
                                                                    <tr v-if="pages.length == 0">
                                                                        <td colspan="2">Agrega páginas</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-3">
                                                <div class="d-flex justify-content-between">
                                                    <button class="btn btn-secondary" @click.prevent="previewRemoveDocument()"><i class="fas fa-eye"></i> Vista previa</button>
                                                    <button class="btn btn-primary" @click.prevent="storeRemoveDocument()"><i class="fas fa-save"></i> Guardar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
import Decimal from 'decimal.js';
import { usePermissions } from '../../modules/permissions';

export default {
    name: "PostulantDocumentComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const userPermissions = ref([]);
        const { fetchUserPermissions } = usePermissions();
        
        const menu = ref(1);
        
        const positionDocument = ref(-1);
        const pages = ref([]);

        const data = ref({
            file_upload: null,
            position: null,
            pages: '',
            pages_string: '',
        });

        const page = ref({
            to: null,
            from: null,
            range: 0,
        });

        const tableContainer = ref(null);

        const $loading = useLoading();
        const errors = ref({});

        onMounted(async () => {
            userPermissions.value = await fetchUserPermissions();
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

        const changeMenu = (m) => {
            data.value.file_upload = null;
            data.value.position = -1;
            positionDocument.value = -1;

            data.value.pages = '';
            data.value.pages_string = '';
            pages.value = [];
            page.value.to = '';
            page.value.from = '';
            page.value.range = 0;

            getData();
            menu.value = m;
        }

        const getData = () => {
            let oldEmbed = document.getElementById('embed_file');
            let newEmbed = oldEmbed.cloneNode(true);
            newEmbed.src = '/enrollments/postulants/' + props.enrollment_id + '/show-file-documents';
            oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
        };

        const fileChanged = (e) => {
            console.log(e);
            data.value.file_upload = e.target.files[0];
        };

        const addPages = () => {
            if(page.value.range == 1){
                let ap = page.value.to + '-' + page.value.from;
                let p = data.value.pages_string ? ',' + ap : ap;

                
                data.value.pages_string += p; 
            }else {
                let to = data.value.pages_string ? ',' + page.value.to : page.value.to;
                data.value.pages_string += to;
            }
            
            data.value.pages_string = orderAndGroup(data.value.pages_string);

            let ps = data.value.pages_string;
            pages.value = ps.split(',').map(item => item.trim());

            page.value.to = '';
            page.value.from = '';
        }

        const removePages = (i) => {
            pages.value.splice(i, 1);
            data.value.pages_string = pages.value.join(',');
            data.value.pages = '';

            if(pages.value.length) orderAndGroup(data.value.pages_string);
        }

        
        const orderAndGroup = (texto) => {
            // Dividir el texto en una matriz de números y eliminar duplicados
            const numeros = [...new Set(
                texto.split(',')
                .flatMap(fragmento => {
                if (fragmento.includes('-')) {
                    const [inicio, fin] = fragmento.split('-').map(Number);
                    return Array.from({ length: fin - inicio + 1 }, (_, i) => inicio + i);
                } else {
                    return [Number(fragmento)];
                }
                })
            )];
            
            // Ordenar la matriz de números
            numeros.sort((a, b) => a - b);

            data.value.pages = numeros.join(',');

            // Agrupar los números consecutivos en rangos
            const grupos = [];
            let inicio = null;
            let fin = null;
            
            for (const num of numeros) {
                if (inicio === null) {
                    inicio = num;
                    fin = num;
                } else if (num === fin + 1) {
                    fin = num;
                } else {
                    grupos.push(fin === inicio ? `${inicio}` : `${inicio}-${fin}`);
                    inicio = num;
                    fin = num;
                }
            }
            
            if (inicio !== null) {
                grupos.push(fin === inicio ? `${inicio}` : `${inicio}-${fin}`);
            }
            return grupos.join(',');
        }

        const previewAddDocument = () => {
            const loader = loading(false, tableContainer.value);

            if(positionDocument.value != -2){
                data.value.position = positionDocument.value;
            }

            let dataDoc = {
                enrollment_id: props.enrollment_id,
                file_upload: data.value.file_upload,
                position: data.value.position,
            };

            axios.post("/enrollments/postulants/peview-merge-documents", dataDoc, {headers : {'content-type': 'multipart/form-data'}, responseType: 'blob'})
                .then((response) => {
                    const pdfBlob = new Blob([response.data], { type: 'application/pdf' });

                    let oldEmbed = document.getElementById('embed_file');
                    let newEmbed = oldEmbed.cloneNode(true);
                    newEmbed.src = URL.createObjectURL(pdfBlob);
                    oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
                    
                    loader.hide();
                })
                .catch((error) => {
                    notyfError();
                    loader.hide();
                });
        }

        const previewRemoveDocument = () => {
            const loader = loading(false, tableContainer.value);

            let dataDoc = {
                enrollment_id: props.enrollment_id,
                pages: data.value.pages,
            };

            axios.post("/enrollments/postulants/peview-remove-documents", dataDoc, {headers : {'content-type': 'multipart/form-data'}, responseType: 'blob'})
                .then((response) => {
                    const pdfBlob = new Blob([response.data], { type: 'application/pdf' });

                    let oldEmbed = document.getElementById('embed_file');
                    let newEmbed = oldEmbed.cloneNode(true);
                    newEmbed.src = URL.createObjectURL(pdfBlob);
                    oldEmbed.parentNode.replaceChild(newEmbed, oldEmbed);
                    loader.hide();
                })
                .catch((error) => {
                    notyfError();
                    loader.hide();
                });
        }

        const storeAddDocument = () => {
            const loader = loading(false, tableContainer.value);

            if(positionDocument.value != -2) data.value.position = positionDocument.value;

            let dataDoc = {enrollment_id: props.enrollment_id, file_upload: data.value.file_upload, position: data.value.position};

            axios.post("/enrollments/postulants/store-merge-documents", dataDoc, {headers : {'content-type': 'multipart/form-data'}})
                .then((response) => {
                    data.value.file_upload = null;
                    data.value.position = -1;
                    positionDocument.value = -1;
                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    notyfError();
                    loader.hide();
                });
        }

        const storeRemoveDocument = () => {
            const loader = loading(false, tableContainer.value);

            let dataDoc = {enrollment_id: props.enrollment_id, pages: data.value.pages};

            axios.post("/enrollments/postulants/store-remove-documents", dataDoc, {headers : {'content-type': 'multipart/form-data'}})
                .then((response) => {
                    data.value.pages = '';
                    data.value.pages_string = '';
                    pages.value = [];
                    page.value.to = '';
                    page.value.from = '';
                    page.value.range = 0;

                    getData();
                    notyfSuccess(response.data.message);
                    loader.hide();
                })
                .catch((error) => {
                    notyfError();
                    loader.hide();
                });
        }

        return {
            userPermissions,
            menu,
            pages,
            page,
            data,
            errors,
            tableContainer,
            positionDocument,
            fileChanged,
            changeMenu,
            previewAddDocument,
            previewRemoveDocument,
            storeAddDocument,
            storeRemoveDocument,
            addPages,
            removePages,
        };
    },
};
</script>
