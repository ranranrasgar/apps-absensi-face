<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Absensi Siswa')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom styles -->
    <style>
        :root {
            --sidebar-width: 250px;
            --topbar-height: 60px;
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
        }
        .sidebar-collapsed {
            margin-left: calc(-1 * var(--sidebar-width) + 80px);
        }
        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            color: white;
            font-weight: 800;
            font-size: 1.2rem;
        }
        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            margin: 0 1rem;
        }
        .sidebar-heading {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.75rem;
            font-weight: 800;
            padding: 1rem;
            text-transform: uppercase;
        }
        .nav-item {
            position: relative;
        }
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 700;
            font-size: 0.85rem;
        }
        .nav-link:hover {
            color: white;
        }
        .nav-link i {
            margin-right: 0.5rem;
            font-size: 0.85rem;
        }
        .nav-link.active {
            color: white;
            font-weight: 700;
        }
        .nav-link.active:before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background-color: white;
        }
        .content-wrapper {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: all 0.3s;
        }
        .content-wrapper-expanded {
            margin-left: 80px;
        }
        .topbar {
            height: var(--topbar-height);
            background-color: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 99;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
        }
        .topbar-expanded {
            left: 80px;
        }
        .topbar-toggler {
            color: var(--secondary-color);
            font-size: 1.2rem;
            background: none;
            border: none;
            cursor: pointer;
        }
        .topbar-divider {
            width: 0;
            border-right: 1px solid #e3e6f0;
            height: 2rem;
            margin: auto 1rem;
        }
        .user-info {
            display: flex;
            align-items: center;
            margin-left: auto;
        }
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }
        .user-name {
            color: var(--secondary-color);
            font-weight: 700;
            font-size: 0.85rem;
        }
        .content {
            padding: 1.5rem;
        }
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            border-radius: 0.35rem;
            margin-bottom: 1.5rem;
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h6 {
            font-weight: 700;
            font-size: 1rem;
            color: var(--primary-color);
            margin: 0;
        }
        .dropdown-menu {
            font-size: 0.85rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: 1px solid #e3e6f0;
        }
        .dropdown-item {
            padding: 0.5rem 1rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        .dropdown-item:hover {
            background-color: #f8f9fc;
            color: var(--secondary-color);
        }
        .dropdown-item i {
            margin-right: 0.5rem;
            font-size: 0.85rem;
        }
        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .sidebar-collapsed {
                margin-left: 0;
            }
            .content-wrapper {
                margin-left: 0;
            }
            .content-wrapper-expanded {
                margin-left: 0;
            }
            .topbar {
                left: 0;
            }
            .topbar-expanded {
                left: var(--sidebar-width);
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-user-graduate me-2"></i>
            <span>Absensi Siswa</span>
        </div>
        <hr class="sidebar-divider">
        
        @if(auth()->user()->isAdmin())
            <!-- Admin Navigation -->
            <div class="sidebar-heading">Admin</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="{{ route('admin.staff.index') }}">
                        <i class="fas fa-fw fa-user-tie"></i>
                        <span>Staff</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.rombel.*') ? 'active' : '' }}" href="{{ route('admin.rombel.index') }}">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Rombel</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.student.*') ? 'active' : '' }}" href="{{ route('admin.student.index') }}">
                        <i class="fas fa-fw fa-user-graduate"></i>
                        <span>Siswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendance.settings') ? 'active' : '' }}" href="{{ route('attendance.settings') }}">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Pengaturan Absensi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('attendance.report') ? 'active' : '' }}" href="{{ route('attendance.report') }}">
                        <i class="fas fa-fw fa-chart-bar"></i>
                        <span>Laporan Absensi</span>
                    </a>
                </li>
            </ul>
        @elseif(auth()->user()->isStudent())
            <!-- Student Navigation -->
            <div class="sidebar-heading">Siswa</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.attendance') ? 'active' : '' }}" href="{{ route('student.attendance') }}">
                        <i class="fas fa-fw fa-clock"></i>
                        <span>Absensi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.attendance.history') ? 'active' : '' }}" href="{{ route('student.attendance.history') }}">
                        <i class="fas fa-fw fa-history"></i>
                        <span>Riwayat Absensi</span>
                    </a>
                </li>
            </ul>
        @endif
        
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Akun</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </div>

    <!-- Topbar -->
    <div class="topbar" id="topbar">
        <button class="topbar-toggler" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="user-info">
            <img src="{{ auth()->user()->isAdmin() ? asset('img/admin.png') : (auth()->user()->isStudent() ? asset('storage/' . auth()->user()->student->photo) : asset('img/user.png')) }}" 
                 alt="User" onerror="this.src='https://via.placeholder.com/40'">
            <span class="user-name">{{ auth()->user()->name }}</span>
        </div>
    </div>

    <!-- Content Wrapper -->
    <div class="content-wrapper" id="contentWrapper">
        <div class="content">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const topbar = document.getElementById('topbar');
            const contentWrapper = document.getElementById('contentWrapper');
            const sidebarToggle = document.getElementById('sidebarToggle');
            
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
                topbar.classList.toggle('topbar-expanded');
                contentWrapper.classList.toggle('content-wrapper-expanded');
            });
        });
    </script>
    @yield('scripts')
</body>
</html>