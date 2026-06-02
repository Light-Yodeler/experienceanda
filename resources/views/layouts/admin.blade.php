<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ $hotelName }}</title>

    @if($hotelLogo)
        <link rel="shortcut icon" href="{{ asset($hotelLogo) }}" type="image/x-icon">
        <link rel="icon" href="{{ asset($hotelLogo) }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @endif

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --danger: #e74a3b;
            --warning: #f6c23e;
            --dark: #5a5c69;
            --sidebar-bg: #4e73df;
            --sidebar-bg-dark: #224abe;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
            color: #5a5c69;
        }

        /* ---- SIDEBAR ---- */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg) 10%, var(--sidebar-bg-dark) 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: all 0.3s;
            box-shadow: 4px 0 15px rgba(0,0,0,.1);
        }

        #sidebar .sidebar-brand {
            padding: 1.5rem 1rem;
            text-align: center;
            background: rgba(0,0,0,.1);
        }

        #sidebar .sidebar-brand h1 {
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 2px;
            margin: 0;
        }

        #sidebar .sidebar-brand span {
            font-weight: 300;
            color: rgba(255,255,255,.7);
            font-size: .75rem;
        }

        #sidebar .nav-item {
            position: relative;
        }

        #sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: .8rem 1.2rem;
            display: flex;
            align-items: center;
            font-weight: 600;
            font-size: .85rem;
            transition: all .2s;
            border-left: 4px solid transparent;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.1);
            border-left-color: #fff;
        }

        #sidebar .nav-link i {
            width: 20px;
            margin-right: .75rem;
            font-size: .9rem;
        }

        #sidebar hr {
            border-color: rgba(255,255,255,.15);
            margin: .5rem 1rem;
        }

        #sidebar .sidebar-heading {
            color: rgba(255,255,255,.5);
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .1rem;
            text-transform: uppercase;
            padding: .5rem 1.2rem;
        }

        /* ---- MAIN CONTENT ---- */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ---- TOPBAR ---- */
        #topbar {
            background: #fff;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        #topbar .topbar-brand {
            font-weight: 700;
            font-size: 1rem;
            color: var(--dark);
        }

        .topbar-divider {
            width: 0;
            border-right: 1px solid #e3e6f0;
            height: 2rem;
            margin: 0 1rem;
        }

        .user-info .user-name {
            font-weight: 700;
            font-size: .85rem;
            color: var(--dark);
        }

        .user-info .user-role {
            font-size: .7rem;
            color: var(--secondary);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .9rem;
        }

        /* ---- PAGE CONTENT ---- */
        .page-content {
            padding: 1.5rem;
            flex: 1;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h2 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--dark);
            margin: 0;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            font-size: .8rem;
            margin: 0;
        }

        /* ---- CARDS ---- */
        .card {
            border: none;
            border-radius: .5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e3e6f0;
            padding: .85rem 1.25rem;
            font-weight: 700;
            border-radius: .5rem .5rem 0 0 !important;
        }

        .stat-card {
            border-left: 4px solid;
            padding: 1rem 1.25rem;
        }

        .stat-card .stat-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1rem;
            color: var(--secondary);
            margin-bottom: .25rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-card .stat-icon {
            font-size: 2rem;
            opacity: .3;
        }

        /* ---- TABLES ---- */
        .table td, .table th {
            vertical-align: middle;
            font-size: .85rem;
        }

        /* ---- BUTTONS ---- */
        .btn-sm {
            font-size: .75rem;
            padding: .25rem .6rem;
        }

        /* ---- FOOTER ---- */
        footer {
            background: #fff;
            text-align: center;
            padding: .75rem;
            font-size: .8rem;
            color: var(--secondary);
            border-top: 1px solid #e3e6f0;
        }

        /* ---- TOAST ---- */
        #toast-container {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 9999;
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="sidebar-brand text-center d-flex flex-column align-items-center justify-content-center py-4 px-2" style="background: rgba(0,0,0,.15); border-bottom: 1px solid rgba(255,255,255,0.1);">
        @if($hotelLogo)
            <img src="{{ asset($hotelLogo) }}" alt="Logo" class="img-fluid mb-2 shadow-sm" style="max-height: 90px; max-width: 180px; object-fit: contain; border-radius: 0.5rem; transition: all 0.3s;">
        @else
            <div class="brand-icon mb-2" style="width: 50px; height: 50px; background: rgba(255,255,255,.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                <i class="fas fa-hotel text-white"></i>
            </div>
        @endif
        <h1 class="h6 font-weight-bold text-white mb-1" style="font-size: 0.9rem; letter-spacing: 0.5px; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; width: 100%;">
            {{ $hotelName }}
        </h1>
        <span style="font-weight: 300; color: rgba(255,255,255,.7); font-size: .7rem; letter-spacing: 1px;">
            {{ auth()->user()->hasRole('admin') ? 'ADMIN PANEL' : 'STAFF PANEL' }}
        </span>
    </div>

    <nav class="mt-2">
        <div class="sidebar-heading">Menu Utama</div>

        @can('view-admin-dashboard')
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard Admin
            </a>
        </div>
        @endcan

        @can('view-guests')
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('guests.*') ? 'active' : '' }}"
               href="{{ route('guests.index') }}">
                <i class="fas fa-bed"></i>
                Manajemen Tamu
            </a>
        </div>
        @endcan

        @can('view-invoices')
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}"
               href="{{ route('invoices.index') }}">
                <i class="fas fa-file-invoice-dollar"></i>
                Invoice / Tagihan
            </a>
        </div>
        @endcan

        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}"
               href="{{ route('rooms.index') }}">
                <i class="fas fa-door-open"></i>
                Ketersediaan Kamar
            </a>
        </div>

        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
               href="{{ route('reports.rooms') }}">
                <i class="fas fa-file-excel"></i>
                Laporan Kamar
            </a>
        </div>

        <hr>
        <div class="sidebar-heading">Manajemen Akses</div>

        @can('view-users')
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               href="{{ route('admin.users.index') }}">
                <i class="fas fa-users"></i>
                Users
            </a>
        </div>
        @endcan

        @can('view-roles')
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
               href="{{ route('admin.roles.index') }}">
                <i class="fas fa-user-tag"></i>
                Roles
            </a>
        </div>
        @endcan

        @can('view-permissions')
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}"
               href="{{ route('admin.permissions.index') }}">
                <i class="fas fa-key"></i>
                Permissions
            </a>
        </div>
        @endcan

        @if(auth()->user()->hasRole('admin'))
        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}"
               href="{{ route('admin.bank-accounts.index') }}">
                <i class="fas fa-university"></i>
                Rekening Perusahaan
            </a>
        </div>

        <div class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
               href="{{ route('admin.settings.index') }}">
                <i class="fas fa-cog"></i>
                Pengaturan
            </a>
        </div>
        @endif

        <hr>
        <div class="sidebar-heading">Akun</div>

        <div class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="fas fa-home"></i>
                Kembali ke App
            </a>
        </div>

        <div class="nav-item">
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </form>
        </div>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div id="main-content">

    <!-- TOPBAR -->
    <div id="topbar">
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-dark d-md-none mr-2" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <span class="topbar-brand d-none d-sm-inline">
                @yield('page-title', 'Dashboard')
            </span>
        </div>
        <div class="d-flex align-items-center">
            <div class="topbar-divider"></div>
            <div class="user-info mr-3 text-right">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->roles->first()?->name ?? 'No Role' }}</div>
            </div>
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="page-content">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer>
        {!! $hotelCopyright !!} &mdash; Admin Panel
    </footer>
