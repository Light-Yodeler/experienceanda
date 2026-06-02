<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Invoice - {{ $invoice->invoice_number }}</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            color: #333;
            background-color: #fff;
            padding: 20px;
            font-size: 13px;
        }
        .invoice-title {
            letter-spacing: 2px;
            font-weight: 800;
        }
        .table td, .table th {
            padding: 8px 12px;
            vertical-align: middle;
        }
        .badge {
            font-size: 11px;
            font-weight: bold;
            padding: 4px 8px;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-box {
            height: 80px;
            border-bottom: 1px solid #ddd;
            width: 180px;
            margin: 0 auto;
        }
        /* CSS print layouts */
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
            .table-bordered th, .table-bordered td {
                border: 1px solid #333 !important;
            }
            hr {
                border-top: 1px solid #333 !important;
            }
        }
    </style>
</head>
<body>

<div class="container my-3">
    <!-- Action buttons (hidden on print) -->
    <div class="row mb-4 no-print">
        <div class="col-12 text-right">
            <button onclick="window.print();" class="btn btn-primary font-weight-bold">
                <i class="fas fa-print mr-1"></i> Cetak Sekarang
            </button>
            <button onclick="window.close();" class="btn btn-secondary font-weight-bold ml-1">
                Tutup Halaman
            </button>
        </div>
    </div>

    <!-- Branding Header -->
    <div class="row align-items-center mb-5">
        <div class="col-6">
            @if($hotelLogo)
                <img src="{{ asset($hotelLogo) }}" alt="Logo" class="img-fluid mb-2" style="max-height: 60px; object-fit: contain;">
            @endif
            <h4 class="font-weight-bold text-dark mb-0">{{ $hotelName }}</h4>
            <p class="text-xs text-muted mb-0">{!! $hotelAddress !!} | Telp: {{ $hotelPhone }}</p>
        </div>
        <div class="col-6 text-right">
            <h3 class="font-weight-bold text-primary mb-1 invoice-title">
                @if($printType === 'dp')
                    KUITANSI DP (DOWN PAYMENT)
                @elseif($printType === 'settlement')
                    INVOICE PELUNASAN
                @else
                    INVOICE TAGIHAN
                @endif
            </h3>
            <h6 class="text-dark font-weight-bold mb-1"># {{ $invoice->invoice_number }}</h6>
            <span class="badge badge-dark text-white py-1 px-2">
                Tipe: {{ $invoice->invoice_type === 'room' ? 'Sewa Kamar' : 'Restoran' }}
            </span>
        </div>
    </div>

    <hr class="my-4" style="border-top: 1px solid #333;">

    <!-- Metadata Details -->
    <div class="row mb-5">
        <div class="col-6 text-left">
            <h6 class="font-weight-bold text-dark text-uppercase mb-2" style="font-size: 11px; letter-spacing: 0.5px;">Tagihan Kepada:</h6>
            @if($invoice->guest)
                <p class="mb-1 text-sm font-weight-bold text-dark">{{ $invoice->guest->formatted_name }}</p>
                <p class="mb-1 text-muted">Kebangsaan: {{ $invoice->guest->nationality }}</p>
                <p class="mb-1 text-muted">Kamar Menginap: <strong class="text-primary">{{ $invoice->guest->room_number }}</strong></p>
                <p class="mb-1 text-muted">Check-in: {{ $invoice->guest->check_in_date->format('d M Y') }}</p>
                <p class="mb-1 text-muted">Check-out: {{ $invoice->guest->check_out_date->format('d M Y') }}</p>
            @else
                <p class="mb-1 text-sm font-weight-bold text-dark">{{ $invoice->customer_name ?: 'Pelanggan Luar / Walk-in Resto' }}</p>
                <p class="mb-1 text-muted">Pelanggan umum non-menginap.</p>
            @endif
        </div>
        <div class="col-6 text-right">
            <h6 class="font-weight-bold text-dark text-uppercase mb-2" style="font-size: 11px; letter-spacing: 0.5px;">Informasi Transaksi:</h6>
            <p class="mb-1 text-muted">Tanggal Invoice: <strong class="text-dark">{{ $invoice->invoice_date->format('d M Y') }}</strong></p>
            <p class="mb-1 text-muted">Status: 
                <strong>
                    @if($printType === 'dp')
                        LUNAS DP (PAID DOWN PAYMENT)
                    @elseif($printType === 'settlement')
                        LUNAS PELUNASAN (FULLY SETTLED)
                    @else
                        {{ $invoice->payment_status === 'paid' ? 'LUNAS (PAID)' : 'BELUM LUNAS (UNPAID)' }}
                    @endif
                </strong>
            </p>
            @if($invoice->payment_status === 'paid')
                <p class="mb-1 text-muted">Metode Pembayaran: <strong class="text-dark">{{ ucfirst($invoice->payment_method) }}</strong></p>
            @endif
            <p class="mb-1 text-muted">Staf Penerima: <strong class="text-dark">{{ $invoice->creator ? $invoice->creator->name : 'System' }}</strong></p>
        </div>
    </div>

    <!-- Table of items -->
    <table class="table table-bordered mb-4">
        <thead class="bg-light">
            <tr>
                <th style="width: 5%" class="text-center">#</th>
                <th style="width: 15%">Tipe</th>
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
                    <td>{{ $item->item_type === 'room' ? 'Kamar' : ($item->item_type === 'restaurant' ? 'Resto' : 'Lainnya') }}</td>
                    <td class="font-weight-bold text-dark">{{ $item->description }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right font-weight-bold text-dark">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary calculations -->
    <div class="row justify-content-end mb-5">
        <div class="col-5 text-right" style="font-size: 12px;">
            @if($printType === 'dp')
                <div class="row mb-1 font-weight-bold text-dark">
                    <div class="col-7">Total Tagihan:</div>
                    <div class="col-5">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>
                </div>
                <hr class="my-1" style="border-top: 1px dashed #333;">
                <div class="row mb-2 font-weight-bold text-success">
                    <div class="col-7">JUMLAH DP DIBAYAR:</div>
                    <div class="col-5" style="font-size: 15px;">Rp {{ number_format($invoice->down_payment, 0, ',', '.') }}</div>
                </div>
                <div class="row mb-1 text-muted text-xs">
                    <div class="col-7">Sisa Pelunasan:</div>
                    <div class="col-5">Rp {{ number_format($invoice->total_amount - $invoice->down_payment, 0, ',', '.') }}</div>
                </div>
            @elseif($printType === 'settlement')
                <div class="row mb-1 text-muted">
                    <div class="col-7">Total Tagihan:</div>
                    <div class="col-5 font-weight-bold">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>
                </div>
                <div class="row mb-1 text-warning font-weight-bold">
                    <div class="col-7">Uang Muka / DP (Sudah Dibayar):</div>
                    <div class="col-5">- Rp {{ number_format($invoice->down_payment, 0, ',', '.') }}</div>
                </div>
                <hr class="my-1" style="border-top: 1px dashed #333;">
                <div class="row mb-2 font-weight-bold text-success">
                    <div class="col-7">SISA PELUNASAN DIBAYAR:</div>
                    <div class="col-5" style="font-size: 15px;">Rp {{ number_format($invoice->total_amount - $invoice->down_payment, 0, ',', '.') }}</div>
                </div>
            @else
                <div class="row mb-1">
                    <div class="col-7 text-muted">Subtotal:</div>
                    <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</div>
                </div>
                
                @if($invoice->discount_amount > 0)
                    <div class="row mb-1 text-danger">
                        <div class="col-7">Potongan Diskon:</div>
                        <div class="col-5 font-weight-bold">- Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</div>
                    </div>
                @endif

                <div class="row mb-1">
                    <div class="col-7 text-muted">Biaya Layanan ({{ intval($invoice->service_percent) }}%):</div>
                    <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->service_charge_amount, 0, ',', '.') }}</div>
                </div>

                <div class="row mb-2">
                    <div class="col-7 text-muted">Pajak ({{ intval($invoice->tax_percent) }}%):</div>
                    <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</div>
                </div>

                <hr class="my-1" style="border-top: 1px dashed #333;">

                <div class="row mb-1">
                    <div class="col-7 font-weight-bold text-dark">TOTAL TAGIHAN:</div>
                    <div class="col-5 font-weight-bold text-dark">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>
                </div>

                @if($invoice->down_payment > 0)
                    <div class="row mb-1 text-warning font-weight-bold">
                        <div class="col-7">Uang Muka / DP:</div>
                        <div class="col-5">- Rp {{ number_format($invoice->down_payment, 0, ',', '.') }}</div>
                    </div>
                    <hr class="my-1" style="border-top: 1px dashed #333;">
                    <div class="row mb-2 font-weight-bold text-success">
                        <div class="col-7">SISA PELUNASAN:</div>
                        <div class="col-5" style="font-size: 15px;">Rp {{ number_format($invoice->total_amount - $invoice->down_payment, 0, ',', '.') }}</div>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Bank Account Info -->
    @if($invoice->bankAccount)
        <div class="p-3 mb-4 rounded bg-light" style="border-left: 3px solid #0056b3; font-size: 11px;">
            <strong>Informasi Rekening Pembayaran:</strong>
            <p class="mb-0 text-muted">
                Silakan lakukan transfer ke rekening berikut:<br>
                Bank: <strong>{{ $invoice->bankAccount->bank_name }}</strong> &nbsp;|&nbsp;
                Nomor Rekening: <strong>{{ $invoice->bankAccount->account_number }}</strong> &nbsp;|&nbsp;
                Atas Nama: <strong>{{ $invoice->bankAccount->account_name }}</strong>
            </p>
        </div>
    @endif

    <!-- Notes -->
    @if($invoice->notes)
        <div class="p-3 mb-5 rounded bg-light" style="border-left: 3px solid #6c757d; font-size: 11px;">
            <strong>Catatan:</strong>
            <p class="mb-0 text-muted">{{ $invoice->notes }}</p>
        </div>
    @endif

    <!-- Signature lines -->
    <div class="row signature-section text-center">
        <div class="col-6">
            <p class="mb-2">Tanda Tangan Tamu / Pelanggan,</p>
            <div class="signature-box"></div>
            <p class="mt-2 font-weight-bold text-dark" style="font-size:11px;">( {{ $invoice->guest ? $invoice->guest->formatted_name : ($invoice->customer_name ?: 'Pelanggan') }} )</p>
        </div>
        <div class="col-6">
            <p class="mb-2">Kasir / Front Office,</p>
            <div class="signature-box"></div>
            <p class="mt-2 font-weight-bold text-dark" style="font-size:11px;">( {{ $invoice->creator ? $invoice->creator->name : 'Staff' }} )</p>
        </div>
    </div>

    <div class="mt-5 text-center text-muted" style="font-size: 10px;">
        <p class="mb-0">Terima kasih atas kunjungan Anda di Anda Bungalows and Restaurant!</p>
        <p class="mb-0">&copy; {{ date('Y') }} Anda Bungalows and Restaurant. All Rights Reserved.</p>
    </div>
</div>

<script>
    // Automatically trigger browser print on page load
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>
