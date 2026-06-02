@extends('layouts.admin')

@section('title', 'Manajemen Tamu')
@section('page-title', 'Manajemen Check-in Tamu')

@section('content')
<div class="row mb-4">
    <!-- Stat 1: Rencana Check-in Hari Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-warning h-100 py-2" style="border-left-color: #f6c23e !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-warning">Rencana Check-in Hari Ini</div>
                        <div class="stat-value">{{ $stats['expected_today'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock stat-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Telah Check-in Hari Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-primary h-100 py-2" style="border-left-color: #4e73df !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-primary">Telah Check-in Hari Ini</div>
                        <div class="stat-value">{{ $stats['checkin_today'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-sign-in-alt stat-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Rencana Check-out Hari Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-info h-100 py-2" style="border-left-color: #36b9cc !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-info">Rencana Check-out Hari Ini</div>
                        <div class="stat-value">{{ $stats['checkout_today'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-sign-out-alt stat-icon text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Tamu Aktif (Checked In) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-success h-100 py-2" style="border-left-color: #1cc88a !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-success">Tamu Aktif Ter-in</div>
                        <div class="stat-value">{{ $stats['active_guests'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bed stat-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Daftar Tamu Check-in</h6>
        @can('create-guests')
        <button class="btn btn-success btn-sm font-weight-bold" id="btnTambahTamu">
            <i class="fas fa-plus mr-1"></i> Check-in Tamu Baru
        </button>
        @endcan
    </div>
    <div class="card-body">
        <!-- Status Filter Tabs -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group btn-group-toggle shadow-sm" data-toggle="buttons" id="statusFilterGroup">
                    <label class="btn btn-outline-primary active btn-sm px-3 font-weight-bold">
                        <input type="radio" name="filter_status" value="all" checked autocomplete="off"> Semua Tamu
                    </label>
                    <label class="btn btn-outline-warning btn-sm px-3 font-weight-bold">
                        <input type="radio" name="filter_status" value="expected" autocomplete="off"> <i class="fas fa-clock mr-1"></i> Akan Check-In
                    </label>
                    <label class="btn btn-outline-success btn-sm px-3 font-weight-bold">
                        <input type="radio" name="filter_status" value="checked_in" autocomplete="off"> <i class="fas fa-check-circle mr-1"></i> Checked In
                    </label>
                    <label class="btn btn-outline-secondary btn-sm px-3 font-weight-bold">
                        <input type="radio" name="filter_status" value="checked_out" autocomplete="off"> <i class="fas fa-history mr-1"></i> Checked Out
                    </label>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="guestTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Tgl Registrasi</th>
                        <th>Nama Tamu</th>
                        <th>Tipe</th>
                        <th>Booking ID</th>
                        <th>Kewarganegaraan</th>
                        <th>No Kamar</th>
                        <th>Jml Kamar</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Malam</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Staf</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form (Tambah / Edit) -->
<div class="modal fade" id="guestModal" tabindex="-1" role="dialog" aria-labelledby="guestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="guestModalLabel">
                    <i class="fas fa-hotel mr-2"></i> <span id="modalTitleText">Check-in Tamu Baru</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="guestForm">
                <input type="hidden" id="guest_id" name="guest_id">
                <div class="modal-body bg-light">
                    
                    <div class="row">
                        <!-- Tipe Booking & Booking ID -->
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark">Jenis Pendaftaran <span class="text-danger">*</span></label>
                            <div class="btn-group-toggle d-flex" data-toggle="buttons">
                                <label class="btn btn-outline-info active flex-fill mr-2" id="label_type_online">
                                    <input type="radio" name="type" id="type_online" value="online" checked autocomplete="off">
                                    <i class="fas fa-globe mr-1"></i> Online Booking
                                </label>
                                <label class="btn btn-outline-warning flex-fill" id="label_type_walk_in">
                                    <input type="radio" name="type" id="type_walk_in" value="walk_in" autocomplete="off">
                                    <i class="fas fa-walking mr-1"></i> Walk-in (Go Show)
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6 form-group" id="booking_id_container">
                            <label for="booking_id" class="font-weight-bold text-dark">Booking ID <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-ticket-alt"></i></span>
                                </div>
                                <input type="text" class="form-control" id="booking_id" name="booking_id" placeholder="Contoh: BK-99482A" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Nama Tamu & Total Orang -->
                        <div class="col-md-8 form-group">
                            <label for="name" class="font-weight-bold text-dark">Nama Tamu Utama <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select class="form-control" id="title" name="title" style="max-width: 120px; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                    <option value="">Tanpa Gelar</option>
                                    <option value="Mr.">Mr.</option>
                                    <option value="Mrs.">Mrs.</option>
                                    <option value="Ms.">Ms.</option>
                                </select>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Nama lengkap sesuai identitas" style="border-top-left-radius: 0; border-bottom-left-radius: 0;" required>
                            </div>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="total_person" class="font-weight-bold text-dark">Jumlah Pax <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                </div>
                                <input type="number" class="form-control" id="total_person" name="total_person" value="1" min="1" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Kewarganegaraan & Nomor Kamar -->
                        <div class="col-md-6 form-group">
                            <label for="nationality" class="font-weight-bold text-dark">Kebangsaan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-flag"></i></span>
                                </div>
                                <input type="text" class="form-control" id="nationality" name="nationality" placeholder="Contoh: Indonesia, Malaysia, etc." required>
                            </div>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-dark d-block">Pilih Kamar <span class="text-danger">*</span></label>
                            <div class="card p-2 shadow-sm" style="max-height: 180px; overflow-y: auto; background: #fff; border: 1px solid #ced4da; border-radius: 0.25rem;">
                                <div class="row">
                                    <!-- Double Room -->
                                    <div class="col-6 border-right">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 pb-1 border-bottom" style="font-size: 0.7rem;">Double Room</div>
                                        @foreach($rooms->where('type', 'double') as $room)
                                            @php 
                                                $activeGuest = $room->guests->firstWhere('status', 'checked_in');
                                                $expectedGuest = $room->guests->firstWhere('status', 'expected');
                                                $isOcc = !is_null($activeGuest);
                                                $isExpected = !is_null($expectedGuest);
                                            @endphp
                                            <div class="custom-control custom-checkbox mb-1">
                                                <input type="checkbox" class="custom-control-input room-checkbox" 
                                                       name="rooms[]" value="{{ $room->id }}" id="room_{{ $room->id }}"
                                                       data-occupied="{{ $isOcc ? 'true' : 'false' }}"
                                                       data-expected="{{ $isExpected ? 'true' : 'false' }}"
                                                       data-status="{{ $room->status }}">
                                                <label class="custom-control-label text-dark font-weight-bold" for="room_{{ $room->id }}" style="font-size:0.8rem;">
                                                    {{ $room->room_number }} 
                                                    <span class="room-status-badge-container" id="room_badge_container_{{ $room->id }}">
                                                        @if($isOcc)
                                                            <span class="badge badge-danger text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;">Terisi</span>
                                                        @elseif($isExpected)
                                                            <span class="badge badge-info text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;" title="Disiapkan untuk tamu: {{ $expectedGuest->formatted_name }}">Disiapkan ({{ $expectedGuest->formatted_name }})</span>
                                                        @elseif($room->status === 'dirty')
                                                            <span class="badge badge-warning text-xxs font-weight-normal ml-1" 
                                                                  style="font-size:0.6rem; padding: 0.15em 0.4em;"
                                                                  title="{{ $room->notes ?? 'Perlu dibersihkan' }}">
                                                                Kotor{{ $room->notes ? ' (' . htmlspecialchars($room->notes) . ')' : '' }}
                                                            </span>
                                                        @endif
                                                    </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- Twin Room -->
                                    <div class="col-6">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1 pb-1 border-bottom" style="font-size: 0.7rem;">Twin Room</div>
                                        @foreach($rooms->where('type', 'twin') as $room)
                                            @php 
                                                $activeGuest = $room->guests->firstWhere('status', 'checked_in');
                                                $expectedGuest = $room->guests->firstWhere('status', 'expected');
                                                $isOcc = !is_null($activeGuest);
                                                $isExpected = !is_null($expectedGuest);
                                            @endphp
                                            <div class="custom-control custom-checkbox mb-1">
                                                <input type="checkbox" class="custom-control-input room-checkbox" 
                                                       name="rooms[]" value="{{ $room->id }}" id="room_{{ $room->id }}"
                                                       data-occupied="{{ $isOcc ? 'true' : 'false' }}"
                                                       data-expected="{{ $isExpected ? 'true' : 'false' }}"
                                                       data-status="{{ $room->status }}">
                                                <label class="custom-control-label text-dark font-weight-bold" for="room_{{ $room->id }}" style="font-size:0.8rem;">
                                                    {{ $room->room_number }}
                                                    <span class="room-status-badge-container" id="room_badge_container_{{ $room->id }}">
                                                        @if($isOcc)
                                                            <span class="badge badge-danger text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;">Terisi</span>
                                                        @elseif($isExpected)
                                                            <span class="badge badge-info text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;" title="Disiapkan untuk tamu: {{ $expectedGuest->formatted_name }}">Disiapkan ({{ $expectedGuest->formatted_name }})</span>
                                                        @elseif($room->status === 'dirty')
                                                            <span class="badge badge-warning text-xxs font-weight-normal ml-1" 
                                                                  style="font-size:0.6rem; padding: 0.15em 0.4em;"
                                                                  title="{{ $room->notes ?? 'Perlu dibersihkan' }}">
                                                                Kotor{{ $room->notes ? ' (' . htmlspecialchars($room->notes) . ')' : '' }}
                                                            </span>
                                                        @endif
                                                    </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <small class="form-text text-muted mt-1" style="font-size:0.75rem;">Mendukung multi-select kamar.</small>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row">
                        <!-- Tanggal Check-in & Check-out -->
                        <div class="col-md-6 form-group">
                            <label for="check_in_date" class="font-weight-bold text-dark">Tanggal Check-in <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                </div>
                                <input type="date" class="form-control calc-trigger" id="check_in_date" name="check_in_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="check_out_date" class="font-weight-bold text-dark">Tanggal Check-out <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-times"></i></span>
                                </div>
                                <input type="date" class="form-control calc-trigger" id="check_out_date" name="check_out_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Rate, Total Malam, Total Bayar -->
                        <div class="col-md-4 form-group">
                            <label for="rate" class="font-weight-bold text-dark">Tarif Kamar / Malam <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" class="form-control calc-trigger" id="rate" name="rate" placeholder="0" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-3 form-group">
                            <label class="font-weight-bold text-dark">Total Malam</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-moon"></i></span>
                                </div>
                                <input type="text" class="form-control bg-white" id="total_nights_display" readonly value="1 Malam">
                            </div>
                        </div>

                        <div class="col-md-5 form-group">
                            <label class="font-weight-bold text-dark">Total Pembayaran</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-success text-white font-weight-bold">Rp</span>
                                </div>
                                <input type="text" class="form-control bg-white font-weight-bold text-success" id="payment_total_display" readonly value="Rp 0">
                            </div>
                        </div>
                    </div>

                    <!-- Status check-in -->
                    <div class="form-group" id="status_container">
                        <label for="status" class="font-weight-bold text-dark">Status Tamu <span class="text-danger">*</span></label>
                        <select class="form-control" id="status" name="status">
                            <option value="expected">Rencana Check-In (Expected)</option>
                            <option value="checked_in" selected>Checked In (Aktif)</option>
                            <option value="checked_out" id="status_checked_out_option">Checked Out (Selesai/Pulang)</option>
                        </select>
                    </div>

                    <!-- Alasan Checkout Lebih Awal (Hanya muncul jika diisi) -->
                    <div class="form-group d-none" id="early_checkout_reason_container">
                        <label for="early_checkout_reason" class="font-weight-bold text-danger">Alasan Check-out Lebih Awal</label>
                        <textarea class="form-control border-danger bg-white text-danger font-weight-bold" id="early_checkout_reason" name="early_checkout_reason" rows="2" readonly></textarea>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="form-group">
                        <label for="notes" class="font-weight-bold text-dark">Catatan / Keterangan Tambahan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Catatan tambahan (seperti request kasur ekstra, status deposit, dll.)"></textarea>
                    </div>

                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-weight-bold" id="btnSimpanTamu">
                        <span id="btnText">Simpan Check-in</span> <i class="fas fa-check ml-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. Inisialisasi DataTable
    const table = $('#guestTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('guests.index') }}",
            type: 'GET',
            data: function(d) {
                d.status = $('input[name="filter_status"]:checked').val() || 'all';
            }
        },
        columns: [
            { data: 'registration_date', name: 'registration_date' },
            { data: 'name', name: 'name' },
            { data: 'type', name: 'type' },
            { data: 'booking_id', name: 'booking_id' },
            { data: 'nationality', name: 'nationality' },
            { data: 'room_number', name: 'room_number' },
            { data: 'room_count', name: 'room_count', orderable: false, class: 'text-center' },
            { data: 'check_in_date', name: 'check_in_date' },
            { data: 'check_out_date', name: 'check_out_date' },
            { data: 'total_nights', name: 'total_nights', orderable: false },
            { data: 'payment_total', name: 'payment_total' },
            { data: 'status', name: 'status' },
            { data: 'creator', name: 'creator', orderable: false },
            { 
                data: 'actions', 
                name: 'actions', 
                orderable: false, 
                searchable: false,
                render: function(data) {
                    let checkinBtn = '';
                    if (data.status === 'expected') {
                        checkinBtn = `
                            <button class="btn btn-success btn-sm btn-quick-checkin mr-1" data-id="${data.id}" title="Quick Check In">
                                <i class="fas fa-sign-in-alt"></i> In
                            </button>
                        `;
                    }

                    let checkoutBtn = '';
                    if (data.status === 'checked_in') {
                        checkoutBtn = `
                            <button class="btn btn-warning btn-sm btn-checkout mr-1" data-id="${data.id}" title="Quick Check Out">
                                <i class="fas fa-sign-out-alt"></i> Out
                            </button>
                        `;
                    }

                    let deleteBtn = '';
                    @can('delete-guests')
                        deleteBtn = `
                            <button class="btn btn-danger btn-sm btn-hapus" data-id="${data.id}" title="Hapus Data">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                    @endcan

                    let editBtn = '';
                    @can('edit-guests')
                        {
                            const isAdmin = {{ auth()->user()->hasRole('admin') ? 'true' : 'false' }};
                            if (data.status === 'checked_out' && !isAdmin) {
                                editBtn = '';
                            } else {
                                editBtn = `
                                    <button class="btn btn-primary btn-sm btn-edit mr-1" data-id="${data.id}" title="${data.status === 'checked_out' ? 'Edit Data (Checked Out)' : 'Edit Data'}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                `;
                            }
                        }
                    @endcan

                    let invoiceRoomBtn = '';
                    let invoiceRestoBtn = '';
                    if (data.status === 'expected' || data.status === 'checked_in' || data.status === 'checked_out') {
                        if (data.has_room_invoice) {
                            invoiceRoomBtn = `
                                <a href="/invoices/${data.room_invoice_id}" class="btn btn-info btn-sm mr-1" title="Lihat Invoice Kamar">
                                    <i class="fas fa-file-invoice text-white"></i> Kamar
                                </a>
                            `;
                        } else {
                            invoiceRoomBtn = `
                                <a href="/invoices/create?type=room&guest_id=${data.id}" class="btn btn-outline-info btn-sm mr-1" title="Buat Invoice Kamar">
                                    <i class="fas fa-file-invoice"></i> Kamar
                                </a>
                            `;
                        }

                        invoiceRestoBtn = `
                            <a href="/invoices/create?type=restaurant&guest_id=${data.id}" class="btn btn-outline-warning btn-sm mr-1 text-dark" title="Buat Invoice Restoran">
                                <i class="fas fa-utensils"></i> Resto
                            </a>
                        `;
                    }

                    return `<div class="d-flex justify-content-center">${checkinBtn} ${checkoutBtn} ${invoiceRoomBtn} ${invoiceRestoBtn} ${editBtn} ${deleteBtn}</div>`;
                }
            }
        ],
        order: [[0, 'desc']], // Urutkan berdasarkan tgl registrasi terbaru secara default
        language: {
            search: "Cari Tamu:",
            lengthMenu: "Tampilkan _MENU_ tamu",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ tamu",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });

    // Event listener untuk filter status tab
    $('input[name="filter_status"]').on('change', function() {
        table.ajax.reload();
    });

    // 2. Event Toggle Tipe Booking (Online vs Walk-in)
    $('input[name="type"]').on('change', function() {
        if ($(this).val() === 'walk_in') {
            $('#booking_id_container').slideUp(200);
            $('#booking_id').removeAttr('required').val('');
        } else {
            $('#booking_id_container').slideDown(200);
            $('#booking_id').attr('required', 'required');
        }
    });

    // 3. Kalkulasi Malam dan Total Pembayaran otomatis di Frontend
    function hitungTotal() {
        const inStr = $('#check_in_date').val();
        const outStr = $('#check_out_date').val();
        const rate = parseFloat($('#rate').val()) || 0;

        if (inStr && outStr) {
            const inDate = new Date(inStr);
            const outDate = new Date(outStr);

            // Selisih dalam milidetik
            const diffTime = outDate - inDate;
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Minimal 1 malam jika check-in & check-out pada tanggal yang sama
            if (diffDays <= 0) {
                diffDays = 1;
            }

            $('#total_nights_display').val(diffDays + " Malam");
            
            const roomCount = $('.room-checkbox:checked').length || 1;
            const total = diffDays * rate * roomCount;
            const formattedTotal = 'Rp ' + total.toLocaleString('id-ID');
            $('#payment_total_display').val(formattedTotal);
        } else {
            $('#total_nights_display').val("1 Malam");
            $('#payment_total_display').val("Rp 0");
        }
    }

    $('.calc-trigger, .room-checkbox').on('input change', hitungTotal);

    // Fungsi pembantu untuk mengatur status aktif/nonaktif checkbox kamar secara dinamis berdasarkan rentang tanggal
    function updateRoomAvailability() {
        const checkIn = $('#check_in_date').val();
        const checkOut = $('#check_out_date').val();
        const excludeGuestId = $('#guest_id').val(); // kosong jika tambah, terisi jika edit
        const selectedStatus = $('#status').val();

        if (!checkIn || !checkOut) return;

        $.ajax({
            url: '/api/rooms/availability',
            type: 'GET',
            data: {
                check_in_date: checkIn,
                check_out_date: checkOut,
                exclude_guest_id: excludeGuestId
            },
            success: function(res) {
                if (res.success) {
                    res.data.forEach(function(room) {
                        const checkbox = $(`#room_${room.room_id}`);
                        const badgeContainer = $(`#room_badge_container_${room.room_id}`);
                        
                        // Clear existing badge
                        badgeContainer.empty();

                        const isChecked = checkbox.is(':checked');

                        // Update data attributes
                        checkbox.attr('data-occupied-date', room.availability_status === 'occupied' ? 'true' : 'false');
                        checkbox.attr('data-expected-date', room.availability_status === 'expected' ? 'true' : 'false');
                        checkbox.attr('data-status-date', room.room_status);

                        // Render badges based on availability_status
                        if (room.availability_status === 'occupied') {
                            badgeContainer.append(`<span class="badge badge-danger text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;">Terisi</span>`);
                            if (!isChecked) {
                                checkbox.prop('disabled', true);
                            } else {
                                checkbox.prop('disabled', false);
                            }
                        } else if (room.availability_status === 'expected') {
                            badgeContainer.append(`<span class="badge badge-info text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;" title="${room.label}">${room.label}</span>`);
                            if (!isChecked) {
                                checkbox.prop('disabled', true);
                            } else {
                                checkbox.prop('disabled', false);
                            }
                        } else if (room.availability_status === 'dirty') {
                            badgeContainer.append(`<span class="badge badge-warning text-xxs font-weight-normal ml-1" style="font-size:0.6rem; padding: 0.15em 0.4em;" title="${room.label}">${room.label}</span>`);
                            if (selectedStatus === 'checked_in') {
                                if (!isChecked) {
                                    checkbox.prop('disabled', true);
                                } else {
                                    checkbox.prop('disabled', false);
                                }
                            } else {
                                checkbox.prop('disabled', false);
                            }
                        } else {
                            // Ready / free
                            checkbox.prop('disabled', false);
                        }
                    });
                }
            },
            error: function(err) {
                console.error("Gagal memuat ketersediaan kamar:", err);
            }
        });
    }

    // Trigger update ketersediaan kamar saat tanggal atau status berubah
    $('#check_in_date, #check_out_date, #status').on('change input', updateRoomAvailability);

    // 4. Tombol Tambah Tamu
    $('#btnTambahTamu').on('click', function() {
        $('#guestForm')[0].reset();
        $('#guest_id').val('');
        $('#modalTitleText').text('Registrasi Tamu / Rencana Check-in');
        $('#btnText').text('Simpan Data');
        $('#early_checkout_reason_container').addClass('d-none');
        $('#early_checkout_reason').val('');
        
        // Reset type booking
        $('#type_online').prop('checked', true);
        $('#label_type_online').addClass('active');
        $('#label_type_walk_in').removeClass('active');
        $('#booking_id_container').show();
        $('#booking_id').attr('required', 'required');

        // Reset status select
        $('#status').val('checked_in');
        $('#status_checked_out_option').hide();

        // Reset checkboxes
        $('.room-checkbox').prop('checked', false);
        updateRoomAvailability();

        // Set default dates
        const todayStr = new Date().toISOString().substring(0, 10);
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const tomorrowStr = tomorrow.toISOString().substring(0, 10);
        
        $('#check_in_date').val(todayStr);
        $('#check_out_date').val(tomorrowStr);
        hitungTotal();

        $('#guestModal').modal('show');
    });

    // 5. Submit Form (Tambah / Edit)
    $('#guestForm').on('submit', function(e) {
        e.preventDefault();

        const id = $('#guest_id').val();
        const url = id ? `/guests/${id}` : "{{ route('guests.store') }}";
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function(res) {
                if (res.success) {
                    $('#guestModal').modal('hide');
                    showToast(res.message, 'success');
                    table.ajax.reload();
                    
                    // Reload window agar statistik di card atas juga update
                    setTimeout(() => window.location.reload(), 1000);
                }
            },
            error: handleAjaxError
        });
    });

    // 6. Tombol Edit Tamu
    $('#guestTable').on('click', '.btn-edit', function() {
        const id = $(this).data('id');
        
        $.ajax({
            url: `/guests/${id}`,
            type: 'GET',
            success: function(data) {
                $('#guestForm')[0].reset();
                $('#guest_id').val(data.id);
                $('#modalTitleText').text('Edit Data Tamu');
                $('#btnText').text('Update Data');
                
                // Set data
                $('#title').val(data.title || '');
                $('#name').val(data.name);
                $('#total_person').val(data.total_person);
                $('#nationality').val(data.nationality);
                
                // Set checkboxes
                const currentRoomIds = data.room_ids || [];
                $('.room-checkbox').each(function() {
                    const roomId = parseInt($(this).val());
                    if (currentRoomIds.includes(roomId)) {
                        $(this).prop('checked', true);
                    } else {
                        $(this).prop('checked', false);
                    }
                });
                
                // Parse Dates to YYYY-MM-DD
                const checkIn = data.check_in_date.substring(0, 10);
                const checkOut = data.check_out_date.substring(0, 10);
                $('#check_in_date').val(checkIn);
                $('#check_out_date').val(checkOut);
                
                $('#rate').val(parseInt(data.rate));
                $('#notes').val(data.notes);
                
                if (data.early_checkout_reason) {
                    $('#early_checkout_reason_container').removeClass('d-none');
                    $('#early_checkout_reason').val(data.early_checkout_reason);
                } else {
                    $('#early_checkout_reason_container').addClass('d-none');
                    $('#early_checkout_reason').val('');
                }
                
                // Set Type
                if (data.type === 'online') {
                    $('#type_online').prop('checked', true);
                    $('#label_type_online').addClass('active');
                    $('#label_type_walk_in').removeClass('active');
                    $('#booking_id_container').show();
                    $('#booking_id').val(data.booking_id).attr('required', 'required');
                } else {
                    $('#type_walk_in').prop('checked', true);
                    $('#label_type_walk_in').addClass('active');
                    $('#label_type_online').removeClass('active');
                    $('#booking_id_container').hide();
                    $('#booking_id').val('').removeAttr('required');
                }

                // Show status select and show checked_out option
                $('#status').val(data.status);
                $('#status_checked_out_option').show();
                
                updateRoomAvailability();
                
                hitungTotal();
                $('#guestModal').modal('show');
            },
            error: handleAjaxError
        });
    });

    // 7. Tombol Quick Check-out
    $('#guestTable').on('click', '.btn-checkout', function() {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Konfirmasi Check-out',
            text: 'Apakah tamu ini telah menyelesaikan kunjungannya dan bersiap untuk check-out?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Check-out sekarang!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/guests/${id}/checkout`,
                    type: 'PATCH',
                    success: function(res) {
                        if (res.success) {
                            showToast(res.message, 'success');
                            table.ajax.reload();
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.requires_reason) {
                            Swal.fire({
                                title: 'Check-out Lebih Awal',
                                text: xhr.responseJSON.message,
                                icon: 'warning',
                                input: 'text',
                                inputPlaceholder: 'Masukkan alasan (contoh: Keperluan keluarga / Cuaca buruk)',
                                showCancelButton: true,
                                confirmButtonColor: '#ffc107',
                                cancelButtonColor: '#6c757d',
                                confirmButtonText: 'Proses Check-out',
                                cancelButtonText: 'Batal',
                                inputValidator: (value) => {
                                    if (!value || value.trim() === '') {
                                        return 'Alasan check-out lebih awal wajib diisi!';
                                    }
                                }
                            }).then((inputResult) => {
                                if (inputResult.isConfirmed) {
                                    $.ajax({
                                        url: `/guests/${id}/checkout`,
                                        type: 'PATCH',
                                        data: { early_checkout_reason: inputResult.value },
                                        success: function(res) {
                                            if (res.success) {
                                                showToast(res.message, 'success');
                                                table.ajax.reload();
                                                setTimeout(() => window.location.reload(), 1000);
                                            }
                                        },
                                        error: handleAjaxError
                                    });
                                }
                            });
                        } else {
                            handleAjaxError(xhr);
                        }
                    }
                });
            }
        });
    });

    // 7.b Tombol Quick Check-in
    $('#guestTable').on('click', '.btn-quick-checkin', function() {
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
                    type: 'PATCH',
                    success: function(res) {
                        if (res.success) {
                            showToast(res.message, 'success');
                            table.ajax.reload();
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: handleAjaxError
                });
            }
        });
    });

    // 8. Tombol Hapus Tamu
    $('#guestTable').on('click', '.btn-hapus', function() {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Data Tamu?',
            text: 'Data tamu akan dihapus permanen dari sistem dan statistik database.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/guests/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        if (res.success) {
                            showToast(res.message, 'success');
                            table.ajax.reload();
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: handleAjaxError
                });
            }
        });
    });

    // 9. Cek parameter URL untuk auto-check kamar
    const urlParams = new URLSearchParams(window.location.search);
    const roomParam = urlParams.get('room_id');
    if (roomParam) {
        $('#btnTambahTamu').trigger('click');
        $(`#room_${roomParam}`).prop('checked', true);
    }
});
</script>
@endpush
