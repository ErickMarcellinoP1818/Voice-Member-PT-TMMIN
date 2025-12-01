<nav class="navbar navbar-expand navbar-dark bg-dark fixed-bottom">
    <div class="container-fluid">
        <!-- Navbar Brand-->
        <a class="navbar-brand" href="{{ url('/') }}">TOYOTA</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link" id="sidebarToggle">
            <i class="fas fa-bars text-white"></i>
        </button>
        <!-- Navbar User Menu-->
        <ul class="navbar-nav ms-auto">
            <!-- Dark Mode Toggle -->
            <li class="nav-item d-flex align-items-center me-2">
                <div class="form-check form-switch d-flex align-items-center">
                    <input class="form-check-input" type="checkbox" role="switch" id="theme-toggle">
                </div>
            </li>
            <!-- User Dropdown -->
            <li class="nav-item dropdown dropup">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i> {{ Auth::user()->name ?? 'Guest' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    @if(Auth::check())
                    <!-- User is logged in, show logout option -->
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                    @else
                    <!-- User is not logged in, show login option -->
                    <li><a class="dropdown-item" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-2"></i>Login</a></li>
                    @endif

                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                            Change Password
                        </a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
