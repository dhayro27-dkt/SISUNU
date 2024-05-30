import './bootstrap';

import { createApp } from "vue";
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';
import swal from 'sweetalert2';

import difficultyIndexExam from "./views/difficultyIndexExam.vue";

import ProcessSex from "./views/statistics/processes/forSex.vue";
import ProcessAge from "./views/statistics/processes/forAge.vue";
import ProcessCountry from "./views/statistics/processes/forCountry.vue";
import ProcessSchoolType from "./views/statistics/processes/forSchoolType.vue";

import ConvocatorySex from "./views/statistics/convocatories/forSex.vue";
import ConvocatoryAge from "./views/statistics/convocatories/forAge.vue";
import ConvocatoryCountry from "./views/statistics/convocatories/forCountry.vue";
import ConvocatorySchoolType from "./views/statistics/convocatories/forSchoolType.vue";

import ModalitySex from "./views/statistics/modalitySex.vue";
import ModalityAge from "./views/statistics/modalityAge.vue";
import ModalityCountry from "./views/statistics/modalityCountry.vue";
import ModalitySchoolType from "./views/statistics/modalitySchoolType.vue";

window.notyf = new Notyf();
window.Swal = swal;

const app = createApp({});

app.component('difficulty-index-exam', difficultyIndexExam);

app.component('statistics-processes-sex', ProcessSex);
app.component('statistics-processes-age', ProcessAge);
app.component('statistics-processes-country', ProcessCountry);
app.component('statistics-processes-school-type', ProcessSchoolType);

app.component('statistics-convocatories-sex', ConvocatorySex);
app.component('statistics-convocatories-age', ConvocatoryAge);
app.component('statistics-convocatories-country', ConvocatoryCountry);
app.component('statistics-convocatories-school-type', ConvocatorySchoolType);

app.component('statistics-modalities-age', ModalityAge);
app.component('statistics-modalities-country', ModalityCountry);
app.component('statistics-modalities-sex', ModalitySex);
app.component('statistics-modalities-school-type', ModalitySchoolType);

app.mount("#app");
