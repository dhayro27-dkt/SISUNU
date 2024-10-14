<template>
    <div>
        <div class="row mb-2 mb-xl-3">
            <div class="col-md-auto">
                <h4><strong>PROCESO {{ convocatory.fullname }} / INSCRIPCIÓN</strong></h4>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-xl-3">
                <div class="card mb-3" ref="tableContainer">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Perfil del postulante</h5>
                    </div>
                    <div class="card-body text-center">
                        <img :src="enrollment.photo_src" :alt="enrollment.document_type" class="img-fluid rounded-circle mb-2" width="128" height="128" />
                        <h5 class="card-title mb-0">{{ enrollment.name }}</h5>
                        <div class="text-muted">{{ enrollment.first_surname }} {{ enrollment.second_surname }}</div>

                        <div class="text-muted mb-2">
                            {{ enrollment.document_type }} N° {{ enrollment.document_number }}
                        </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                        <h5 class="h6 card-title">Datos personales</h5>
                        <div class="list-unstyled mb-0">
                            <div class="mb-1">
                                <strong>Estado Civil: </strong> {{ enrollment.civil_status }}
                            </div>
                            <div class="mb-1">
                                <strong>Lugar de Nacimiento: </strong> <br> {{ enrollment.country_birth }} / {{ enrollment.ubigeo_birth }}
                            </div>
                            <div class="mb-1">
                                <strong>Nacionalidad: </strong> {{ enrollment.nationality }}
                            </div>
                            <div class="mb-1">
                                <strong>Fecha de Nacimiento: </strong> {{ enrollment.birthdate }}
                            </div>
                            <div class="mb-1">
                                <strong>Discapacidad: </strong> {{ enrollment.disability }}
                            </div>
                            <div class="mb-1">
                                <strong>Sexo: </strong> {{ enrollment.gender }}
                            </div>
                            <div class="mb-1">
                                <strong>Celular: </strong> {{ enrollment.cellphone }}
                            </div>
                            <div class="mb-1">
                                <strong>Teléfono: </strong> {{ enrollment.phone }}
                            </div>
                            <div class="mb-1">
                                <strong>Email: </strong> {{ enrollment.email }}
                            </div>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="card-body">
                        <h5 class="h6 card-title">Dirección actual</h5>
                        <div>
                            {{ enrollment.ubigeo_address }} <br />
                            {{ enrollment.address }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-xl-9">
                <div class="card" ref="enrollmentContainer">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Datos de colegio</h5>
                    </div>
                    <div class="card-body pt-0 h-100">
                        <div class="d-grid">
                            <div class="row">
                                <div class="col-md-6 mb-3" v-if="enrollment.school_code">
                                    <label for="">Código modular</label>
                                    <div>{{ enrollment.school_code }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Nombre del colegio</label>
                                    <div>{{ enrollment.school_name }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Lugar del colegio</label>
                                    <div>{{ enrollment.ubigeo_school }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Tipo de colegio</label>
                                    <div>{{ enrollment.school_type_name }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Año de graduación</label>
                                    <div>{{ enrollment.graduation_year }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" ref="enrollmentContainer">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Datos de postulación</h5>
                    </div>
                    <div class="card-body pt-0 h-100">
                        <div class="d-grid">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="">Código de examen</label>
                                    <div>{{ enrollment.exam_code }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Modalidad de Admisión</label>
                                    <div>{{ enrollment.modality_name }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Tipo de pago</label>
                                    <div>{{ enrollment.payment_type_name }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Lugar de examen</label>
                                    <div>{{ enrollment.convocatory_modality_place_name }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Preparación</label>
                                    <div>{{ enrollment.preparation }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Postula por su:</label>
                                    <div>{{ enrollment.studied_university_value }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="">Veces que postuló a la UNU:</label>
                                    <div>{{ enrollment.post_unu }}</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="">Veces que postuló a otras universidades:</label>
                                    <div>{{ enrollment.post_others }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" ref="enrollmentContainer">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Datos de depositos</h5>
                    </div>
                    <div class="card-body pt-0 h-100">
                        <div class="d-grid">
                            <div class="table-responsive">
                                <table class="table align-middle table-sm">
                                    <thead>
                                        <tr>
                                            <th>Concepto</th>
                                            <th>Cuenta</th>
                                            <th class="text-center">Fecha de pago</th>
                                            <th class="text-end">Monto</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(d, i) in enrollment.deposits" :key="i">
                                            <td>{{ d.payment_concept }}</td>
                                            <td>{{ d.payment_entity_name }} <br/> <span style="font-style: italic;">{{ d.account_value }}</span></td>
                                            <td class="text-center">{{ d.payment_date }}</td>
                                            <td class="text-end">S/ {{ d.amount_deposited }}</td>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-end">Total </th>
                                            <th class="text-end">S/ {{ enrollment.deposits_total }}</th>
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
</template>

<script>
import { ref, onMounted } from "vue";
import { useLoading } from "vue-loading-overlay";

export default {
    name: "PostulantShowComponent",
    props: {
        convocatory: Object,
        enrollment_id: Number
    },
    setup(props) {
        const menu = ref(1);
        const enrollment = ref({});
        const tableContainer = ref(null);
        const enrollmentContainer = ref(null);

        const $loading = useLoading();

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
            const loader2 = loading(false, enrollmentContainer.value);
            axios.get("/enrollments/postulants/" + props.enrollment_id + "/show")
                .then((response) => {
                    enrollment.value = response.data;
                    loader.hide();
                    loader2.hide();
                }).catch((error) => {
                    console.log(error);
                    notyfError();
                    loader.hide();
                    loader2.hide();
                });
        };
        
        return {
            menu,
            enrollment,
            tableContainer,
            enrollmentContainer
        };
    },
};
</script>

<style scoped>
    .btn-outline-primary:hover{
        background-color: #F5F6FA;
        color: #3B7DDD;
    }

    .btn-outline-primary:hover:not(:disabled):not(.disabled), .btn-outline-primary.hover:not(:disabled):not(.disabled){
        color: #3B7DDD;
        opacity: .6;
    }
</style>