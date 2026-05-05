<nav class="navbar navbar-top navbar-expand-lg">
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-calendar-check" style="font-size: 1.5rem; margin-right: 0.5rem;"></i>
            <span style="font-size: 1.1rem;">Staff Leave</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Center menu items -->
            <div class="navbar-nav mx-auto">
                <a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">
                    <i class="bi bi-house-fill" style="margin-right: 0.5rem;"></i>{{ __('Dashboard') }}
                </a>
            </div>

            <!-- Right-side menu items -->
            <div class="navbar-nav ms-auto">
                <!-- Impersonation Status Badge -->
                @if(session()->has('is_impersonating'))
                    <span class="nav-link" style="color: #ffc800; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="bi bi-mask"></i>
                        {{ __('Impersonating') }}
                        <form action="{{ route('impersonate.stop') }}" method="POST" style="display: inline; margin-left: 0.5rem;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                {{ __('Stop') }}
                            </button>
                        </form>
                    </span>
                @endif

                <!-- Quick Logout Button (Visible on larger screens) -->
                <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display: none;">
                    @csrf
                </form>

                <!-- User Profile Dropdown -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #009ef7 0%, #0064b0 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; margin-right: 0.5rem;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-circle" style="margin-right: 0.5rem;"></i>{{ __('Profile') }}
                        </a>
                        @if (Auth::user()->isAdmin())
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-shield-check" style="margin-right: 0.5rem;"></i>{{ __('Admin Dashboard') }}
                            </a>
                            <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people-fill" style="margin-right: 0.5rem;"></i>{{ __('Manage Users') }}
                            </a>
                        @elseif (Auth::user()->isManager())
                            <a class="dropdown-item" href="{{ route('manager.dashboard') }}">
                                <i class="bi bi-briefcase" style="margin-right: 0.5rem;"></i>{{ __('Manager Dashboard') }}
                            </a>
                        @else
                            <a class="dropdown-item" href="{{ route('employee.dashboard') }}">
                                <i class="bi bi-person-check" style="margin-right: 0.5rem;"></i>{{ __('Employee Dashboard') }}
                            </a>
                        @endif
                        <hr class="dropdown-divider">
                        <button class="dropdown-item text-danger" onclick="confirmLogout(event)">
                            <i class="bi bi-door-left" style="margin-right: 0.5rem;"></i>{{ __('Log Out') }}
                        </button>
                    </div>
                </div>

                <!-- Logout Button (Mobile and Desktop) -->
                <div class="nav-item ms-2">
                    <button class="btn btn-sm btn-danger d-flex align-items-center" onclick="confirmLogout(event)" title="Logout">
                        <i class="bi bi-door-left" style="margin-right: 0.4rem;"></i>
                        <span class="d-none d-lg-inline">{{ __('Logout') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>
