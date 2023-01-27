<template>
    <div>
        <p><strong class="text-white">DATOS COMPLEMENTARIOS</strong></p>
        <div class="card">
            <form action="#">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 form-group mb-3">
                            <label for="">
                                1. ¿Pertenece a alguna población indígena?
                            </label>
                            <div class="ms-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Default radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Default checked radio
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 form-group mb-3">
                            <label for="">
                                2. ¿Pertenece a alguna población indígena?
                            </label>
                            <div class="ms-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Default radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Default checked radio
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'admission-step-four'}">Anterior</router-link>
                        <router-link class="btn bg-green" :to="{name: 'admission-step-six'}">Continuar</router-link>
                    </div>
                </div>
            </form>
        </div>

        <div class="modal fade" id="birthplaceIdModal" tabindex="-1" aria-labelledby="birthplaceModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="birthplaceModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="birthplaceModalLabel">Lugar de nacimiento</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3 col-md-12">
                                    <label for="country" class="form-label">Pais</label>
                                    <select class="form-select" id="country">
                                        <option value="">ELIGE</option>
                                    </select>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label for="state" class="form-label">Ubigeo de nacimiento del DNI</label>
                                    <input type="text" class="form-control" id="state" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-6">

                            </div>


                            <!-- <div class="mb-3 col-md-12">
                                <label for="state" class="form-label">Estado</label>
                                <input type="text" class="form-control" id="state" placeholder="" />
                            </div> -->

                            <!-- <div class="mb-3 col-md-4">
                                <label for="department" class="form-label">Departamento</label>
                                <select class="form-select" id="department">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label for="province" class="form-label">Provincia</label>
                                <select class="form-select" id="province">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <label for="district" class="form-label">Distrito</label>
                                <select class="form-select" id="district">
                                    <option value="">ELIGE</option>
                                </select>
                            </div> -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Continuar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from "vue";
import { Modal } from "bootstrap";

export default {
    name: 'StepTwoView',
    setup(){
        const birthplaceModal = ref(null);
        let thisModal = null;

        onMounted(() => {
            thisModal = new Modal(birthplaceModal.value);
        });

        const showModal = () => {
            thisModal.show();
        };

        return {
            birthplaceModal,
            thisModal,
            showModal,
        };
    }
}
</script>

<style scoped>
    .bg-blue{
        background: #2471A3;
        color: #fff;
    }

    .bg-blue:hover{
        background: #2980B9;
        color: #fff;
    }

    .card, .card-header{
        border-radius: 0;
    }

    .card{
        border: 2px solid #000;
    }

    .card .card-header{
        background: #000;
    }

    .birthplace{
        cursor: pointer;
    }
</style>
