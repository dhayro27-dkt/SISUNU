<template>
    <div>
        <div class="d-flex justify-content-center align-items-center vh-100 loading" v-if="loading">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <div v-else>
            <header class="d-flex justify-content-between align-items-center">
                <div class="ms-3 p-2 d-flex align-items-center">
                    <img src="/img/logo-unu.png" width="50" height="60" class="d-inline-block align-top me-2" alt=""/>
                    <h3 class="d-inline-block institute text-white mt-2">UNIVERSIDAD NACIONAL<br>DE UCAYALI</h3>
                </div>
                <div class="direction me-3 d-none d-md-block text-white">
                    DIRECCIÓN DE ADMISIÓN
                </div>
            </header>
            <main class="container">
                <router-view></router-view>
            </main>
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
            
            const loading = ref(false);

            onMounted (() => {
            });

            return {
                loading
            };
        }
    }
</script>

<style>
    .loading{
        background: rgba(0,0,0,.6);
    }

    body {
        background: #E8F6F3;
        background-size: cover;
        /* background: #f2f2f2; */
        /* background: linear-gradient(rgba(28, 40, 51, 0.4), rgba(28, 40, 51, 0.4)), url('http://admission.test/img/fondo1.jfif') no-repeat fixed;
        background-size: cover; */
        /* #D1F2EB */
    }

    .bg-green{
        background: #0B5345;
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
