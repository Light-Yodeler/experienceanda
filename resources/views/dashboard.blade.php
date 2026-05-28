<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard — {{ $hotelName }}</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f8f9fc;
            color: #5a5c69;
        }
        .navbar {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            box-shadow: 0 2px 10px rgba(78,115,223,.3);
        }
        .navbar-brand { font-weight: 800; font-size: 1.1rem; letter-spacing: 1px; }
        .welcome-card {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border-radius: 1rem;
            color: white;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }
        .welcome-card::after {
            content: '\f007';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            right: 2rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 8rem;
            opacity: .1;
        }
        .welcome-card h2 { font-weight: 800; font-size: 1.8rem; }
        .info-card { border: none; border-radius: .75rem; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .info-card .card-body { padding: 1.5rem; }
        footer { text-align:center; padding: 1.5rem; color: #858796; font-size: .8rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            @if($hotelLogo)
                <img src="{{ asset($hotelLogo) }}" alt="Logo" class="mr-2" style="max-height: 45px; border-radius: 0.2rem;">
            @else
                <i class="fas fa-hotel mr-2"></i>
            @endif
            {{ $hotelName }}
        </a>
        <div class="d-flex align-items-center">
            @can('view-guests')
                <a href="{{ route('guests.index') }}" class="btn btn-outline-light btn-sm mr-3">
                    <i class="fas fa-bed mr-1"></i> Manajemen Tamu
                </a>
            @endcan
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm mr-3">
                    <i class="fas fa-tachometer-alt mr-1"></i> Admin Panel
                </a>
            @endif
            <div class="dropdown">
                <a class="text-white d-flex align-items-center dropdown-toggle text-decoration-none" href="#"
                   data-toggle="dropdown">
                    <div style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.2);
                                display:flex;align-items:center;justify-content:center;font-weight:700;margin-right:.5rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span style="font-size:.9rem;font-weight:700;">{{ auth()->user()->name }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-header">
                        <strong>{{ auth()->user()->name }}</strong><br>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <!-- Welcome Banner -->
    <div class="welcome-card mb-4">
        <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
        <p class="mb-2" style="opacity:.85;">
            Anda login sebagai
            <span class="badge badge-light text-primary font-weight-bold">
                {{ auth()->user()->roles->first()?->name ?? 'No Role' }}
            </span>
        </p>
        <small style="opacity:.7;">{{ now()->format('l, d F Y') }}</small>
    </div>

    @php
        $roomCount = \App\Models\Room::count();
        $occupiedRoomCount = \App\Models\Room::whereHas('guests', function($q) {
            $q->where('status', 'checked_in');
        })->count();
        $dirtyRoomCount = \App\Models\Room::whereDoesntHave('guests', function($q) {
            $q->where('status', 'checked_in');
        })->where('status', 'dirty')->count();
        $readyRoomCount = $roomCount - $occupiedRoomCount - $dirtyRoomCount;
    @endphp

    <!-- Quick Access Row -->
    <div class="row">
        @can('view-guests')
        <div class="col-md-6 mb-4">
            <div class="card info-card h-100 shadow-sm" style="border-left: 4px solid #28a745;">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="font-weight-bold mb-1 text-dark"><i class="fas fa-hotel text-success mr-2"></i>Sistem Check-in Tamu</h5>
                        <p class="text-muted mb-3 small">Kelola pendaftaran tamu hari ini, input tamu walk-in maupun booking online secara real-time.</p>
                    </div>
                    <a href="{{ route('guests.index') }}" class="btn btn-success font-weight-bold btn-block mt-auto">
                        <i class="fas fa-bed mr-2"></i> Manajemen & Input Tamu
                    </a>
                </div>
            </div>
        </div>
        @endcan
        
        <div class="col-md-{{ auth()->user()->can('view-guests') ? '6' : '12' }} mb-4">
            <div class="card info-card h-100 shadow-sm" style="border-left: 4px solid #4e73df;">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="font-weight-bold mb-1 text-dark"><i class="fas fa-door-open text-primary mr-2"></i>Papan Ketersediaan Kamar</h5>
                        <p class="text-muted mb-3 small">
                            Pantau status 14 Kamar Double & Twin. Saat ini: <strong>{{ $readyRoomCount }} Kamar Ready</strong> ({{ $dirtyRoomCount }} Perlu Dibersihkan) dari {{ $roomCount }} Kamar.
                        </p>
                    </div>
                    <a href="{{ route('rooms.index') }}" class="btn btn-primary font-weight-bold btn-block mt-auto">
                        <i class="fas fa-eye mr-2"></i> Lihat Ketersediaan Kamar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="info-card card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width:44px;height:44px;border-radius:.5rem;background:#e8f0fe;display:flex;align-items:center;justify-content:center;margin-right:1rem;">
                            <i class="fas fa-user text-primary"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="font-size:.9rem;">Profil Anda</div>
                            <div class="text-muted" style="font-size:.8rem;">Informasi akun</div>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0" style="font-size:.85rem;">
                        <tr>
                            <td class="text-muted pl-0">Nama</td>
                            <td class="font-weight-bold">{{ auth()->user()->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-0">Email</td>
                            <td class="font-weight-bold">{{ auth()->user()->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-0">Role</td>
                            <td>
                                @foreach(auth()->user()->roles as $role)
                                    <span class="badge badge-primary">{{ $role->name }}</span>
                                @endforeach
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="info-card card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width:44px;height:44px;border-radius:.5rem;background:#e8f8f1;display:flex;align-items:center;justify-content:center;margin-right:1rem;">
                            <i class="fas fa-key text-success"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="font-size:.9rem;">Hak Akses</div>
                            <div class="text-muted" style="font-size:.8rem;">Permissions Anda</div>
                        </div>
                    </div>
                    @php $perms = auth()->user()->getAllPermissions(); @endphp
                    @if($perms->isEmpty())
                        <p class="text-muted small mb-0">Tidak ada permission khusus.</p>
                    @else
                        @foreach($perms as $perm)
                            <span class="badge badge-info mr-1 mb-1">{{ $perm->name }}</span>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="info-card card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width:44px;height:44px;border-radius:.5rem;background:#fff3cd;display:flex;align-items:center;justify-content:center;margin-right:1rem;">
                            <i class="fas fa-info-circle text-warning"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold" style="font-size:.9rem;">Informasi</div>
                            <div class="text-muted" style="font-size:.8rem;">Sistem</div>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0" style="font-size:.85rem;">
                        <tr>
                            <td class="text-muted pl-0">Laravel</td>
                            <td class="font-weight-bold">{{ app()->version() }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-0">PHP</td>
                            <td class="font-weight-bold">{{ PHP_VERSION }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-0">Login</td>
                            <td class="font-weight-bold" style="font-size:.75rem;">{{ now()->format('H:i, d M Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>{!! $hotelCopyright !!}</footer>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
