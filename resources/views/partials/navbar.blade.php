<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <!-- Brand/Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-camera text-primary"></i>
            <span class="font-weight-bold">Foto</span><span class="text-primary">Rental</span>
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <!-- Left Side - Navigation Links -->
            <ul class="navbar-nav mr-auto">
                <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('home') }}">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('catalog.index') }}">
                        <i class="fas fa-camera"></i> Katalog
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('about') }}">
                        <i class="fas fa-info-circle"></i> Tentang
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('contact') }}">
                        <i class="fas fa-envelope"></i> Kontak
                    </a>
                </li>
            </ul>
            
            <!-- Right Side - Auth Links -->
            <ul class="navbar-nav ml-auto">
                @auth
                    <!-- Admin Links (jika user adalah admin) -->
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown">
                                <i class="fas fa-crown text-warning"></i> Admin
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.equipment.index') }}">
                                    <i class="fas fa-camera"></i> Kelola Peralatan
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.rentals.index') }}">
                                    <i class="fas fa-list"></i> Kelola Penyewaan
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                    <i class="fas fa-users"></i> Kelola User
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('admin.reports') }}">
                                    <i class="fas fa-chart-bar"></i> Laporan
                                </a>
                            </div>
                        </li>
                    @endif
                    
                    <!-- User Menu - Simplified: Direct link to dashboard for regular users -->
                    @if(auth()->user()->isAdmin())
                        <!-- Admin tetap punya dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mr-2" 
                                     style="width: 32px; height: 32px;">
                                    <span class="text-white small font-weight-bold">
                                        {{ auth()->user()->getInitials() }}
                                    </span>
                                </div>
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <!-- User Info -->
                                <div class="px-4 py-3">
                                    <div class="font-weight-bold">{{ auth()->user()->name }}</div>
                                    <div class="text-muted small">{{ auth()->user()->email }}</div>
                                    <div class="mt-1">
                                        <span class="badge badge-warning">
                                            {{ auth()->user()->role }}
                                        </span>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                
                                <!-- User Links -->
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="fas fa-home"></i> Dashboard
                                </a>
                                <a class="dropdown-item" href="{{ route('rentals.my') }}">
                                    <i class="fas fa-history"></i> Penyewaan Saya
                                </a>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user-edit"></i> Edit Profil
                                </a>
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt text-warning"></i> Admin Dashboard
                                </a>
                                
                                <div class="dropdown-divider"></div>
                                
                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    @else
                        <!-- User biasa: langsung ke dashboard tanpa dropdown -->
                        <li class="nav-item">
                            <a class="nav-link d-flex align-items-center" href="{{ route('dashboard') }}">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mr-2" 
                                     style="width: 32px; height: 32px;">
                                    <span class="text-white small font-weight-bold">
                                        {{ auth()->user()->getInitials() }}
                                    </span>
                                </div>
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </a>
                        </li>
                    @endif
                    
                @else
                    <!-- Guest Links -->
                    <li class="nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('register') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                @endauth
            </ul>
            
            <!-- Search Form (Optional) -->
            <form class="form-inline my-2 my-lg-0 ml-lg-3" action="{{ route('catalog.index') }}" method="GET">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" name="search" placeholder="Cari peralatan..." 
                           value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</nav>

<!-- Active State Styling -->
<style>
    .navbar {
        padding: 0.75rem 0;
    }
    
    .navbar-brand {
        font-size: 1.5rem;
    }
    
    .nav-link {
        padding: 0.5rem 1rem !important;
        border-radius: 0.25rem;
        transition: all 0.2s;
    }
    
    .nav-link:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }
    
    .nav-link.active {
        color: #007bff !important;
        font-weight: 500;
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-radius: 0.35rem;
        border: 1px solid #e3e6f0;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        transition: all 0.2s;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fc;
    }
    
    .dropdown-divider {
        margin: 0.5rem 0;
        border-color: #e3e6f0;
    }
    
    .badge-pill {
        padding: 0.25rem 0.5rem;
    }
    
    @media (max-width: 991.98px) {
        .form-inline {
            margin-top: 1rem !important;
            margin-left: 0 !important;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: none;
        }
    }
</style>

<!-- Mobile Menu Enhancement -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navbar = document.getElementById('navbarContent');
            const toggler = document.querySelector('.navbar-toggler');
            
            if (navbar.classList.contains('show') && 
                !navbar.contains(event.target) && 
                !toggler.contains(event.target)) {
                toggler.click();
            }
        });
        
        // Add active class to current page
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>