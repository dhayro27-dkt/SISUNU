<template>
    <div>
        <p><strong class="text-intense-green">ADMISIÓN / ESTADO DE INSCRIPCIÓN</strong></p>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 px-4 py-2" style="text-align: justify; color: #0B5345;" v-html="admission.presentation">
                    </div>

                    <div class="col-md-12 px-4 py-3">
                        <div class="row text-center">
                            <div class="col document_icon mb-3" @click="showEnrollmentForm(admission.path_enrollment_form, 1)" v-if="admission.enrollment_form">
                                <div class="mb-2">
                                    <img src="/img/ficha_unu.png" width="90" alt="">
                                </div>
                                <div style="line-height: 21px;color: #0B5345">
                                    Ficha de <br>Inscripción
                                </div>
                            </div>
                            <div class="col document_icon mb-3" @click="showEnrollmentForm(admission.path_prospect, 0)" v-if="admission.prospect">
                                <div class="mb-2">
                                    <img src="/img/prospecto_unu.png" width="90" alt="">
                                </div>
                                <div style="line-height: 21px;color: #0B5345">
                                    Prospecto de <br>Admisión
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 px-4 py-2" style="text-align: justify; color: #0B5345;" v-html="admission.closing">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SHOW PDF -->
    <div class="modal fade" id="pdfIdModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true" ref="pdfModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                    <div class="modal-header" style="padding: 10px; background-color: #138D75; color: #fff;">
                        <div style="font-size: 17px;">{{ titleModal }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 10px;"></button>
                    </div>
                    <div class="modal-body">
                        <div id="showPdf"></div>
                    </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted, computed } from "vue";
import { Modal } from "bootstrap";
import { Form, Field } from 'vee-validate';
import { useRoute, useRouter } from "vue-router";
import { useStore } from "vuex";

export default {
    name: 'AdmissionView',
    components: {
        Form,
        Field
    },
    setup(){
        const store = useStore();
        const admission = computed(() => store.state.admission);

        let thisModal = null;
        const pdfModal = ref(null);
        const titleModal = ref('');

        onMounted(() => {
            thisModal = new Modal(pdfModal.value);
        });

        const notyfError = () => {
            notyf.error({
                message: "Sucedió un error...",
                position: {
                    x: "right",
                    y: "top",
                },
            });
        };

        const showEnrollmentForm = (path, opt) => {
            if(opt) titleModal.value = 'Ficha de inscripción del postulante';
            else titleModal.value = 'Prospecto de admisión';

            const divElement = document.getElementById("showPdf");
            divElement.innerHTML = "";
            
            const iframeElement = document.createElement("iframe");
            iframeElement.setAttribute("src", path);
            iframeElement.setAttribute("width", "100%");
            iframeElement.setAttribute("height", "600");
            divElement.appendChild(iframeElement);

            thisModal.show();
        }

        return {
            admission,
            pdfModal,
            titleModal,
            showEnrollmentForm,
        };
  }
}
</script>

<style scoped>

    .document_icon{
        cursor: pointer;
        color: #044839;
    }

    .document_icon:hover{
        opacity: .8;
    }

    .card{
        border: 1px solid #73C6B6;
        border-radius: 4px;
        box-shadow: 2px 3px 20px 2px rgba(115, 198, 182, .4);
    }

    .card .card-header{
        background: #73C6B6;
    }
</style>
