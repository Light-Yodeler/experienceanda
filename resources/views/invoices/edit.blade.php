@extends('layouts.admin')

@section('title', 'Edit Invoice')
@section('page-title', 'Edit Invoice - ' . $invoice->invoice_number)

@section('content')
<style>
    #itemsTable td, #itemsTable th {
        padding: 8px 6px !important;
    }
</style>
<form id="invoiceForm">
    @csrf
    @method('PUT')
    <input type="hidden" name="invoice_type" value="{{ $invoice->invoice_type }}">
    <div class="row">
        <!-- Main Form Column -->
        <div class="col-lg-8 mb-4">
            
            <!-- Guest & Date Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas {{ $invoice->invoice_type === 'room' ? 'fa-hotel' : 'fa-utensils' }} mr-2"></i>Informasi Pelanggan & Tanggal
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Guest Select (Read-only/Disabled in edit) -->
                        <div class="col-md-6 form-group">
                            <label for="guest_id_display" class="font-weight-bold text-dark">
                                Tamu / Pelanggan
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" class="form-control bg-light" id="guest_id_display" readonly
                                    value="{{ $invoice->guest ? $invoice->guest->formatted_name . ' (Room: ' . $invoice->guest->room_number . ')' : ($invoice->customer_name ? $invoice->customer_name . ' (Pelanggan Luar)' : 'Pelanggan Luar (Resto)') }}">
                                <input type="hidden" name="guest_id" value="{{ $invoice->guest_id }}">
                            </div>

                            @if($invoice->invoice_type === 'restaurant' && !$invoice->guest_id)
                                <div class="mt-3" id="customer_name_wrapper">
                                    <label for="customer_name" class="font-weight-bold text-dark">Nama Tamu / Pelanggan Luar <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                        </div>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ $invoice->customer_name }}" placeholder="Contoh: Mr. Smith" required>
                                    </div>
                                    <small class="form-text text-muted">Ubah nama lengkap tamu resto luar yang berkunjung.</small>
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
                                <input type="date" class="form-control" id="invoice_date" name="invoice_date" value="{{ $invoice->invoice_date->format('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Room stays preview (only visible if Guest selected for Room invoice) -->
                    @if($invoice->guest)
                    <div class="mt-3 p-3 bg-light rounded" id="guestDetailsContainer" style="border: 1px solid #e3e6f0;">
                        <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-2"><i class="fas fa-info-circle mr-1"></i>Rincian Reservasi Tamu</h6>
                        <div class="row text-xs">
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Check-in:</span>
                                <strong class="text-dark">{{ $invoice->guest->check_in_date->format('d M Y') }}</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Check-out:</span>
                                <strong class="text-dark">{{ $invoice->guest->check_out_date->format('d M Y') }}</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Kebangsaan:</span>
                                <strong class="text-dark">{{ $invoice->guest->nationality }}</strong>
                            </div>
                            <div class="col-6 col-sm-3 mb-2">
                                <span class="text-muted d-block">Kamar:</span>
                                <strong class="text-dark text-primary">{{ $invoice->guest->room_number }}</strong>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Invoice Items Table -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list mr-2"></i>Rincian Item Tagihan
                    </h6>
                    @if($invoice->invoice_type === 'restaurant')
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
                                    <th style="width: {{ $invoice->invoice_type === 'restaurant' ? '33%' : '38%' }}">Deskripsi Tagihan</th>
                                    <th style="width: 8%" class="text-center">Qty</th>
                                    <th style="width: 22%">Harga Satuan</th>
                                    <th style="width: 20%">Total</th>
                                    @if($invoice->invoice_type === 'restaurant')
                                        <th style="width: 5%" class="text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="itemsTableBody">
                                @foreach($invoice->items as $index => $item)
                                    <tr class="item-row" id="row_{{ $index }}">
                                        <td>
                                            @if($item->item_type === 'room')
                                                <span class="badge badge-purple" style="background-color: #6f42c1; color: white;"><i class="fas fa-hotel mr-1"></i>Kamar</span>
                                            @elseif($item->item_type === 'restaurant')
                                                <span class="badge badge-warning text-dark"><i class="fas fa-utensils mr-1"></i>Resto</span>
                                            @else
                                                <span class="badge badge-secondary"><i class="fas fa-cubes mr-1"></i>Lainnya</span>
                                            @endif
                                            <input type="hidden" name="items[{{ $index }}][item_type]" value="{{ $item->item_type }}">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm font-weight-bold {{ $item->item_type === 'room' ? 'bg-white' : '' }}" 
                                                name="items[{{ $index }}][description]" value="{{ $item->description }}" {{ $item->item_type === 'room' ? 'readonly' : 'required' }}>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm text-center row-qty {{ $item->item_type === 'room' ? 'bg-white' : '' }}" 
                                                name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" min="1" {{ $item->item_type === 'room' ? 'readonly' : 'required' }}>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                                <input type="number" class="form-control form-control-sm text-right row-price {{ $item->item_type === 'room' ? 'bg-white' : '' }}" 
                                                    name="items[{{ $index }}][unit_price]" value="{{ intval($item->unit_price) }}" min="0" {{ $item->item_type === 'room' ? 'readonly' : 'required' }}>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend"><span class="input-group-text font-weight-bold text-dark">Rp</span></div>
                                                <input type="text" class="form-control form-control-sm text-right font-weight-bold text-dark bg-white item-total-display" readonly 
                                                    value="{{ number_format($item->total_price, 0, ',', '.') }}">
                                                <input type="hidden" class="item-total-val" name="items[{{ $index }}][total_price]" value="{{ $item->total_price }}">
                                            </div>
                                        </td>
                                        @if($invoice->invoice_type === 'restaurant')
                                            <td class="text-center">
                                                @if($item->item_type !== 'room')
                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" data-id="{{ $index }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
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
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Masukkan catatan tambahan invoice di sini...">{{ $invoice->notes }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between mb-4">
                <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-secondary font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Batal / Kembali
                </a>
                <button type="submit" class="btn btn-success font-weight-bold" id="btnSaveInvoice">
                    Update Invoice <i class="fas fa-check ml-1"></i>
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
                    <span class="font-weight-bold text-dark" id="disp_subtotal">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
                </div>
                
                <!-- Discount -->
                <div class="form-group mb-3">
                    <label for="discount_amount" class="text-muted mb-1" style="font-size: 0.85rem;">Diskon / Potongan Harga (Rp):</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="number" class="form-control text-right font-weight-bold" id="discount_amount" name="discount_amount" value="{{ intval($invoice->discount_amount) }}" min="0">
                    </div>
                </div>

                <!-- Down Payment (DP) -->
                <div class="form-group mb-3">
                    <label for="down_payment" class="text-muted mb-1" style="font-size: 0.85rem;">Uang Muka / DP (Rp):</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-warning text-dark font-weight-bold">Rp</span>
                        </div>
                        <input type="number" class="form-control text-right font-weight-bold text-dark" id="down_payment" name="down_payment" value="{{ intval($invoice->down_payment) }}" min="0">
                    </div>
                </div>

                <hr class="my-2">

                <!-- Service Charge -->
                <div class="form-group mb-2">
                    <label for="service_percent" class="text-muted mb-1 d-flex justify-content-between" style="font-size: 0.85rem;">
                        <span>Biaya Layanan (Service Charge):</span>
                        <span class="text-dark font-weight-bold" id="disp_service_amount">Rp {{ number_format($invoice->service_charge_amount, 0, ',', '.') }}</span>
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="number" class="form-control font-weight-bold" id="service_percent" name="service_percent" value="{{ intval($invoice->service_percent) }}" min="0" max="100">
                        <div class="input-group-append">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <!-- Tax -->
                <div class="form-group mb-3">
                    <label for="tax_percent" class="text-muted mb-1 d-flex justify-content-between" style="font-size: 0.85rem;">
                        <span>Pajak (Tax):</span>
                        <span class="text-dark font-weight-bold" id="disp_tax_amount">Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</span>
                    </label>
                    <div class="input-group input-group-sm">
                        <input type="number" class="form-control font-weight-bold" id="tax_percent" name="tax_percent" value="{{ intval($invoice->tax_percent) }}" min="0" max="100">
                        <div class="input-group-append">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <hr class="my-3" style="border-top: 2px dashed #ced4da;">

                <!-- Grand Total -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-weight-bold text-dark h6 mb-0">Total Tagihan:</span>
                    <span class="font-weight-bold text-success h4 mb-0" id="disp_grand_total">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</span>
                </div>

                <!-- Sisa Pembayaran / Balance Due -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="font-weight-bold text-muted h6 mb-0" style="font-size: 0.85rem;">Sisa Pelunasan:</span>
                    <span class="font-weight-bold text-primary h5 mb-0" id="disp_balance_due">Rp {{ number_format($invoice->total_amount - $invoice->down_payment, 0, ',', '.') }}</span>
                </div>

                <hr class="my-3">

                <!-- Payment Status & Method -->
                <div class="form-group">
                    <label for="payment_status" class="font-weight-bold text-dark mb-1">Status Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-control" id="payment_status" name="payment_status" required>
                        <option value="unpaid" {{ $invoice->payment_status === 'unpaid' ? 'selected' : '' }}>Belum Lunas (Unpaid)</option>
                        <option value="paid" {{ $invoice->payment_status === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                    </select>
                </div>

                <div class="form-group {{ $invoice->payment_status === 'paid' ? '' : 'd-none' }}" id="payment_method_container">
                    <label for="payment_method" class="font-weight-bold text-dark mb-1">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-control" id="payment_method" name="payment_method" {{ $invoice->payment_status === 'paid' ? 'required' : '' }}>
                        <option value="cash" {{ $invoice->payment_method === 'cash' ? 'selected' : '' }}>Cash (Tunai)</option>
                        <option value="card" {{ $invoice->payment_method === 'card' ? 'selected' : '' }}>Debit / Credit Card</option>
                        <option value="transfer" {{ $invoice->payment_method === 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bank_account_id" class="font-weight-bold text-dark mb-1">Rekening Bank Tujuan</label>
                    <select class="form-control" id="bank_account_id" name="bank_account_id">
                        <option value="">-- Tanpa Rekening / Bayar Tunai --</option>
                        @foreach($bankAccounts as $bankAccount)
                            <option value="{{ $bankAccount->id }}" {{ $invoice->bank_account_id == $bankAccount->id ? 'selected' : '' }}>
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
    const type = "{{ $invoice->invoice_type }}";
    let rowCounter = {{ count($invoice->items) }};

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
            url: "{{ route('invoices.update', $invoice->id) }}",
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
