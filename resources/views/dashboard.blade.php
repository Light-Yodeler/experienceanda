<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard — {{ $hotelName }}</title>

    @if($hotelLogo)
        <link rel="shortcut icon" href="{{ asset($hotelLogo) }}" type="image/x-icon">
        <link rel="icon" href="{{ asset($hotelLogo) }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @endif

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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

    @can('view-guests')
    <!-- Tamu Rencana Check-in Hari Ini -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: .75rem;">
        <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
            <h5 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-clock text-warning mr-2"></i>Rencana Kedatangan Tamu Hari Ini
            </h5>
            <span class="badge badge-warning text-dark font-weight-bold px-3 py-2" style="border-radius: 20px;">
                {{ $todayExpectedGuests->count() }} Tamu Dijadwalkan
            </span>
        </div>
        <div class="card-body p-0">
            @if($todayExpectedGuests->isEmpty())
                <div class="text-center py-5">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='none' stroke='%23d1d3e2' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2'%3E%3C/path%3E%3Ccircle cx='9' cy='7' r='4'%3E%3C/circle%3E%3Cpath d='M23 21v-2a4 4 0 0 0-3-3.87'%3E%3C/path%3E%3Cpath d='M16 3.13a4 4 0 0 1 0 7.75'%3E%3C/path%3E%3C/svg%3E" alt="No expected guests" class="mb-3" style="opacity: 0.8; max-height: 80px;">
                    <h6 class="text-muted font-weight-bold">Tidak Ada Rencana Check-in Hari Ini</h6>
                    <p class="text-muted small mb-0">Semua tamu terjadwal check-in hari ini sudah masuk atau belum ada registrasi baru.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: .9rem;">
                        <thead class="bg-light text-muted uppercase font-weight-bold" style="font-size: .75rem; letter-spacing: 0.5px;">
                            <tr>
                                <th class="border-0 pl-4 py-3">Nama Tamu</th>
                                <th class="border-0 py-3">Tipe</th>
                                <th class="border-0 py-3">Booking ID</th>
                                <th class="border-0 py-3">Negara</th>
                                <th class="border-0 py-3">Kamar yang Disiapkan</th>
                                <th class="border-0 py-3">Jumlah Pax</th>
                                <th class="border-0 text-center pr-4 py-3" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($todayExpectedGuests as $guest)
                                <tr>
                                    <td class="pl-4 py-3 font-weight-bold text-dark">
                                        {{ $guest->formatted_name }}
                                        @if($guest->notes)
                                            <br>
                                            <small class="text-info font-weight-bold" title="Catatan">
                                                <i class="fas fa-sticky-note mr-1"></i>{{ $guest->notes }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($guest->type === 'online')
                                            <span class="badge badge-info"><i class="fas fa-globe mr-1"></i>Online</span>
                                        @else
                                            <span class="badge badge-warning text-dark"><i class="fas fa-walking mr-1"></i>Walk-in</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <code class="text-primary font-weight-bold">{{ $guest->booking_id ?? '-' }}</code>
                                    </td>
                                    <td class="py-3">{{ $guest->nationality }}</td>
                                    <td class="py-3">
                                        @foreach($guest->rooms as $room)
                                            <span class="badge badge-secondary px-2 py-1 font-weight-bold">Kamar {{ $room->room_number }}</span>
                                        @endforeach
                                    </td>
                                    <td class="py-3"><span class="font-weight-bold text-dark">{{ $guest->total_person }}</span> Pax</td>
                                    <td class="text-center pr-4 py-3">
                                        <button class="btn btn-success btn-sm btn-block btn-checkin font-weight-bold" 
                                                data-id="{{ $guest->id }}" 
                                                data-name="{{ $guest->formatted_name }}"
                                                data-rooms="{{ $guest->rooms->pluck('room_number')->implode(', ') }}">
                                            <i class="fas fa-sign-in-alt mr-1"></i> Check-in
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    @endcan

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
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.btn-checkin').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const rooms = $(this).data('rooms');

            Swal.fire({
                title: 'Konfirmasi Check-in',
                html: `Apakah tamu <strong>${name}</strong> (Kamar: ${rooms}) telah tiba dan bersiap untuk check-in sekarang?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Check-in sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang mendaftarkan check-in tamu...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: `/guests/${id}/checkin`,
                        type: 'PATCH',
                        success: function(res) {
                            if (res.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: res.message,
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                setTimeout(() => window.location.reload(), 1500);
                            }
                        },
                        error: function(xhr) {
                            let msg = 'Terjadi kesalahan saat memproses check-in.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                title: 'Gagal!',
                                text: msg,
                                icon: 'error',
                                confirmButtonColor: '#4e73df'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
</body>
</html>
