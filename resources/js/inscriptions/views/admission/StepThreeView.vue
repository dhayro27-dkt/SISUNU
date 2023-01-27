<template>
    <div>
        <p><strong class="text-white">DATOS DE EDUCACIÓN</strong></p>
        <div class="card">
            <form action="#">
                <div class="card-body">
                    <fieldset class="mb-4 px-3 py-2">
                        <legend class="float-none w-auto p-2">Educación Secundaria</legend>
                        <div class="row control-group">
                            <div class="mb-3 col-md-6">
                                <label for="gender" class="form-label">Pais del colegio</label>
                                <select class="form-select" id="gender">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="civil_status" class="form-label">Tipo de colegio</label>
                                <select class="form-select" id="civil_status">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="contact" class="form-label">Selecciona tu colegio</label>
                                <input type="text" class="form-control show-modal" id="contact" placeholder="" readonly @click="showModal"/>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="school_secondary" class="form-label">Tipo de colegio</label>
                                <select class="form-select" id="school_secondary">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="address" class="form-label">Año que terminaste la secundaria</label>
                                <input type="text" class="form-control" id="address" placeholder="" />
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="mb-4 px-3 py-2 d-none">
                        <legend class="float-none w-auto p-2">Educación Universitaria</legend>
                        <div class="row control-group">
                            <div class="mb-3 col-md-6">
                                <label for="" class="form-label">Pais de la universidad</label>
                                <select class="form-select" id="">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="" class="form-label">Tipo de universidad</label>
                                <select class="form-select" id="">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="" class="form-label">Ingrese el nombre de la universidad de procedencia</label>
                                <input type="text" class="form-control" id="" placeholder=""/>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="" class="form-label">¿Usted es graduado o titulado?</label>
                                <select class="form-select" id="">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="graduate_titulate" class="form-label">Seleccione</label>
                                <select class="form-select" id="graduate_titulate">
                                    <option value="">ELIGE</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <div class="d-flex justify-content-between">
                        <router-link class="btn btn-secondary" :to="{name: 'admission-step-two'}">Anterior</router-link>
                        <router-link class="btn bg-green" :to="{name: 'admission-step-four'}">Continuar</router-link>
                    </div>
                </div>
            </form>
        </div>

        <div class="modal fade" id="birthplaceIdModal" tabindex="-1" aria-labelledby="schoolModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" ref="schoolModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="background: #138D75; color: #fff;">
                        <h6 class="modal-title" id="schoolModalLabel">Colegios</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-m-12">
                                <p>Buscar por cualquiera de los siguientes campos:</p>
                                <hr>
                            </div>
                            <div class="mb-3 col-md-4">
                                <input type="text" class="form-control" id="school_code" placeholder="Código modular" />
                            </div>
                            <div class="mb-3 col-md-8">
                                <input type="text" class="form-control" id="school_name" placeholder="Nombre del colegio" />
                            </div>
                            <div class="mb-3 col-md-4">
                                <select class="form-select" id="department_id">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="mb-3 col-md-4">
                                <select class="form-select" id="province_id">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" id="district_id">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn bg-green mt-3"><i class="fas fa-search"></i> Buscar</button>
                            </div>

                            <div class="table-responsive mt-4 d-none">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center table-secondary">
                                            <td>Código Modular</td>
                                            <td>Nombre del colegio</td>
                                            <td>Ubicación Geográfica</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-center">
                                            <td colspan="3">No hay ningun registro</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                        <button type="submit" class="btn btn-primary d-none">Continuar</button>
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
        const schoolModal = ref(null);
        let thisModal = null;

        onMounted(() => {
            thisModal = new Modal(schoolModal.value);
        });

        const showModal = () => {
            thisModal.show();
        };

        return {
            schoolModal,
            thisModal,
            showModal,
        };
    }
}
</script>

<style scoped>
    fieldset{
        border: 1px solid #ccc;
        border-radius: 2px;
    }

    fieldset > legend {
        font-size: 15px;
        padding: 2px;
        border: 1px solid #A3E4D7;
        background: #D1F2EB;
        border-radius: 2px;
    }
    .show-modal{
        cursor: pointer;
    }

    .bg-blue{
        background: #17A589;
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
