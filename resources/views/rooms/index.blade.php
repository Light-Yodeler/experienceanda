@extends('layouts.admin')

@section('title', 'Ketersediaan Kamar')
@section('page-title', 'Papan Ketersediaan Kamar')

@section('content')
<div class="row mb-4">
    <!-- Stat 1: Total Kamar -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-primary h-100 py-2" style="border-left-color: #4e73df !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-primary">Total Kamar</div>
                        <div class="stat-value">{{ $stats['total'] }} Kamar</div>
                        <div class="text-xs text-muted font-weight-bold mt-1">Double: {{ $stats['double_total'] }} | Twin: {{ $stats['twin_total'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-door-open stat-icon text-primary fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Kamar Siap Pakai -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-success h-100 py-2" style="border-left-color: #1cc88a !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-success">Kamar Siap Pakai (Ready)</div>
                        <div class="stat-value text-success">{{ $stats['available'] }} Kamar</div>
                        <div class="text-xs text-muted font-weight-bold mt-1 text-success-50">Double: {{ $stats['double_available'] }} | Twin: {{ $stats['twin_available'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle stat-icon text-success fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Kamar Terisi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-danger h-100 py-2" style="border-left-color: #e74a3b !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-danger">Kamar Terisi (Occupied)</div>
                        <div class="stat-value text-danger">{{ $stats['occupied'] }} Kamar</div>
                        <div class="text-xs text-muted font-weight-bold mt-1">Double: {{ $stats['double_occupied'] }} | Twin: {{ $stats['twin_occupied'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-friends stat-icon text-danger fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Kamar Kotor -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-warning h-100 py-2" style="border-left-color: #f6c23e !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-warning">Kamar Kotor (Dirty)</div>
                        <div class="stat-value text-warning">{{ $stats['dirty'] }} Kamar</div>
                        <div class="text-xs text-muted font-weight-bold mt-1">Double: {{ $stats['double_dirty'] }} | Twin: {{ $stats['twin_dirty'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-broom stat-icon text-warning fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Controls -->
<div class="card shadow-sm mb-4">
    <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap">
        <div class="d-flex align-items-center flex-wrap mb-2 mb-md-0">
            <span class="font-weight-bold text-dark mr-3"><i class="fas fa-filter text-muted mr-1"></i> Filter Kamar:</span>
            
            <div class="btn-group btn-group-toggle mr-3 mb-1 mb-md-0" data-toggle="buttons">
                <label class="btn btn-outline-primary btn-sm active filter-type-btn" data-type="all">
                    <input type="radio" name="filter_type" checked> Semua Tipe
                </label>
                <label class="btn btn-outline-primary btn-sm filter-type-btn" data-type="double">
                    <input type="radio" name="filter_type"> Double
                </label>
                <label class="btn btn-outline-primary btn-sm filter-type-btn" data-type="twin">
                    <input type="radio" name="filter_type"> Twin
                </label>
            </div>

            <div class="btn-group btn-group-toggle mb-1 mb-md-0" data-toggle="buttons">
                <label class="btn btn-outline-dark btn-sm active filter-status-btn" data-status="all">
                    <input type="radio" name="filter_status" checked> Semua Status
                </label>
                <label class="btn btn-outline-success btn-sm filter-status-btn" data-status="ready">
                    <input type="radio" name="filter_status"> Kosong (Ready)
                </label>
                <label class="btn btn-outline-info btn-sm filter-status-btn" data-status="reserved">
                    <input type="radio" name="filter_status"> Rencana Check-in
                </label>
                <label class="btn btn-outline-warning btn-sm filter-status-btn" data-status="dirty">
                    <input type="radio" name="filter_status"> Kosong (Kotor)
                </label>
                <label class="btn btn-outline-danger btn-sm filter-status-btn" data-status="occupied">
                    <input type="radio" name="filter_status"> Terisi
                </label>
            </div>
        </div>
        
        <div>
            <span class="badge badge-success px-2 py-1 mr-2"><i class="fas fa-check-circle mr-1"></i> Ready (Bersih)</span>
            <span class="badge badge-info px-2 py-1 mr-2" style="background-color: #17a2b8 !important; color: #fff;"><i class="fas fa-clock mr-1"></i> Rencana Check-in</span>
            <span class="badge badge-warning px-2 py-1 mr-2"><i class="fas fa-broom mr-1"></i> Kotor</span>
            <span class="badge badge-danger px-2 py-1"><i class="fas fa-user-friends mr-1"></i> Terisi (Occupied)</span>
        </div>
    </div>
</div>

<!-- Visual Room Board Grid -->
<div class="row" id="roomGrid">
    @foreach($rooms as $room)
        @php 
            $activeGuest = $room->guests->firstWhere('status', 'checked_in');
            $expectedGuest = $room->guests->firstWhere('status', 'expected');
            
            $isOccupied = !is_null($activeGuest);
            $isExpected = !is_null($expectedGuest);
            
            $statusStr = 'ready';
            if ($isOccupied) {
                $statusStr = 'occupied';
            } elseif ($isExpected) {
                $statusStr = 'reserved';
            } elseif ($room->status === 'dirty') {
                $statusStr = 'dirty';
            }
        @endphp
        
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4 room-card-container" 
             data-type="{{ $room->type }}" 
             data-status="{{ $statusStr }}">
             
             @if($isOccupied)
                <!-- Occupied Room Card -->
                <div class="card room-card border-left-danger shadow h-100 room-occupied">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="room-number font-weight-bold mb-0">No. {{ $room->room_number }}</h3>
                                <span class="badge badge-{{ $room->type === 'double' ? 'primary' : 'warning' }} text-uppercase">
                                    {{ $room->type }}
                                </span>
                            </div>
                            <hr class="my-2">
                            <div class="guest-info">
                                <p class="mb-1 text-xs text-muted font-weight-bold">TAMU MENGINAP</p>
                                <h6 class="font-weight-bold text-dark mb-1"><i class="fas fa-user mr-1 text-muted"></i> {{ htmlspecialchars($activeGuest->formatted_name) }}</h6>
                                <p class="mb-1 text-muted small"><i class="fas fa-ticket-alt mr-1"></i> {{ $activeGuest->booking_id ?? 'Walk-in' }}</p>
                                <p class="mb-1 text-muted small"><i class="fas fa-users mr-1"></i> {{ $activeGuest->total_person }} Pax ({{ htmlspecialchars($activeGuest->nationality) }})</p>
                                @if($activeGuest->notes)
                                    <div class="alert alert-info py-1 px-2 my-1 small text-left" style="font-size:0.75rem; border-radius:0.4rem; border: 1px solid #bee5eb; background-color: #f0fafd; color: #0c5460;">
                                        <i class="fas fa-sticky-note text-info mr-1"></i> {{ htmlspecialchars($activeGuest->notes) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-danger font-weight-bold"><i class="fas fa-calendar-times mr-1"></i> Out: {{ $activeGuest->check_out_date->format('d M Y') }}</span>
                                <span class="badge badge-danger">Occupied</span>
                            </div>
                        </div>
                    </div>
                </div>
             @elseif($isExpected)
                <!-- Reserved / Expected Room Card -->
                <div class="card room-card border-left-info shadow h-100 room-reserved" style="border-left-color: #17a2b8 !important;">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="room-number font-weight-bold text-info mb-0">No. {{ $room->room_number }}</h3>
                                <span class="badge badge-{{ $room->type === 'double' ? 'primary' : 'warning' }} text-uppercase">
                                    {{ $room->type }}
                                </span>
                            </div>
                            <hr class="my-2">
                            <div class="guest-info">
                                <p class="mb-1 text-xs text-info font-weight-bold">RENCANA CHECK-IN</p>
                                <h6 class="font-weight-bold text-dark mb-1"><i class="fas fa-user mr-1 text-muted"></i> {{ htmlspecialchars($expectedGuest->formatted_name) }}</h6>
                                <p class="mb-1 text-muted small"><i class="fas fa-ticket-alt mr-1"></i> {{ $expectedGuest->booking_id ?? 'Walk-in' }}</p>
                                <p class="mb-1 text-muted small"><i class="fas fa-users mr-1"></i> {{ $expectedGuest->total_person }} Pax ({{ htmlspecialchars($expectedGuest->nationality) }})</p>
                                @if($expectedGuest->notes)
                                    <div class="alert alert-info py-1 px-2 my-1 small text-left" style="font-size:0.75rem; border-radius:0.4rem; border: 1px solid #bee5eb; background-color: #f0fafd; color: #0c5460;">
                                        <i class="fas fa-sticky-note text-info mr-1"></i> {{ htmlspecialchars($expectedGuest->notes) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-info font-weight-bold"><i class="fas fa-calendar-check mr-1"></i> In: {{ $expectedGuest->check_in_date->format('d M Y') }}</span>
                                <span class="badge badge-info">Reserved</span>
                            </div>
                            <button class="btn btn-info btn-xs font-weight-bold btn-block btn-checkin-expected" data-id="{{ $expectedGuest->id }}">
                                <i class="fas fa-sign-in-alt mr-1"></i> Check-in Tamu Ini
                            </button>
                        </div>
                    </div>
                </div>
             @elseif($room->status === 'dirty')
                <!-- Dirty Room Card (Vacant but needs cleaning) -->
                <div class="card room-card border-left-warning shadow h-100 room-dirty">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="room-number font-weight-bold text-warning mb-0">No. {{ $room->room_number }}</h3>
                                <span class="badge badge-{{ $room->type === 'double' ? 'primary' : 'warning' }} text-uppercase">
                                    {{ $room->type }}
                                </span>
                            </div>
                            <hr class="my-2">
                             <div class="py-3 text-center">
                                 <i class="fas fa-broom text-warning fa-3x mb-2"></i>
                                 <h6 class="text-warning font-weight-bold mb-0">Kamar Kotor</h6>
                                 @if($room->notes)
                                     <div class="alert alert-warning py-1 px-2 my-2 small text-left font-weight-bold" style="border-radius: 0.5rem; border: 1px solid #ffeeba;">
                                         <i class="fas fa-info-circle mr-1"></i> {{ $room->notes }}
                                     </div>
                                 @else
                                     <small class="text-muted">Perlu dibersihkan sebelum check-in</small>
                                 @endif
                             </div>
                        </div>
                        <div class="mt-2 text-center border-top pt-2">
                            <button class="btn btn-warning btn-xs font-weight-bold btn-block btn-mark-ready" data-id="{{ $room->id }}">
                                <i class="fas fa-magic mr-1"></i> Selesai Bersihkan
                            </button>
                        </div>
                    </div>
                </div>
             @else
                <!-- Available Room Card (Clickable to Check-in) -->
                <a href="{{ route('guests.index') }}?room_id={{ $room->id }}" class="text-decoration-none h-100 d-block">
                    <div class="card room-card border-left-success shadow h-100 room-available">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                 <div class="d-flex justify-content-between align-items-center mb-2">
                                     <h3 class="room-number font-weight-bold text-success mb-0">No. {{ $room->room_number }}</h3>
                                     <div class="d-flex align-items-center">
                                         <button class="btn btn-outline-warning btn-xs mr-2 btn-mark-dirty-prompt" data-id="{{ $room->id }}" title="Tandai Kotor / Perbaikan">
                                             <i class="fas fa-exclamation-triangle"></i>
                                         </button>
                                         <span class="badge badge-{{ $room->type === 'double' ? 'primary' : 'warning' }} text-uppercase">
                                             {{ $room->type }}
                                         </span>
                                     </div>
                                 </div>
                                <hr class="my-2">
                                <div class="py-3 text-center">
                                    <i class="fas fa-check-circle text-success fa-3x mb-2"></i>
                                    <h6 class="text-success font-weight-bold mb-0">Kamar Kosong</h6>
                                    <small class="text-muted">Siap untuk digunakan (Ready)</small>
                                </div>
                            </div>
                            <div class="mt-2 text-center border-top pt-2 action-text">
                                <span class="btn btn-success btn-xs font-weight-bold btn-block">
                                    <i class="fas fa-plus mr-1"></i> Check-in Kamar Ini
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
             @endif
        </div>
    @endforeach
</div>
@endsection

@push('styles')
<style>
    .room-card {
        border: none;
        border-radius: .75rem;
        transition: all .25s ease;
        overflow: hidden;
    }
    
    .room-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,.12) !important;
    }

    .room-available {
        border-left: 5px solid #1cc88a !important;
        background-color: #fff;
    }

    .room-available:hover {
        background-color: #f8fff9;
    }

    .room-dirty {
        border-left: 5px solid #f6c23e !important;
        background-color: #fff;
    }

    .room-dirty:hover {
        background-color: #fffdf5;
    }

    .room-reserved {
        border-left: 5px solid #17a2b8 !important;
        background-color: #fff;
    }

    .room-reserved:hover {
        background-color: #f5fcfd;
    }

    .room-occupied {
        border-left: 5px solid #e74a3b !important;
        background-color: #fff;
    }

    .room-number {
        color: #4e73df;
    }

    .action-text {
        opacity: 0.8;
        transition: all 0.2s ease;
    }

    .room-available:hover .action-text {
        opacity: 1;
    }
    
    .text-xxs {
        font-size: .65rem;
    }

    .btn-xs {
        font-size: .75rem;
        padding: .2rem .4rem;
        border-radius: .25rem;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let activeType = 'all';
    let activeStatus = 'all';

    // Filter Type Handler
    $('.filter-type-btn').on('click', function() {
        activeType = $(this).data('type');
        applyFilters();
    });

    // Filter Status Handler
    $('.filter-status-btn').on('click', function() {
        activeStatus = $(this).data('status');
        applyFilters();
    });

    // Filter Logic
    function applyFilters() {
        $('.room-card-container').each(function() {
            const card = $(this);
            const type = card.data('type');
            const status = card.data('status');

            const typeMatch = (activeType === 'all' || type === activeType);
            const statusMatch = (activeStatus === 'all' || status === activeStatus);

            if (typeMatch && statusMatch) {
                card.fadeIn(200);
            } else {
                card.fadeOut(200);
            }
        });
    }

    // Mark Room as Ready
    $('.btn-mark-ready').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Konfirmasi Kamar Bersih',
            text: 'Apakah kamar ini sudah selesai dibersihkan dan siap digunakan kembali?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kamar Bersih!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/rooms/${id}/status`,
                    type: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: 'ready'
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Gagal memperbarui status kamar.', 'error');
                    }
                });
            }
        });
    });

    // Mark Room as Dirty with reason
    $('.btn-mark-dirty-prompt').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Tandai Kamar Kotor / Tidak Siap',
            input: 'text',
            inputLabel: 'Masukkan alasan atau keterangan (opsional):',
            inputPlaceholder: 'Contoh: AC Rusak, Perbaikan Pintu, Bersihkan Kasur...',
            showCancelButton: true,
            confirmButtonColor: '#f6c23e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Tandai Kotor',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const notes = result.value || '';
                $.ajax({
                    url: `/rooms/${id}/status`,
                    type: 'PATCH',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: 'dirty',
                        notes: notes
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Gagal memperbarui status kamar.', 'error');
                    }
                });
            }
        });
    });

    // Check-in Expected Guest from Board
    $('.btn-checkin-expected').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Check-in',
            text: 'Apakah tamu ini telah tiba dan bersiap untuk check-in sekarang?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Check-in sekarang!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/guests/${id}/checkin`,
                    type: 'POST',
                    data: {
                        _method: 'PATCH',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal memproses check-in.';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            }
        });
    });
});
</script>
@endpush
