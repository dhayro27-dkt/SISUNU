<template>
    <div>
        <div class="d-flex justify-content-center align-items-center vh-100 loading" v-if="loading">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <div v-else>
            <template v-if="opening.init">
                <template v-if="opening.inactive">
                    <div class="vh-100 d-flex align-items-center text-center">
                        <div class="container">
                            <h1 class="text-white">UNIVERSIDAD NACIONAL DE UCAYALI</h1>
                            <h3 class="text-white">INSCRIPCIÓN {{ ruta_text }} DE POSTULANTES</h3>
                            <div class="d-flex justify-content-center">
                                <div class="enrollment_finally" style="color: #B3B6B7; max-width: 700px;">
                                    <h4><strong>
                                        Las inscripciones son los días {{ opening.days }}. <br>Inician a las {{ opening.start_time }} y culminan a las {{ opening.end_time }}.
                                    </strong></h4>
                                </div>
                            </div>
                            <div class="text-center d-flex justify-content-center network-socials">
                                <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #2980B9">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #239B56">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #E74C3C">
                                    <i class="fab fa-google-plus"></i>
                                </a>
                                <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #2E86C1">
                                    <i class="fas fa-globe"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <header class="d-flex justify-content-between align-items-center">
                        <div class="ms-3 p-2 d-flex align-items-center">
                            <img src="/img/logo-unu.png" width="50" height="60" class="d-inline-block align-top me-2" alt=""/>
                            <h3 class="d-inline-block institute d-none d-md-block text-white">UNIVERSIDAD NACIONAL<br>DE UCAYALI</h3>
                        </div>
                        <div class="convocatory me-3 me-md-0 text-white">
                            PROCESO DE ADMISIÓN {{ convocatory.process_name }} - {{ convocatory.convocatory_name }}
                        </div>
                        <div class="direction me-3 d-none d-md-block text-white">
                            DIRECCIÓN DE ADMISIÓN
                        </div>
                    </header>
                    <main class="container">
                        <router-view></router-view>
                    </main>
                </template>
            </template>
            <template v-else>
                <div class="vh-100 d-flex align-items-center text-center">
                    <div class="container">
                        <h1 class="text-white">UNIVERSIDAD NACIONAL DE UCAYALI</h1>
                        <h3 class="text-white">INSCRIPCIÓN {{ ruta_text }} DE POSTULANTES</h3>
                        <div v-if="opening.finally">
                            <div class="enrollment_finally">
                                <h4>LAS INSCRIPCIONES YA SE CERRARON</h4>
                            </div>
                        </div>
                        <div v-else>
                            <simply-countdown :data="opening.date" @changeStateInit="changeStateInit"></simply-countdown>
                        </div>
                        <div class="text-center d-flex justify-content-center network-socials">
                            <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #2980B9">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #239B56">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #E74C3C">
                                <i class="fab fa-google-plus"></i>
                            </a>
                            <a href="#" class="ms-4 btn-network-social d-flex justify-content-center align-items-center" style="background: #2E86C1">
                                <i class="fas fa-globe"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

<script>
    import { ref, onMounted, computed } from "vue";
    import { useStore } from "vuex";
    import { Modal } from "bootstrap";
    import { Form, Field } from 'vee-validate';
    import * as yup from 'yup';
    import 'simplycountdown.js/dev/simplyCountdown.js';
    import simplyCountdown from "./components/simplyCountdown.vue";

    export default {
        name: 'HomeView',
        components: {
            Form,
            Field,
            simplyCountdown
        },
        setup(){
            const store = useStore();
            const opening = computed(() => store.state.opening);
            const convocatory = computed(() => store.state.convocatory);
            const loading = computed(() => store.state.loading);

            const dayNames = {
                'Monday': 'Lunes',
                'Tuesday': 'Martes',
                'Wednesday': 'Miércoles',
                'Thursday': 'Jueves',
                'Friday': 'Viernes',
                'Saturday': 'Sábado',
                'Sunday': 'Domingo'
            };
            const rutas = ref({
                code: null,
                cmp_id: null,
                m_slug: null
            });

            const ruta_text = ref(null);

            onMounted (() => {
                let ruta = window.location.pathname;
                ruta = ruta.split('/');
                ruta_text.value = ruta[2] == 'presentially' ? 'PRESENCIAL' : (ruta[2] == 'virtual' ? 'VIRTUAL' : '');

                rutas.value.code = ruta[2];

                if(ruta[2] == 'private'){
                    rutas.value.cmp_id = ruta[5];
                    rutas.value.m_slug = ruta[6];
                }
                
                
                store.dispatch('getOpeningConvocatory', rutas.value);
            });

            const getDayNames = (days) => {
                if (!days) {
                    return '';
                }
                const dayArray = days.split(',').map(day => day.trim());
                const dataDays = dayArray.map(day => dayNames[day]);
                return dataDays.join(', ');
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

            const changeStateInit = () => {
                store.dispatch('getOpeningInit', true);
            };

            return {
                dayNames,
                ruta_text,
                convocatory,
                opening,
                loading,
                changeStateInit,
                getDayNames
            };
        }
    }
</script>

<style>
    .loading{
        background: rgba(0,0,0,.6);
    }

    body {
        background: url('/img/fondos/fondo4.jpg') fixed no-repeat;
        background-size: cover;
        /* background: #f2f2f2; */
        /* background: linear-gradient(rgba(28, 40, 51, 0.4), rgba(28, 40, 51, 0.4)), url('http://admission.test/img/fondo1.jfif') no-repeat fixed;
        background-size: cover; */
        /* #D1F2EB */
    }

    .bg-green{
        background: #16A085;
        color: #fff;
    }

    .bg-green:hover{
        background: #138D75 !important;
        color: #fff !important;
    }
</style>

<style scoped>

    header {
        box-shadow: 0 0 30px 0 rgba(0,0,0,.2);
        background: #138D75;
    }

    .institute, .direction, .convocatory{
        font-family: 'Roboto', Arial, Sans-serif;
        font-size: 15px;
        font-weight: bold;
    }

    .institute, .direction{
        color: green;
    }

    .convocatory{
        color: #E74C3C;
    }

    .network-socials .btn-network-social{
        padding: 15px 0;
        display: inline-block;
        min-width: 90px;
        border-radius: 5px;
        background: #FF0000;
        color: #fff;
        font-size: 30px;
        margin: 0 20px;
        transition: .3s ease all;
    }

    .network-socials .btn-network-social:hover {
        box-shadow: 0px 0px 50px 10px rgba(0,0,0,.15);
    }

    a:link, a:visited {
        text-decoration: none;
    }

    .enrollment_finally{
        color: #fff;
        padding: 50px 0;
        /* margin: 20px 0; */
    }
</style>
