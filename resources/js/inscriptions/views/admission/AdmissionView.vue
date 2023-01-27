<template>
    <div class="row p-5">
        <div class="col-md-6 col-lg-5 col-xl-4 mb-3 text-white">
            <p><strong>PERFIL DEL POSTULANTE</strong></p>
            <div class="card">
                <div class="card-body">
                    <strong style="color: #000">Progreso de Inscripción</strong>
                    <hr />
                    <div class="progreso mb-4">
                        <div class="progress">
                            <div class="progress-bar barra-de-progreso" role="progressbar" style="width: 0%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">0%</div>
                        </div>
                    </div>
                    <div class="d-none d-md-block">
                        <strong style="color: #000">Pasos de Inscripción</strong><hr>
                        <ul class="list-group mt-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center list-group-item-warning">
                                <span><strong>Paso 1</strong> <br/>Verficación de pago</span>
                                <i class="fa fa-check"></i>
                            </li>
                            <template class="d-block">
                            <li class="list-group-item d-flex justify-content-between align-items-center text-success">
                                <span><strong>Paso 2</strong> <br/> Datos Personales</span>
                                <i class="fa fa-exclamation-triangle"></i>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center ">
                                <span><strong>Paso 3</strong> <br/> Datos de Educación</span>
                                <!-- <i class="fa fa-exclamation-triangle"></i> -->
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Paso 4</strong> <br/> Datos de Postulación</span>
                                <i></i>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Paso 5</strong> <br/> Datos Complementarios</span>
                                <i></i>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Paso 6</strong> <br/> Entrega de documentos</span>
                                <i></i>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><strong>Paso 7</strong> <br/> Confirmación</span>
                                <i></i>
                            </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-7 col-xl-8">
            <router-view></router-view>
        </div>
      </div>
</template>

<script>
// @ is an alias to /src

export default {
  name: 'AdmissionView',
}
</script>

<style scoped>
    .card, .card-header{
        border-radius: 0;
    }

    .card{
        border: 2px solid #000;
    }

    .card .card-header{
        background: #000;
    }

    .progreso .progress{
        background: #A3E4D7;
        border-radius: 3px;
        height: 25px;
    }

    .progreso .progress .barra-de-progreso-green{
        background: #0B5345;
        line-height: 25px;
    }
</style>
