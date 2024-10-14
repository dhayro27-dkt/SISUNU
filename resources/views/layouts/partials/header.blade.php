<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle" id="changeSidebarCollapsed">
        <i class="hamburger align-self-center"></i>
    </a>

    <div style="line-height: 1.25; font-size: 13.5px; color: #0B5345;">
        <strong>SISTEMA DE INSCRIPCIÓN Y EVALUACIÓN <br />DE POSTULANTES DE ADMISIÓN (SIEPA)</strong>
    </div>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            {{-- <li class="nav-item dropdown">
                <a class="nav-icon" href="#" id="alertsDropdown">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="bell"></i>
                        <span class="indicator">4</span>
                    </div>
                </a>
            </li> --}}
            {{-- <li class="nav-item dropdown">
                <a class="nav-icon " href="#" id="messagesDropdown">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="message-square"></i>
                        <span class="indicator">4</span>
                    </div>
                </a>
            </li> --}}
            <li class="nav-item">
                <a class="nav-icon d-none d-lg-block" href="#" onclick="fullscreen(event)">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="maximize"></i>
                    </div>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-icon pe-md-0 dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle me-1" data-feather="settings"></i>
                    {{-- <img src="/img/avatars/avatar.jpg" class="avatar img-fluid rounded" alt="Charles Hall" /> --}}
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('user.profile') }}"><i class="align-middle me-1"
                            data-feather="user"></i> Perfil</a>
                    <a class="dropdown-item" href="{{ route('user.statistics') }}"><i class="align-middle me-1" data-feather="pie-chart"></i>
                        Estadistica</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item"  href="{{ route('logout') }}" 
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Cerrar sesión
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
