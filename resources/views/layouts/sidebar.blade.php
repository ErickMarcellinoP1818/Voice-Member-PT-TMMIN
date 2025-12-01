<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <!-- Logo Container -->
        <div class="sb-sidenav-logo">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Toyota Logo">
        </div>

        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>

                @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                @endif

                <a class="nav-link {{ Request::is('voice*') ? 'active' : '' }}" href="{{ route('voice.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-comment-alt"></i></div>
                    Voice Progress
                </a>

                <!-- Admin Section -->
                @if(Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                <div class="sb-sidenav-menu-heading">Administration</div>

                <a class="nav-link {{ Request::is('categories*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-folder"></i></div>
                    Categories
                </a>

                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    User Management
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseUsers" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('users.roles') }}">User Roles</a>
                        <a class="nav-link" href="{{ route('user.settings') }}">User Settings</a>
                    </nav>
                </div>

                <!-- <a class="nav-link {{ Request::is('roles*') && !Request::is('roles/users') ? 'active' : '' }}" href="{{ route('roles.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-tag"></i></div>
                    Roles
                </a> -->
                @endif
            </div>
        </div>
        <div class="sb-sidenav-footer mb-2">
            <div class="small">Logged in as:</div>
            {{ Auth::user()->name ?? 'Guest' }}
        </div>
    </nav>
</div>
