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
                            <strong>Estado Civil: </strong> {{ enrollment.civil_status }}<br />
                            <strong>País de Nacimiento: </strong> {{ enrollment.country_birth }}<br />
                            <strong>Nacionalidad: </strong> {{ enrollment.nationality }}<br />
                            <strong>Fecha de Nacimiento: </strong> {{ enrollment.birthdate }}<br />
                            <strong>Sexo: </strong> {{ enrollment.gender }}<br />
                            <strong>Celular: </strong> {{ enrollment.cellphone }}<br />
                            <strong>Teléfono: </strong> {{ enrollment.phone }}<br />
                            <strong>Email: </strong> {{ enrollment.email }}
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

                        <h5 class="card-title mb-0">Activities</h5>
                    </div>
                    <div class="card-body h-100">

                        <div class="d-grid">
                            <a href="#" class="btn btn-primary">Load more</a>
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
            const enrollment = ref({
                ubigeo_address: []
            });
            const deposits = ref([]);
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
                        enrollment.value = response.data.data;
                        deposits.value = response.data.deposits;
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
                deposits,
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