<template>
    <div>
        <div class="card" ref="tableContainer">
            <div class="card-header">
                <h5 class="card-title mb-0">Postulantes retirados</h5>
            </div>
            <div class="card-body">
                <div class="row" v-if="state">
                    <div class="col-5 col-md-6">
                        <button class="btn btn-primary mb-3" @click="showModal()">
                            <i class="fas fa-circle-minus"></i>
                            Retirar
                        </button>
                    </div>

                    <div class="col-7 col-md-6">
                        <!-- <div class="input-group mb-3 d-flex justify-content-end">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Código de examen" v-model="searchData" @keyup.enter="search()">
                                <button class="btn btn-primary" type="button" @click="search()"> <i class="fas fa-search"></i> Buscar</button>
                            </div>
                        </div> -->
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 order-2 order-sm-1" id="tableId">
                        <div class="table-responsive" ref="tableContainer">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr class="text-center" style="vertical-align: middle;">
                                        <th>Foto</th>
                                        <th>Código de examen</th>
                                        <th>Nombre Completo</th>
                                        <th>Carrera profesional</th>
                                        <th>Motivo del retiro</th>
                                        <th v-if="state">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr
                                        v-for="(excludeApplicant, i) in excludeApplicants"
                                        :key="i"
                                    >
                                        <td> 
                                            <img :src="excludeApplicant.photo_src" width="32" height="32" class="rounded-circle my-n1" alt="Foto">
                                        </td>
                                        <td> {{ excludeApplicant.exam_code }} </td>
                                        <td style="text-align: justify"> {{ excludeApplicant.fullname }} </td>
                                        <td> {{ excludeApplicant.career }} </td>
                                        <td style="text-align: justify;" v-html="excludeApplicant.withdrawal_reason">
                                        </td>
                                        <td class="table-action" v-if="state">
                                            <a href="#" title="Eliminar" @click.prevent="destroy(excludeApplicant.id)">
                                                <vue-feather type="trash"></vue-feather>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr v-if="excludeApplicants.length == 0">
                                        <td colspan="7" class="text-center">No se encontró ningún registro...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <pagination
                            :pagination="pagination"
                            :offset="5"
                            @paginate="searchData === '' ? getData() : search()"
                        ></pagination>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="excludeApplicantIdModal" tabindex="-1" aria-labelledby="excludeApplicantModalLabel" aria-hidden="true" ref="excludeApplicantModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form @submit.prevent="store()" ref="formContainer">
                        <div class="modal-header">
                            <h5 class="modal-title" id="excludeApplicantModalLabel">Excluir Postulante</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label for="exam_code" class="form-label">Código de examen</label>
                                    <input type="text" v-model="excludeApplicant.exam_code" class="form-control" id="exam_code" :class="{ 'is-invalid': errors.exam_code }"/>
                                    <div class="invalid-feedback" v-if="errors.exam_code">
                                        {{ errors.exam_code[0] }}
                                    </div>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="withdrawal_reason" class="form-label">Motivo del retiro del examen</label>
                                    <ckeditor :editor="editor" v-model="excludeApplicant.withdrawal_reason" :config="editorConfig"></ckeditor>
                                    <!-- <input type="text" v-model="excludeApplicant.withdrawal_reason" class="form-control" id="withdrawal_reason" :class="{ 'is-invalid': errors.withdrawal_reason }"/> -->
                                    <div class="invalid-feedback" v-if="errors.withdrawal_reason">
                                        {{ errors.withdrawal_reason[0] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Excluir</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";
import { Modal } from "bootstrap";
import { ClassicEditor } from '@ckeditor/ckeditor5-editor-classic';

import { Essentials } from '@ckeditor/ckeditor5-essentials';
import { Bold, Italic } from '@ckeditor/ckeditor5-basic-styles';
import { Paragraph } from '@ckeditor/ckeditor5-paragraph';

export default {
    name: "ExcludeApplicantComponent",
    props: {
        exam_id: Number,
        state: Number
    },
    setup(props) {
        const excludeApplicants = ref({});
        const document_types = ref([]);
        const payment_types = ref([]);
        const excludeApplicant = ref({
            id: null,
            exam_code: null,
            withdrawal_reason: '',
            exam_id: props.exam_id,
            state: 1,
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
        const errors = ref({});
        const formContainer = ref(null);
        const tableContainer = ref(null);
        const $loading = useLoading();
        const excludeApplicantModal = ref(null);

        const editor = ref(ClassicEditor);
        const editorConfig = ref({
            plugins: [
                Essentials,
                Bold,
                Paragraph,
            ],

            toolbar: {
                items: [
                    'undo',
                    'redo',
                    'bold',
                ]
            }
        });

        let thisModal = null;

        onMounted(() => {
            getData();
            thisModal = new Modal(excludeApplicantModal.value);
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

        const showModal = () => {
            clear();
            thisModal.show();
        };

        const clear = () => {
            errors.value = {};
            excludeApplicant.value.id = null;
            excludeApplicant.value.exam_code = null;
            excludeApplicant.value.withdrawal_reason = '';
        };

        const getData = () => {
            const loader = loading(false, tableContainer.value);
            axios.get("/exams/exclude-applicants/"+props.exam_id+"/alldata?page=" + pagination.value.current_page)
                .then((response) => {
                    excludeApplicants.value = response.data.data;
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
            const loader = loading(false, formContainer.value);
            axios.post("/exams/exclude-applicants/store", excludeApplicant.value)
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
                    else notyfError(error.response.data.message);
                    loader.hide();
                });
        };

        const search = () => {
            const loader = loading(false, tableContainer.value);
            axios.post("/exams/exclude-applicants/"+props.exam_id+"/search", {fullname: searchData.value})
                .then((response) => {
                    excludeApplicants.value = response.data.data;
                    updatePagination(response.data);
                    loader.hide();
                }).catch((error) => {
                    notyfError();
                    loader.hide();
                });
        };

        const destroy = (id) => {
            const loader = loading(false, tableContainer.value);
            axios.delete("/exams/exclude-applicants/"+props.exam_id+"/" + id + "/destroy")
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
        };

        return {
            excludeApplicants,
            excludeApplicant,
            searchData,
            pagination,
            errors,
            excludeApplicantModal,
            thisModal,
            formContainer,
            tableContainer,
            editor,
            editorConfig,
            notyfError,
            showModal,
            clear,
            getData,
            store,
            search,
            destroy,
        };
    },
};
</script>
