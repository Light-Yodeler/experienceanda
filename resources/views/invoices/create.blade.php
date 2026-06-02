@extends('layouts.admin')

@section('title', 'Buat Invoice Baru')
@section('page-title', 'Buat Invoice ' . ($type === 'room' ? 'Kamar' : 'Restoran'))

@section('content')
<style>
    #itemsTable td, #itemsTable th {
        padding: 8px 6px !important;
    }
</style>
<form id="invoiceForm">
    @csrf
    <input type="hidden" name="invoice_type" value="{{ $type }}">
    <div class="row">
        <!-- Main Form Column -->
        <div class="col-lg-8 mb-4">
            
            <!-- Guest & Date Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas {{ $type === 'room' ? 'fa-hotel' : 'fa-utensils' }} mr-2"></i>Informasi Pelanggan & Tanggal
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Guest Select -->
                        <div class="col-md-6 form-group">
                            <label for="guest_id" class="font-weight-bold text-dark">
                                Pilih Tamu / Pelanggan {!! $type === 'room' ? '<span class="text-danger">*</span>' : '<small class="text-muted">(Opsional)</small>' !!}
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <select class="form-control select2" id="guest_id" name="guest_id" {{ $type === 'room' ? 'required' : '' }}>
                                    <option value="">-- Pilih Tamu --</option>
                                    @foreach($guests as $guest)
                                        <option value="{{ $guest->id }}" {{ (isset($selectedGuest) && $selectedGuest->id == $guest->id) ? 'selected' : '' }}>
                                            {{ $guest->formatted_name }} (Room: {{ $guest->room_number }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if($type === 'restaurant')
                                <small class="form-text text-muted">Biarkan kosong jika pelanggan resto adalah tamu luar (walk-in).</small>
                                
                                <div class="mt-3" id="customer_name_wrapper" {!! isset($selectedGuest) ? 'style="display: none;"' : '' !!}>
                                    <label for="customer_name" class="font-weight-bold text-dark">Nama Tamu / Pelanggan Luar <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Contoh: Mr. Smith" {!! isset($selectedGuest) ? '' : 'required' !!}>
                                    </div>
                                    <small class="form-text text-muted">Tulis nama lengkap tamu resto luar yang berkunjung.</small>
                                </div>
                            @endif
                        </div>

                        <!-- Invoice Date -->
                        <div class="col-md-6 form-group">
                            <label for="invoice_date" class="font-weight-bold text-dark">Tanggal Invoice <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                </div>
                                <input type="date" class="form-control" id="invoice_date" name="invoice_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Room stays preview (only visible if Guest selected for Room invoice) -->
                    <div class="mt-3 p-3 bg-light rounded d-none" id="guestDetailsContainer" style="border: 1px solid #e3e6f0;">
                        <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-2"><i class="fas fa-info-circle mr-1"></i>Rincian Reservasi Tamu</h6>
                        <div class="row text-xs">
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Check-in:</span>
                                <strong class="text-dark" id="lbl_check_in">-</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Check-out:</span>
                                <strong class="text-dark" id="lbl_check_out">-</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Kebangsaan:</span>
                                <strong class="text-dark" id="lbl_nationality">-</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Kamar:</span>
                                <strong class="text-dark text-primary" id="lbl_room_number">-</strong>
                            </div>
                            <div class="col-6 col-sm-4">
                                <span class="text-muted d-block">Tarif Kamar / Malam:</span>
                                <strong class="text-dark" id="lbl_rate">-</strong>
                            </div>
                            <div class="col-6 col-sm-4">
                                <span class="text-muted d-block">Durasi Menginap:</span>
                                <strong class="text-dark" id="lbl_nights">-</strong>
                            </div>
                            <div class="col-12 col-sm-4">
                                <span class="text-muted d-block">Subtotal Sewa Kamar:</span>
                                <strong class="text-success font-weight-bold" id="lbl_room_total">-</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Items Table -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list mr-2"></i>Rincian Item Tagihan
                    </h6>
                    @if($type === 'restaurant')
                        <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold" id="btnAddRestoItem">
                            <i class="fas fa-plus mr-1"></i> Tambah Menu / Item
                        </button>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-items-center" id="itemsTable" style="table-layout: fixed;">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 12%">Tipe Item</th>
                                    <th style="width: {{ $type === 'restaurant' ? '33%' : '38%' }}">Deskripsi Tagihan</th>
                                    <th style="width: 8%" class="text-center">Qty</th>
                                    <th style="width: 22%">Harga Satuan</th>
                                    <th style="width: 20%">Total</th>
                                    @if($type === 'restaurant')
                                        <th style="width: 5%" class="text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody">
                                @if($type === 'room')
                                    <tr id="emptyRow">
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fas fa-hotel fa-2x mb-2 d-block"></i>
                                            Silakan pilih Tamu di atas untuk memuat tagihan sewa kamar otomatis.
                                        </td>
                                    </tr>
                                @else
                                    <tr id="emptyRow">
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-utensils fa-2x mb-2 d-block"></i>
                                            Belum ada item tagihan. Klik tombol "+ Tambah Menu / Item" untuk memasukkan menu makanan/minuman restoran.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notes Card -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="form-group mb-0">
                        <label for="notes" class="font-weight-bold text-dark">Keterangan / Catatan Tambahan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Masukkan catatan tambahan invoice di sini..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('invoices.index') }}" class="btn btn-secondary font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Batal / Kembali
                </a>
                <button type="submit" class="btn btn-success font-weight-bold" id="btnSaveInvoice" disabled>
                    Simpan Invoice <i class="fas fa-check ml-1"></i>
                </button>
            </div>
        </div>

    <!-- Pricing Summary Column -->
    <div class="col-lg-4">
        <div class="card shadow mb-4 sticky-top" style="top: 80px; z-index: 10;">
            <div class="card-header bg-primary text-white py-3">
                <h6 class="m-0 font-weight-bold"><i class="fas fa-calculator mr-2"></i>Rangkuman Biaya</h6>
            </div>
            <div class="card-body bg-light">
                <!-- Subtotal -->
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal:</span>
                    <span class="font-weight-bold text-dark" id="disp_subtotal">Rp 0</span>
                </div>
                
                <!-- Discount -->
                <div class="form-group mb-3">
                    <label for="discount_amount" class="text-muted mb-1" style="font-size: 0.85rem;">Diskon / Potongan Harga (Rp):</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="number" class="form-control text-right font-weight-bold" id="discount_amount" name="discount_amount" value="0" min="0">
                    </div>
                </div>

                <!-- Down Payment (DP) -->
                <div class="form-group mb-3">
                    <label for="down_payment" class="text-muted mb-1" style="font-size: 0.85rem;">Uang Muka / DP (Rp):</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-warning text-dark font-weight-bold">Rp</span>
                        </div>
                        <input type="number" class="form-control text-right font-weight-bold text-dark" id="down_payment" name="down_payment" value="0" min="0">
                    </div>
                </div>

                <hr class="my-2">

                <!-- Service Charge -->
                <div class="form-group mb-2">
                    <label for="service_percent" class="text-muted mb-1 d-flex justify-content-between" style="font-size: 0.85rem;">
                        <span>Biaya Layanan (Service Charge):</span>
                        <span class="text-dark font-weight-bold" id="disp_service_amount">Rp 0</span>
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="number" class="form-control font-weight-bold" id="service_percent" name="service_percent" value="0" min="0" max="100">
                        <div class="input-group-append">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <!-- Tax -->
                <div class="form-group mb-3">
                    <label for="tax_percent" class="text-muted mb-1 d-flex justify-content-between" style="font-size: 0.85rem;">
                        <span>Pajak (Tax):</span>
                        <span class="text-dark font-weight-bold" id="disp_tax_amount">Rp 0</span>
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="number" class="form-control font-weight-bold" id="tax_percent" name="tax_percent" value="0" min="0" max="100">
                        <div class="input-group-append">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <hr class="my-3" style="border-top: 2px dashed #ced4da;">

                <!-- Grand Total -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-weight-bold text-dark h6 mb-0">Total Tagihan:</span>
                    <span class="font-weight-bold text-success h4 mb-0" id="disp_grand_total">Rp 0</span>
                </div>

                <!-- Sisa Pembayaran / Balance Due -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="font-weight-bold text-muted h6 mb-0" style="font-size: 0.85rem;">Sisa Pelunasan:</span>
                    <span class="font-weight-bold text-primary h5 mb-0" id="disp_balance_due">Rp 0</span>
                </div>

                <hr class="my-3">

                <!-- Payment Status & Method -->
                <div class="form-group">
                    <label for="payment_status" class="font-weight-bold text-dark mb-1">Status Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-control" id="payment_status" name="payment_status" required>
                        <option value="unpaid">Belum Lunas (Unpaid)</option>
                        <option value="paid">Lunas (Paid)</option>
                    </select>
                </div>

                <div class="form-group d-none" id="payment_method_container">
                    <label for="payment_method" class="font-weight-bold text-dark mb-1">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-control" id="payment_method" name="payment_method">
                        <option value="cash">Cash (Tunai)</option>
                        <option value="card">Debit / Credit Card</option>
                        <option value="transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bank_account_id" class="font-weight-bold text-dark mb-1">Rekening Bank Tujuan</label>
                    <select class="form-control" id="bank_account_id" name="bank_account_id">
                        <option value="">-- Tanpa Rekening / Bayar Tunai --</option>
                        @foreach($bankAccounts as $bankAccount)
                            <option value="{{ $bankAccount->id }}">
                                {{ $bankAccount->bank_name }} - {{ $bankAccount->account_number }} (a.n. {{ $bankAccount->account_name }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const type = "{{ $type }}";
    let rowCounter = 0;

    // Toggle Payment Method select based on Status
    $('#payment_status').on('change', function() {
        if ($(this).val() === 'paid') {
            $('#payment_method_container').removeClass('d-none');
            $('#payment_method').attr('required', 'required');
        } else {
            $('#payment_method_container').addClass('d-none');
            $('#payment_method').removeAttr('required').val('');
        }
    });

    // Main recalculate function
    function recalculateInvoice() {
        let subtotal = 0;
        
        // Sum total price of all rows
        $('.item-total-val').each(function() {
            subtotal += parseFloat($(this).val()) || 0;
        });

        // Get discount
        const discount = parseFloat($('#discount_amount').val()) || 0;
        
        // Calculate base (Subtotal - Discount)
        const netBase = Math.max(0, subtotal - discount);

        // Calculate Service Charge
        const servicePercent = parseFloat($('#service_percent').val()) || 0;
        const serviceAmount = Math.round(netBase * servicePercent / 100);

        // Calculate Tax (standard is PB1 restaurant tax on: Subtotal - Discount + Service Charge)
        const taxPercent = parseFloat($('#tax_percent').val()) || 0;
        const taxAmount = Math.round((netBase + serviceAmount) * taxPercent / 100);

        // Grand Total
        const grandTotal = netBase + serviceAmount + taxAmount;

        // Get down payment
        const downPayment = parseFloat($('#down_payment').val()) || 0;
        const balanceDue = Math.max(0, grandTotal - downPayment);

        // Update display text
        $('#disp_subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
        $('#disp_service_amount').text('Rp ' + serviceAmount.toLocaleString('id-ID'));
        $('#disp_tax_amount').text('Rp ' + taxAmount.toLocaleString('id-ID'));
        $('#disp_grand_total').text('Rp ' + grandTotal.toLocaleString('id-ID'));
        $('#disp_balance_due').text('Rp ' + balanceDue.toLocaleString('id-ID'));

        // Check if items present to enable save button
        if ($('.item-row').length > 0) {
            $('#btnSaveInvoice').removeAttr('disabled');
        } else {
            $('#btnSaveInvoice').attr('disabled', 'disabled');
        }
    }

    // Trigger recalculation on input changes
    $('#discount_amount, #down_payment, #service_percent, #tax_percent').on('input change', recalculateInvoice);

    // Dynamic restaurant item additions
    $('#btnAddRestoItem').on('click', function() {
        // Remove empty state row if present
        $('#emptyRow').remove();

        const rowHtml = `
            <tr class="item-row" id="row_${rowCounter}">
                <td>
                    <span class="badge badge-warning text-dark"><i class="fas fa-utensils mr-1"></i>Resto</span>
                    <input type="hidden" name="items[${rowCounter}][item_type]" value="restaurant">
                </td>
                <td>
                    <input type="text" class="form-control form-control-sm font-weight-bold" name="items[${rowCounter}][description]" placeholder="Nama Makanan / Minuman (contoh: Nasi Goreng Seafood)" required>
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm text-center row-qty" name="items[${rowCounter}][quantity]" value="1" min="1" required>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                        <input type="number" class="form-control form-control-sm text-right row-price" name="items[${rowCounter}][unit_price]" value="0" min="0" required>
                    </div>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text font-weight-bold text-dark">Rp</span></div>
                        <input type="text" class="form-control form-control-sm text-right font-weight-bold text-dark bg-white item-total-display" readonly value="0">
                        <input type="hidden" class="item-total-val" name="items[${rowCounter}][total_price]" value="0">
                    </div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-id="${rowCounter}">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#itemsTableBody').append(rowHtml);
        rowCounter++;
        recalculateInvoice();
    });

    // Remove item row
    $('#itemsTable').on('click', '.btn-remove-row', function() {
        const id = $(this).data('id');
        $(`#row_${id}`).remove();

        // If no rows left, add empty row placeholder
        if ($('.item-row').length === 0) {
            const emptyPlaceholder = `
                <tr id="emptyRow">
                    <td colspan="6" class="text-center py-4 text-muted">
                        <i class="fas fa-utensils fa-2x mb-2 d-block"></i>
                        Belum ada item tagihan. Klik tombol "+ Tambah Menu / Item" untuk memasukkan menu makanan/minuman restoran.
                    </td>
                </tr>
            `;
            $('#itemsTableBody').append(emptyPlaceholder);
        }

        recalculateInvoice();
    });

    // Row total recalculation on quantity/price changes
    $('#itemsTable').on('input change', '.row-qty, .row-price', function() {
        const row = $(this).closest('tr');
        const qty = parseFloat(row.find('.row-qty').val()) || 0;
        const price = parseFloat(row.find('.row-price').val()) || 0;
        const total = qty * price;

        row.find('.item-total-display').val(total.toLocaleString('id-ID'));
        row.find('.item-total-val').val(total);

        recalculateInvoice();
    });

    // Load guest billing details for Room invoices
    $('#guest_id').on('change', function() {
        const guestId = $(this).val();

        if (type === 'restaurant') {
            if (guestId) {
                $('#customer_name_wrapper').slideUp();
                $('#customer_name').val('').removeAttr('required');
            } else {
                $('#customer_name_wrapper').slideDown();
                $('#customer_name').attr('required', 'required');
            }
        }

        if (guestId) {
            // Show loading toast
            showToast('Memuat data sewa kamar...', 'warning');

            $.ajax({
                url: `/api/guests/${guestId}/billing-details`,
                type: 'GET',
                success: function(res) {
                    if (res.success) {
                        // Display metadata
                        $('#lbl_check_in').text(new Date(res.check_in_date).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'}));
                        $('#lbl_check_out').text(new Date(res.check_out_date).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'}));
                        $('#lbl_nationality').text(res.nationality);
                        $('#lbl_room_number').text(res.room_number);
                        $('#lbl_nights').text(res.total_nights + ' Malam');
                        $('#lbl_rate').text('Rp ' + parseInt(res.rate).toLocaleString('id-ID'));
                        $('#lbl_room_total').text('Rp ' + parseInt(res.room_total).toLocaleString('id-ID'));
                        
                        $('#guestDetailsContainer').removeClass('d-none');

                        if (type === 'room') {
                            // Populate room items row automatically
                            $('#itemsTableBody').empty(); // Clear emptyRow
                            
                            const desc = `Sewa Kamar ${res.room_number} (${res.total_nights} Malam) - Tamu: ${res.name}`;
                            const rowHtml = `
                                <tr class="item-row" id="row_room_charge">
                                    <td>
                                        <span class="badge badge-purple" style="background-color: #6f42c1; color: white;"><i class="fas fa-hotel mr-1"></i>Kamar</span>
                                        <input type="hidden" name="items[0][item_type]" value="room">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm font-weight-bold bg-white" name="items[0][description]" value="${desc}" readonly>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm text-center bg-white" name="items[0][quantity]" value="${res.room_count}" readonly>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                            <input type="number" class="form-control form-control-sm text-right bg-white" name="items[0][unit_price]" value="${res.total_nights * res.rate}" readonly>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend"><span class="input-group-text font-weight-bold text-dark">Rp</span></div>
                                            <input type="text" class="form-control form-control-sm text-right font-weight-bold text-dark bg-white item-total-display" readonly value="${res.room_total.toLocaleString('id-ID')}">
                                            <input type="hidden" class="item-total-val" name="items[0][total_price]" value="${res.room_total}">
                                        </div>
                                    </td>
                                </tr>
                            `;
                            $('#itemsTableBody').append(rowHtml);
                            recalculateInvoice();
                        }
                    }
                },
                error: handleAjaxError
            });
        } else {
            // Reset metadata container
            $('#guestDetailsContainer').addClass('d-none');
            
            if (type === 'room') {
                $('#itemsTableBody').empty().append(`
                    <tr id="emptyRow">
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fas fa-hotel fa-2x mb-2 d-block"></i>
                            Silakan pilih Tamu di atas untuk memuat tagihan sewa kamar otomatis.
                        </td>
                    </tr>
                `);
                recalculateInvoice();
            }
        }
    });

    // If a guest was preselected, trigger change event to query details immediately
    if ($('#guest_id').val() !== "") {
        $('#guest_id').trigger('change');
    }

    // Submit form via AJAX
    $('#invoiceForm').on('submit', function(e) {
        e.preventDefault();

        // Extra client-side validation
        if ($('.item-row').length === 0) {
            showToast('Harap tambahkan minimal 1 item tagihan!', 'error');
            return;
        }

        // Disable save button to prevent double submits
        $('#btnSaveInvoice').attr('disabled', 'disabled');

        // Compile request data manually or serialize
        // We include subtotal, service, tax, grand total calculated values
        const formData = $(this).serializeArray();
        
        // Sum values
        let subtotal = 0;
        $('.item-total-val').each(function() {
            subtotal += parseFloat($(this).val()) || 0;
        });
        const discount = parseFloat($('#discount_amount').val()) || 0;
        const netBase = Math.max(0, subtotal - discount);
        const servicePercent = parseFloat($('#service_percent').val()) || 0;
        const serviceChargeAmount = Math.round(netBase * servicePercent / 100);
        const taxPercent = parseFloat($('#tax_percent').val()) || 0;
        const taxAmount = Math.round((netBase + serviceChargeAmount) * taxPercent / 100);
        const totalAmount = netBase + serviceChargeAmount + taxAmount;
        const downPayment = parseFloat($('#down_payment').val()) || 0;

        // Update serialized fields with calculated/cleaned values
        formData.forEach(function(item) {
            if (item.name === 'discount_amount') item.value = discount;
            if (item.name === 'down_payment') item.value = downPayment;
            if (item.name === 'service_percent') item.value = servicePercent;
            if (item.name === 'tax_percent') item.value = taxPercent;
        });

        // Push computed values that don't have inputs
        formData.push({name: 'subtotal', value: subtotal});
        formData.push({name: 'tax_amount', value: taxAmount});
        formData.push({name: 'service_charge_amount', value: serviceChargeAmount});
        formData.push({name: 'total_amount', value: totalAmount});

        $.ajax({
            url: "{{ route('invoices.store') }}",
            type: 'POST',
            data: $.param(formData),
            success: function(res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    setTimeout(() => {
                        window.location.href = res.redirect_url;
                    }, 1000);
                }
            },
            error: function(xhr) {
                $('#btnSaveInvoice').removeAttr('disabled');
                handleAjaxError(xhr);
            }
        });
    });
});
</script>
@endpush
