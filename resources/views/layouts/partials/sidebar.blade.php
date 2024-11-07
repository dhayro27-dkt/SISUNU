<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="/">
            <span class="sidebar-brand-text align-middle">
                Dirección de Admisión
            </span>
        </a>

        {{-- <div class="sidebar-user">
            <div class="d-flex justify-content-center">
                <div class="flex-shrink-0">
                    <img src="{{ asset('img/avatars/avatar.jpg') }}" class="avatar img-fluid rounded me-1"
                        alt="Administrador" />
                </div>
                <div class="flex-grow-1 ps-2">
                    <a class="sidebar-user-title dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Administrador
                    </a>
                    <div class="dropdown-menu dropdown-menu-start">
                        <a class="dropdown-item" href="pages-profile.html"><i class="align-middle me-1"
                                data-feather="user"></i> Perfil</a>
                        <a class="dropdown-item" href="#"><i class="align-middle me-1"
                                data-feather="pie-chart"></i>
                            Estadistica</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Cerrar sesión</a>
                    </div>

                    <div class="sidebar-user-subtitle">Administrador</div>
                </div>
            </div>
        </div> --}}
        
        <ul class="sidebar-nav">
            @role(['superadmin', 'admin', 'visualizacion'])
            <li class="sidebar-header">
                DASHBOARD
            </li>

            <li class="sidebar-item{{ is_active_route(['home.index']) }}">
                <a class="sidebar-link" href="{{ route('home.index') }}">
                    <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Inicio</span>
                </a>
            </li>

            @role(['superadmin', 'visualizacion'])
            <li class="sidebar-item{{ is_active_route(['user.statistics.records']) }}">
                <a class="sidebar-link" href="{{ route('user.statistics.records') }}">
                    <i class="align-middle" data-feather="pie-chart"></i> <span class="align-middle">Records</span>
                </a>
            </li>
            @endrole
            @endrole

            @role(['superadmin', 'admin'])
            <li class="sidebar-header">
                GESTIÓN
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.registers')) }}">
                <a href="#registers" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Registros</span>
                </a>
                <ul id="registers" class="sidebar-dropdown list-unstyled collapse{{ is_active_route(config('project.menus.registers'), ' show') }}" data-bs-parent="#sidebar"> {{--show--}}
                    <li class="sidebar-item{{ is_active_route(['competence-models.index', 'competence-models.competences.index']) }}">
                        <a class="sidebar-link" href="{{ route('competence-models.index') }}">Modelo Competencias</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['curricular-areas.index', 'curricular-areas.courses.index']) }}">
                        <a class="sidebar-link" href="{{ route('curricular-areas.index') }}">Areas Curriculares</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['payment-entities.index', 'payment-entities.accounts.index']) }}">
                        <a class="sidebar-link" href="{{ route('payment-entities.index') }}">Entidad de Pagos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['payment-concepts.index']) }}">
                        <a class="sidebar-link" href="{{ route('payment-concepts.index') }}">Conceptos de pagos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['headquarters.index', 'headquarters.careers.index']) }}">
                        <a class="sidebar-link" href="{{ route('headquarters.index') }}">Sedes</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['areas.index', 'areas.courses.index', 'areas.careers.index']) }}">
                        <a class="sidebar-link" href="{{ route('areas.index') }}">Areas Académicas</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['modalities.index', 'modalities.requirements.index', 'modalities.payment-types.index']) }}">
                        <a class="sidebar-link" href="{{ route('modalities.index') }}">Modalidades</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['payment-types.index']) }}">
                        <a class="sidebar-link" href="{{ route('payment-types.index') }}">Tipos de pagos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['requirements.index']) }}">
                        <a class="sidebar-link" href="{{ route('requirements.index') }}">Requisitos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['questions.index', 'questions.alternatives.index']) }}">
                        <a class="sidebar-link" href="{{ route('questions.index', 'admission') }}">Cuestionario</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['schools.index']) }}">
                        <a class="sidebar-link" href="{{ route('schools.index') }}">Colegios</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['ubigeos.index']) }}">
                        <a class="sidebar-link" href="{{ route('ubigeos.index', 'reniec') }}">Ubigeos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['native-languages.index']) }}">
                        <a class="sidebar-link" href="{{ route('native-languages.index') }}">Idiomas Nativos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['foreign-languages.index']) }}">
                        <a class="sidebar-link" href="{{ route('foreign-languages.index') }}">Idiomas
                            Extranjeros</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['disabilities.index']) }}">
                        <a class="sidebar-link" href="{{ route('disabilities.index') }}">Discapacidades</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['nationalities.index']) }}">
                        <a class="sidebar-link" href="{{ route('nationalities.index') }}">Nacionalidades</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['countries.index']) }}">
                        <a class="sidebar-link" href="{{ route('countries.index') }}">Paises</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['places.index']) }}">
                        <a class="sidebar-link" href="{{ route('places.index') }}">Lugares</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['document-types.index']) }}">
                        <a class="sidebar-link" href="{{ route('document-types.index') }}">Tipos de documentos</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['evaluation-formulas.index']) }}">
                        <a class="sidebar-link" href="{{ route('evaluation-formulas.index') }}">Formulas de evaluación</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['authorities.index']) }}">
                        <a class="sidebar-link" href="{{ route('authorities.index') }}">Autoridades de Admisión</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['entrance-certificates.index']) }}">
                        <a class="sidebar-link" href="{{ route('entrance-certificates.index') }}">Modelos de constancias</a>
                    </li>
                </ul>
            </li>

            {{-- <li class="sidebar-item{{ is_active_route(['user.statistics.records']) }}">
                <a class="sidebar-link" href="{{ route('user.statistics.records') }}">
                    <i class="align-middle" data-feather="check-square"></i> <span class="align-middle">Tareas</span>
                </a>
            </li> --}}
            
            <li class="sidebar-header">
                APERTURA
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.processes')) }}">
                <a class="sidebar-link" href="{{ route('processes.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Procesos</span>
                </a>
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.convocatories')) }}">
                <a class="sidebar-link" href="{{ route('convocatories.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Convocatorias</span>
                </a>
            </li>
            @endrole

            @if(!auth()->user()->hasRole('visualizacion') && !auth()->user()->hasRole('downloader'))
            <li class="sidebar-header">
                INSCRIPCIÓN
            </li>
            @endif
            
            @can('view_collections')
            <li class="sidebar-item{{ is_active_route(['collections.index']) }}">
                <a class="sidebar-link" href="{{ route('collections.index') }}">
                    <i class="align-middle fas fa-credit-card"></i> 
                    <span class="align-middle">Recaudos</span>
                </a>
            </li>
            @endcan

            @can('view_deposits')
            <li class="sidebar-item{{ is_active_route(['deposits.index']) }}">
                <a class="sidebar-link" href="{{ route('deposits.index') }}">
                    <i class="align-middle fas fa-money-bill-alt"></i> 
                    <span class="align-middle">Depositos</span>
                </a>
            </li>
            @endcan

            @can('view_postulants')
            <li class="sidebar-item{{ is_active_route(config('project.menus.postulants')) }}">
                <a class="sidebar-link" href="{{ route('enrollments_postulants.index') }}">
                    <i class="align-middle" data-feather="users"></i> 
                    <span class="align-middle">Postulantes</span>
                </a>
            </li>
            @endcan

            @can('view_participants')
            <li class="sidebar-item{{ is_active_route(config('project.menus.participants')) }}">
                <a class="sidebar-link" href="{{ route('enrollments_participants.index') }}">
                    <i class="align-middle" data-feather="users"></i>
                    <span class="align-middle">Participantes</span>
                </a>
            </li>
            @endcan

            @can('upload_photos_temp')
            <li class="sidebar-item{{ is_active_route(['photos.index']) }}">
                <a class="sidebar-link" href="{{ route('photos.index') }}">
                    <i class="align-middle" data-feather="camera"></i> 
                    <span class="align-middle">Fotos</span>
                </a>
            </li>
            @endcan

            @can('upload_enrollments_form')
            <li class="sidebar-item{{ is_active_route(['enrollment-form.index']) }}">
                <a class="sidebar-link" href="{{ route('enrollment-form.index') }}">
                    <i class="align-middle" data-feather="file-plus"></i> 
                    <span class="align-middle">Fichas</span>
                    <files-total-components />
                </a>
            </li>
            @endcan

            @role(['superadmin', 'admin', 'cepreunu'])
            
            <li class="sidebar-item{{ is_active_route(config('project.menus.cepreunu')) }}">
                <a href="#cepreunu" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="file"></i> <span class="align-middle">Cepreunu</span>
                </a>
                <ul id="cepreunu" class="sidebar-dropdown list-unstyled collapse{{ is_active_route(config('project.menus.cepreunu'), ' show') }}" data-bs-parent="#sidebar"> {{--show--}}
                    <li class="sidebar-item{{ is_active_route(['bulk-uploads.index']) }}">
                        <a class="sidebar-link" href="{{ route('bulk-uploads.index') }}">Carga masíva</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['cepreunu.applicants.index']) }}">
                        <a class="sidebar-link" href="{{ route('cepreunu.applicants.index') }}">Postulantes</a>
                    </li>
                    <li class="sidebar-item{{ is_active_route(['cepreunu.statistics.index']) }}">
                        <a class="sidebar-link" href="{{ route('cepreunu.statistics.index') }}">Estadistica</a>
                    </li>
                </ul>
            </li>

            @endrole

            @role(['superadmin', 'admin'])
            
            <li class="sidebar-item{{ is_active_route(['sanctioned-people.index']) }}">
                <a class="sidebar-link" href="{{ route('sanctioned-people.index') }}">
                    <i class="align-middle" data-feather="users"></i>
                    <span class="align-middle">Inhabilitados</span>
                </a>
            </li>

            <li class="sidebar-header">
                EVALUACIÓN
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.evaluation_files')) }}">
                <a class="sidebar-link" href="{{ route('evaluation.files.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Expedientes</span>
                </a>
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.evaluation_exams')) }}">
                <a class="sidebar-link" href="{{ route('exams.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Exámenes</span>
                </a>
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.evaluation_admissions')) }}">
                <a class="sidebar-link" href="{{ route('evaluation.modality.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Admisión</span>
                </a>
            </li>

            <li class="sidebar-item{{ is_active_route(config('project.menus.evaluation_simulacrums')) }}">
                <a class="sidebar-link" href="{{ route('evaluation.simulacrum.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Simulacro</span>
                </a>
            </li>

            <li class="sidebar-header">
                RESULTADOS
            </li>

            {{-- <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('incoming_students.index') }}">
                    <i class="align-middle" data-feather="users"></i> 
                    <span class="align-middle">Regularizar Documentos</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('incoming_students.index') }}">
                    <i class="align-middle" data-feather="users"></i> 
                    <span class="align-middle">Entrega de constancias</span>
                </a>
            </li> --}}
            
            <li class="sidebar-item{{ is_active_route(config('project.menus.results')) }}">
                <a class="sidebar-link" href="{{ route('incoming_students.index') }}">
                    <i class="align-middle" data-feather="users"></i> 
                    <span class="align-middle">Ingresantes</span>
                </a>
            </li>

            {{-- <li class="sidebar-item{{ is_active_route(['inmediately_bellow.index']) }}">
                <a class="sidebar-link" href="{{ route('inmediately_bellow.index') }}">
                    <i class="align-middle" data-feather="users"></i> 
                    <span class="align-middle">Inmediato Inferior</span>
                </a>
            </li> --}}

            {{-- <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('evaluation.simulacrum.index') }}">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Competencias</span>
                </a>
            </li> --}}

            @endrole

            <li class="sidebar-header">
                ESTADÍSTICA
            </li>

            <li class="sidebar-item{{ is_active_route(['statistics.applicants.index']) }}">
                <a class="sidebar-link" href="{{ route('statistics.applicants.index') }}">
                    <i class="align-middle fas fa-users"></i> 
                    <span class="align-middle">Postulantes</span>
                </a>
            </li>
            <li class="sidebar-item{{ is_active_route(['statistics.enterings.index']) }}">
                <a class="sidebar-link" href="{{ route('statistics.enterings.index') }}">
                    <i class="align-middle fas fa-users"></i> 
                    <span class="align-middle">Ingresantes</span>
                </a>
            </li>

            @role(['superadmin', 'admin', 'visualizacion', 'downloader'])
            <li class="sidebar-header">
                HISTÓRICO
            </li>
            @endrole

            @role(['superadmin', 'admin', 'visualizacion'])
            <li class="sidebar-item{{ is_active_route(['historical.applicants.index']) }}">
                <a class="sidebar-link" href="{{ route('historical.applicants.index') }}">
                    <i class="align-middle fas fa-users"></i>
                    <span class="align-middle">Postulantes</span>
                </a>
            </li>
            @endrole
            @role(['superadmin', 'admin', 'visualizacion', 'downloader'])
            <li class="sidebar-item{{ is_active_route(['historical.incoming_students.index']) }}">
                <a class="sidebar-link" href="{{ route('historical.incoming_students.index') }}">
                    <i class="align-middle fas fa-users"></i> 
                    <span class="align-middle">Ingresantes</span>
                </a>
            </li>
            @endrole
            
            @role(['superadmin', 'admin'])

            <li class="sidebar-header">
                CONFIGURACIÓN
            </li>

            <li class="sidebar-item{{ is_active_route(['backups.index']) }}">
                <a class="sidebar-link" href="{{ route('backups.index') }}">
                    <i class="fas fa-database"></i>
                    <span class="align-middle">Backups</span>
                </a>
            </li>
            @endrole

            @role(['superadmin'])
            <li class="sidebar-item{{ is_active_route(['users.index']) }}">
                <a class="sidebar-link" href="{{ route('users.index') }}">
                    <i class="fas fa-users"></i>
                    <span class="align-middle">Usuarios</span>
                </a>
            </li>
            <li class="sidebar-item{{ is_active_route(['roles.index']) }}">
                <a class="sidebar-link" href="{{ route('roles.index') }}">
                    <i class="align-middle" data-feather="command"></i> 
                    <span class="align-middle">Roles</span>
                </a>
            </li>
            @endrole
        </ul>
    </div>
</nav>
