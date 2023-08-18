<template>
    <div>
        <p><strong class="text-intense-green">ADMISIÓN / ESTADO DE INSCRIPCIÓN</strong></p>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 px-4 py-2" style="text-align: justify; color: #0B5345;">
                        <p>Estimado postulante <strong>Jose Luis Polo Quispe</strong>,</p>

                        <p>Nos es grato comunicarle que su proceso de inscripción para la carrera profesional de 
                        <strong>Ingeniería de Sistemas</strong> en la <strong>Sede Central</strong> de la Universidad Nacional de Ucayali ha concluido exitosamente.
                        Con este paso, usted ha sido confirmado para participar en la modalidad de admisión <strong>Examen Ordinario</strong> programado en 
                        <strong>Pucallpa</strong> para el <strong>26 de agosto de 2023</strong>.</p>
                    </div>

                    <div class="col-md-12 px-4 py-3">
                        <div class="row text-center">
                            <div class="col document_icon mb-3" @click="showEnrollmentForm(1)">
                                <div class="mb-2">
                                    <img src="/img/ficha_unu.png" width="90" alt="">
                                </div>
                                <div style="line-height: 21px;color: #0B5345">
                                    Ficha de <br>Inscripción
                                </div>
                            </div>
                            <div class="col document_icon mb-3 d-none" @click="showEnrollmentForm(2)">
                                <div class="mb-2">
                                    <img src="/img/prospecto_unu.png" width="90" alt="">
                                </div>
                                <div style="line-height: 21px;color: #0B5345">
                                    Prospecto de <br>Admisión
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 px-4 py-2" style="text-align: justify; color: #0B5345;">
                        <p>Le informamos que este canal será el medio principal a través del cual se 
                        proporcionará toda la comunicación referente a su examen y proceso de admisión. 
                        Le recomendamos mantenerse atento y revisar regularmente sus mensajes aquí. </p>

                        <p>Le agradecemos por elegir nuestra prestigiosa universidad para continuar su educación superior 
                        y le extendemos nuestros mejores deseos en este proceso de admisión.</p>

                    </div>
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
        const document_types = computed(() => store.state.document_types);
        const data = ref({
            document_type_id: '',
        });

        let thisModal = null;

        onMounted(() => {
            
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

        const showEnrollmentForm = (opt) => {
        
        }

      return {
          data,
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