</div>

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<!-- Bootstrap 4 JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Setup AJAX CSRF token globally
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Sidebar toggle for mobile
    $('#sidebarToggle').on('click', function() {
        $('#sidebar').toggleClass('show');
    });

    // Toast helper
    function showToast(message, type = 'success') {
        const icons = { success: '✅', error: '❌', warning: '⚠️' };
        const colors = { success: '#1cc88a', error: '#e74a3b', warning: '#f6c23e' };
        const toast = $(`
            <div class="alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'warning'} 
                 d-flex align-items-center shadow" 
                 style="min-width:280px; animation: slideIn .3s ease;">
                <span class="mr-2">${icons[type]}</span>
                <span>${message}</span>
            </div>
        `);
        $('#toast-container').append(toast);
        setTimeout(() => toast.fadeOut(400, () => toast.remove()), 3500);
    }

    // AJAX error handler
    function handleAjaxError(xhr) {
        if (xhr.status === 422 && xhr.responseJSON?.errors && Object.keys(xhr.responseJSON.errors).length > 0) {
            const errors = xhr.responseJSON.errors;
            const messages = Object.values(errors).flat();
            showToast(messages.join('<br>'), 'error');
        } else {
            const msg = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
            showToast(msg, 'error');
        }
    }
</script>

<style>
@keyframes slideIn {
    from { transform: translateX(60px); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
</style>

@stack('scripts')
</body>
</html>
