import './bootstrap';

import { createApp } from "vue";
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';

import App from "./App.vue";
import router from './router';

import swal from 'sweetalert2';

window.notyf = new Notyf();
window.Swal = swal;

const app = createApp(App);

app.use(router).mount("#app");
