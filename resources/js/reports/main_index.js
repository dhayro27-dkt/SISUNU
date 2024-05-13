import './bootstrap';

import { createApp } from "vue";
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';
import swal from 'sweetalert2';
import MathJax, { initMathJax, renderByMathjax } from "mathjax-vue3";

function onMathJaxReady() {
    const el = document.getElementById("elementId");
    renderByMathjax(el);
}

initMathJax({}, onMathJaxReady);

import difficultyIndexExam from "./views/difficultyIndexExam.vue";
import ModalitySex from "./views/statistics/modalitySex.vue";
import ModalityAge from "./views/statistics/modalityAge.vue";
import ModalityCountry from "./views/statistics/modalityCountry.vue";

window.notyf = new Notyf();
window.Swal = swal;

const app = createApp({});

app.use(MathJax);
app.component('difficulty-index-exam', difficultyIndexExam);
app.component('statistics-modalities-age', ModalityAge);
app.component('statistics-modalities-country', ModalityCountry);
app.component('statistics-modalities-sex', ModalitySex);

app.mount("#app");
