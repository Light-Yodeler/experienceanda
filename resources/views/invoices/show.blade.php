@extends('layouts.admin')

@section('title', 'Detail Invoice - ' . $invoice->invoice_number)
@section('page-title', 'Detail Invoice')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 mb-4">
        <!-- Invoice Card -->
        <div class="card shadow border-0 mb-4">
            <!-- Header actions -->
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center no-print">
                <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Daftar Invoice
                </a>
                <div>
                    @can('edit-invoices')
                        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-warning btn-sm font-weight-bold mr-1">
                            <i class="fas fa-edit mr-1"></i> Edit Invoice
                        </a>
                    @endcan
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold dropdown-toggle text-white" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-print mr-1"></i> Cetak Invoice
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow border-0">
                            <a class="dropdown-item py-2 text-xs" href="{{ route('invoices.print', $invoice->id) }}" target="_blank">
                                <i class="fas fa-file-invoice mr-2 text-primary"></i> Cetak Lengkap (Default)
                            </a>
                            @if($invoice->down_payment > 0)
                                <a class="dropdown-item py-2 text-xs" href="{{ route('invoices.print', $invoice->id) }}?print_type=dp" target="_blank">
                                    <i class="fas fa-receipt mr-2 text-warning"></i> Cetak Kuitansi DP Saja
                                </a>
                                <a class="dropdown-item py-2 text-xs" href="{{ route('invoices.print', $invoice->id) }}?print_type=settlement" target="_blank">
                                    <i class="fas fa-file-signature mr-2 text-success"></i> Cetak Pelunasan Saja
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-5">
                <!-- Branding Header -->
                <div class="row align-items-center mb-5">
                    <div class="col-sm-6 text-center text-sm-left mb-3 mb-sm-0">
                        @if($hotelLogo)
                            <img src="{{ asset($hotelLogo) }}" alt="Logo" class="img-fluid mb-2" style="max-height: 70px; object-fit: contain;">
                        @else
                            <div class="bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 50px; height: 50px; font-size: 1.3rem;">
                                <i class="fas fa-hotel"></i>
                            </div>
                        @endif
                        <h4 class="font-weight-bold text-dark mb-0">{{ $hotelName }}</h4>
                        <p class="text-xs text-muted mb-0">{!! $hotelAddress !!} | Telp: {{ $hotelPhone }}</p>
                    </div>
                    <div class="col-sm-6 text-center text-sm-right">
                        <h3 class="font-weight-bold text-primary mb-1">INVOICE</h3>
                        <h6 class="text-dark font-weight-bold mb-1"># {{ $invoice->invoice_number }}</h6>
                        <span class="badge {{ $invoice->invoice_type === 'room' ? 'badge-purple' : 'badge-orange' }} text-white py-1 px-2" 
                              style="background-color: {{ $invoice->invoice_type === 'room' ? '#6f42c1' : '#fd7e14' }}; font-size: 0.75rem;">
                            Tipe: {{ $invoice->invoice_type === 'room' ? 'Sewa Kamar' : 'Restoran' }}
                        </span>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Metadata details (Guest vs Invoice info) -->
                <div class="row mb-5">
                    <div class="col-sm-6 mb-4 mb-sm-0 text-xs">
                        <h6 class="font-weight-bold text-dark text-uppercase mb-2" style="letter-spacing: 0.5px;">Tagihan Kepada:</h6>
                        @if($invoice->guest)
                            <p class="mb-1 text-sm font-weight-bold text-dark">{{ $invoice->guest->formatted_name }}</p>
                            <p class="mb-1 text-muted">Kebangsaan: {{ $invoice->guest->nationality }}</p>
                            <p class="mb-1 text-muted">Kamar Menginap: <strong class="text-primary">{{ $invoice->guest->room_number }}</strong></p>
                            <p class="mb-1 text-muted">Check-in: {{ $invoice->guest->check_in_date->format('d M Y') }}</p>
                            <p class="mb-1 text-muted">Check-out: {{ $invoice->guest->check_out_date->format('d M Y') }}</p>
                        @else
                            <p class="mb-1 text-sm font-weight-bold text-dark">{{ $invoice->customer_name ?: 'Pelanggan Luar / Walk-in Resto' }}</p>
                            <p class="mb-1 text-muted">Pelanggan umum / tamu restoran non-menginap.</p>
                        @endif
                    </div>
                    <div class="col-sm-6 text-xs text-sm-right">
                        <h6 class="font-weight-bold text-dark text-uppercase mb-2" style="letter-spacing: 0.5px;">Informasi Transaksi:</h6>
                        <p class="mb-1 text-muted">Tanggal Invoice: <strong class="text-dark">{{ $invoice->invoice_date->format('d M Y') }}</strong></p>
                        <p class="mb-1 text-muted">Status: 
                            @if($invoice->payment_status === 'paid')
                                <span class="badge badge-success text-xxs font-weight-normal py-0.5 px-1.5 ml-1"><i class="fas fa-check-circle mr-1"></i>Lunas</span>
                            @else
                                <span class="badge badge-danger text-xxs font-weight-normal py-0.5 px-1.5 ml-1"><i class="fas fa-times-circle mr-1"></i>Belum Lunas</span>
                            @endif
                        </p>
                        @if($invoice->payment_status === 'paid')
                            <p class="mb-1 text-muted">Metode Pembayaran: <strong class="text-dark">{{ ucfirst($invoice->payment_method) }}</strong></p>
                        @endif
                        <p class="mb-1 text-muted">Staff Pembuat: <strong class="text-dark">{{ $invoice->creator ? $invoice->creator->name : 'System' }}</strong></p>
                    </div>
                </div>

                <!-- Table of items -->
                <div class="table-responsive mb-5">
                    <table class="table table-bordered align-items-center">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 5%" class="text-center">#</th>
                                <th style="width: 15%">Tipe Item</th>
                                <th style="width: 50%">Deskripsi Tagihan</th>
                                <th style="width: 10%" class="text-center">Qty</th>
                                <th style="width: 20%" class="text-right">Harga Satuan</th>
                                <th style="width: 20%" class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $index => $item)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->item_type === 'room')
                                            <span class="badge badge-purple" style="background-color: #6f42c1; color: white; font-size: 0.65rem;">Kamar</span>
                                        @elseif($item->item_type === 'restaurant')
                                            <span class="badge badge-warning text-dark" style="font-size: 0.65rem;">Restoran</span>
                                        @else
                                            <span class="badge badge-secondary" style="font-size: 0.65rem;">Lainnya</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold text-dark">{{ $item->description }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-right font-weight-bold text-dark">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary pricing calculations -->
                <div class="row justify-content-end">
                    <div class="col-md-5 text-right text-xs">
                        <div class="row align-items-center mb-2">
                            <div class="col-7 text-muted">Subtotal:</div>
                            <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</div>
                        </div>
                        
                        @if($invoice->discount_amount > 0)
                            <div class="row align-items-center mb-2 text-danger">
                                <div class="col-7">Potongan Diskon:</div>
                                <div class="col-5 font-weight-bold">- Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</div>
                            </div>
                        @endif

                        <div class="row align-items-center mb-2">
                            <div class="col-7 text-muted">Biaya Layanan ({{ intval($invoice->service_percent) }}%):</div>
                            <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->service_charge_amount, 0, ',', '.') }}</div>
                        </div>

                        <div class="row align-items-center mb-3">
                            <div class="col-7 text-muted">Pajak ({{ intval($invoice->tax_percent) }}%):</div>
                            <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</div>
                        </div>

                        <hr class="my-2">

                        <div class="row align-items-center mb-1 font-weight-bold">
                            <div class="col-6 text-dark text-sm">TOTAL TAGIHAN:</div>
                            <div class="col-6 text-success text-md">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>
                        </div>

                        @if($invoice->down_payment > 0)
                            <div class="row align-items-center mb-1 text-warning font-weight-bold">
                                <div class="col-6">Uang Muka / DP:</div>
                                <div class="col-6">- Rp {{ number_format($invoice->down_payment, 0, ',', '.') }}</div>
                            </div>

                            <div class="row align-items-center text-primary font-weight-bold">
                                <div class="col-6 text-sm">SISA PELUNASAN:</div>
                                <div class="col-6 text-md">Rp {{ number_format($invoice->total_amount - $invoice->down_payment, 0, ',', '.') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bank Account Info -->
                @if($invoice->bankAccount)
                    <div class="mt-5 p-3 rounded bg-light text-xs" style="border-left: 4px solid #4e73df;">
                        <strong class="text-dark d-block mb-1"><i class="fas fa-university mr-1"></i>Informasi Rekening Pembayaran:</strong>
                        <p class="mb-0 text-muted">
                            Silakan lakukan transfer ke rekening berikut:<br>
                            Bank: <strong>{{ $invoice->bankAccount->bank_name }}</strong><br>
                            Nomor Rekening: <strong>{{ $invoice->bankAccount->account_number }}</strong><br>
                            Atas Nama: <strong>{{ $invoice->bankAccount->account_name }}</strong>
                        </p>
                    </div>
                @endif

                <!-- Notes / terms -->
                @if($invoice->notes)
                    <div class="mt-5 p-3 rounded bg-light text-xs" style="border-left: 4px solid #ced4da;">
                        <strong class="text-dark d-block mb-1"><i class="fas fa-sticky-note mr-1"></i>Catatan:</strong>
                        <p class="mb-0 text-muted">{{ $invoice->notes }}</p>
                    </div>
                @endif

                <div class="mt-5 text-center text-xxs text-muted">
                    <p class="mb-0">Terima kasih atas kunjungan Anda di Anda Bungalows and Restaurant!</p>
                    <p class="mb-0">Jika ada pertanyaan tentang invoice ini, silakan hubungi kasir/front office.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
