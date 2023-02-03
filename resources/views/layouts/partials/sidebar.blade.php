<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="index.html">
            <span class="sidebar-brand-text align-middle">
                Dirección de Admisión
            </span>
        </a>

        <div class="sidebar-user">
            <div class="d-flex justify-content-center">
                <div class="flex-shrink-0">
                    <img src="{{ asset('img/avatars/avatar.jpg') }}" class="avatar img-fluid rounded me-1"
                        alt="Charles Hall" />
                </div>
                <div class="flex-grow-1 ps-2">
                    <a class="sidebar-user-title dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Charles Hall
                    </a>
                    <div class="dropdown-menu dropdown-menu-start">
                        <a class="dropdown-item" href="pages-profile.html"><i class="align-middle me-1"
                                data-feather="user"></i> Profile</a>
                        <a class="dropdown-item" href="#"><i class="align-middle me-1"
                                data-feather="pie-chart"></i>
                            Analytics</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="pages-settings.html"><i class="align-middle me-1"
                                data-feather="settings"></i> Settings &
                            Privacy</a>
                        <a class="dropdown-item" href="#"><i class="align-middle me-1"
                                data-feather="help-circle"></i>
                            Help Center</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Log out</a>
                    </div>

                    <div class="sidebar-user-subtitle">Designer</div>
                </div>
            </div>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-header">
                Inicio
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link" href="pages-profile.html">
                    <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item {{ active('') }}">
                <a href="#registers" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="file"></i> <span class="align-middle">Registros</span>
                </a>
                <ul id="registers" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar"> {{--show--}}
                    <li class="sidebar-item active">
                        <a class="sidebar-link" href="{{ route('headquarters.index') }}">Sedes</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('areas.index') }}">Areas</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('modalities.index') }}">Modalidades</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('payment-types.index') }}">Tipos de pagos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('requirements.index') }}">Requisitos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('questions.index') }}">Cuestionario</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('schools.index') }}">Colegios</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('ubigeos.index', 'reniec') }}">Ubigeos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('native-languages.index') }}">Idiomas Nativos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('foreign-languages.index') }}">Idiomas
                            Extranjeros</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('disabilities.index') }}">Discapacidades</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('nationalities.index') }}">Nacionalidades</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('countries.index') }}">Paises</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('places.index') }}">Lugares</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('document-types.index') }}">Tipos de documentos</a>
                    </li>
                </ul>
            </li>
{{--
            <li class="sidebar-header">
                Inscripción
            </li> --}}

            <li class="sidebar-item {{ active('') }}">
                <a href="#payments" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="credit-card"></i> <span class="align-middle">Pagos</span>
                </a>
                <ul id="payments" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('deposits.index') }}">Depositos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('collections.index') }}">Recaudos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('payment-entities.index') }}">Entidad de Pagos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('payment-concepts.index') }}">Conceptos</a>
                    </li>
                </ul>
            </li>

            <li class="sidebar-item {{ active('') }}">
                <a href="#opening" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Apertura</span>
                </a>
                <ul id="opening" class="sidebar-dropdown list-unstyled collapse show" data-bs-parent="#sidebar">
                    <li class="sidebar-item active">
                        <a class="sidebar-link" href="{{ route('processes.index') }}">Procesos</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('convocatories.index') }}">Convocatorias</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('cepreunu.index') }}">Cepreunu</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="">Simulacros</a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="">Inscripción</a>
                    </li>
                </ul>
            </li>

            <li class="sidebar-item">
                <a data-bs-target="#ui" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="align-middle" data-feather="briefcase"></i> <span class="align-middle">UI
                        Elements</span>
                </a>
                <ul id="ui" class="sidebar-dropdown list-unstyled collapse " data-bs-parent="#sidebar">
                    <li class="sidebar-item"><a class="sidebar-link" href="ui-alerts.html">Alerts</a></li>
                    <li class="sidebar-item"><a class="sidebar-link" href="ui-buttons.html">Buttons</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
