@extends('layouts.admin')

@section('title', 'Laporan Kamar')
@section('page-title', 'Laporan Hunian & Pendapatan Kamar')

@section('content')
<!-- Date Filter Card -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.rooms') }}" class="row align-items-end">
            <div class="col-md-4 form-group mb-2 mb-md-0">
                <label for="start_date" class="font-weight-bold text-dark">Tanggal Mulai</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}" required>
            </div>
            <div class="col-md-4 form-group mb-2 mb-md-0">
                <label for="end_date" class="font-weight-bold text-dark">Tanggal Selesai</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}" required>
            </div>
            <div class="col-md-4 d-flex">
                <button type="submit" class="btn btn-primary flex-fill mr-2 font-weight-bold">
                    <i class="fas fa-filter mr-1"></i> Filter Laporan
                </button>
                <a href="{{ route('reports.rooms.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                   class="btn btn-success flex-fill font-weight-bold">
                    <i class="fas fa-file-excel mr-1"></i> Ekspor Excel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Metric Cards -->
<div class="row">
    <!-- Stat 1: Total Reservasi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-primary h-100 py-2" style="border-left-color: #4e73df !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-primary">Total Reservasi</div>
                        <div class="stat-value">{{ $stats['total_reservations'] }} Reservasi</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-gray-300 stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Malam Terjual -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-info h-100 py-2" style="border-left-color: #36b9cc !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-info">Malam Terjual (Nights Sold)</div>
                        <div class="stat-value">{{ $stats['total_nights_sold'] }} Malam</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-moon fa-2x text-gray-300 stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Total Pendapatan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-success h-100 py-2" style="border-left-color: #1cc88a !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-success">Total Pendapatan</div>
                        <div class="stat-value" style="font-size: 1.45rem;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-gray-300 stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Rata-rata Hunian -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow border-left-warning h-100 py-2" style="border-left-color: #f6c23e !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="stat-label text-warning">Okupansi Kamar</div>
                        <div class="stat-value">{{ $stats['occupancy_rate'] }}%</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-pie fa-2x text-gray-300 stat-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs and Tables -->
<div class="card shadow mb-4">
    <div class="card-header p-0 border-bottom-0 bg-light">
        <ul class="nav nav-tabs" id="reportTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active font-weight-bold px-4 py-3" id="summary-tab" data-toggle="tab" href="#summary" role="tab">
                    <i class="fas fa-hotel mr-2 text-primary"></i>Ringkasan Performa Kamar
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold px-4 py-3" id="daily-tab" data-toggle="tab" href="#daily" role="tab">
                    <i class="fas fa-chart-line mr-2 text-info"></i>Pendapatan Harian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold px-4 py-3" id="detail-tab" data-toggle="tab" href="#detail" role="tab">
                    <i class="fas fa-list-ul mr-2 text-success"></i>Detail Transaksi Reservasi
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="reportTabsContent">
            
            <!-- Tab 1: Ringkasan Per Kamar -->
            <div class="tab-pane fade show active" id="summary" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="summaryTable" width="100%" cellspacing="0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="text-center" style="width: 100px;">Nomor Kamar</th>
                                <th class="text-center" style="width: 150px;">Tipe Kamar</th>
                                <th class="text-center">Frekuensi Dipesan</th>
                                <th class="text-center">Total Malam Terisi</th>
                                <th class="text-right">Kontribusi Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $grandTotalBookings = 0;
                                $grandTotalNights = 0;
                                $grandTotalRev = 0;
                            @endphp
                            @foreach($roomReport as $report)
                                @php
                                    $grandTotalBookings += $report['bookings_count'];
                                    $grandTotalNights += $report['total_nights'];
                                    $grandTotalRev += $report['total_revenue'];
                                @endphp
                                <tr>
                                    <td class="text-center font-weight-bold text-dark">{{ $report['room_number'] }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-{{ $report['type'] === 'double' ? 'primary' : 'warning' }} text-uppercase">
                                            {{ $report['type'] }}
                                        </span>
                                    </td>
                                    <td class="text-center font-weight-bold">{{ $report['bookings_count'] }} kali</td>
                                    <td class="text-center">{{ $report['total_nights'] }} Malam</td>
                                    <td class="text-right text-success font-weight-bold">Rp {{ number_format($report['total_revenue'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light font-weight-bold text-dark">
                            <tr>
                                <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                                <td class="text-center">{{ $grandTotalBookings }} Kali</td>
                                <td class="text-center">{{ $grandTotalNights }} Malam</td>
                                <td class="text-right text-success" style="font-size: 1.1rem;">Rp {{ number_format($grandTotalRev, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Pendapatan Harian -->
            <div class="tab-pane fade" id="daily" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="dailyTable" width="100%" cellspacing="0">
                        <thead class="bg-info text-white">
                            <tr>
                                <th class="text-center" style="width: 150px;">Hari</th>
                                <th class="text-center" style="width: 150px;">Tanggal</th>
                                <th class="text-center">Jumlah Check-In</th>
                                <th class="text-center">Kamar Terjual (Nights Sold)</th>
                                <th class="text-right">Pendapatan Harian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalDailyBookings = 0;
                                $totalDailyNights = 0;
                                $totalDailyRevenue = 0;
                                $indonesianDays = [
                                    'Sunday' => 'Minggu',
                                    'Monday' => 'Senin',
                                    'Tuesday' => 'Selasa',
                                    'Wednesday' => 'Rabu',
                                    'Thursday' => 'Kamis',
                                    'Friday' => 'Jumat',
                                    'Saturday' => 'Sabtu'
                                ];
                            @endphp
                            @foreach($dailyReport as $dayData)
                                @php
                                    $dayNameEnglish = $dayData['date']->format('l');
                                    $dayNameIndo = $indonesianDays[$dayNameEnglish] ?? $dayNameEnglish;
                                    
                                    $totalDailyBookings += $dayData['bookings_count'];
                                    $totalDailyNights += $dayData['nights_sold'];
                                    $totalDailyRevenue += $dayData['revenue'];
                                    
                                    $isWeekend = in_array($dayNameEnglish, ['Saturday', 'Sunday']);
                                @endphp
                                <tr class="{{ $isWeekend ? 'bg-light font-weight-bold text-dark' : '' }}">
                                    <td class="text-center font-weight-bold {{ $isWeekend ? 'text-danger' : 'text-secondary' }}">{{ $dayNameIndo }}</td>
                                    <td class="text-center">{{ $dayData['date']->format('d/m/Y') }}</td>
                                    <td class="text-center font-weight-bold">{{ $dayData['bookings_count'] }} Reservasi</td>
                                    <td class="text-center">{{ $dayData['nights_sold'] }} Malam</td>
                                    <td class="text-right font-weight-bold text-success">
                                        Rp {{ number_format($dayData['revenue'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light font-weight-bold text-dark">
                            <tr>
                                <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                                <td class="text-center">{{ $totalDailyBookings }} Reservasi</td>
                                <td class="text-center">{{ $totalDailyNights }} Malam</td>
                                <td class="text-right text-success" style="font-size: 1.1rem;">
                                    Rp {{ number_format($totalDailyRevenue, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tab 3: Detail Transaksi Tamu -->
            <div class="tab-pane fade" id="detail" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="detailTable" width="100%" cellspacing="0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th>Tgl Input</th>
                                <th>Nama Tamu</th>
                                <th>Tipe</th>
                                <th>Booking ID</th>
                                <th>Kamar</th>
                                <th class="text-center">Jml Kamar</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th class="text-center">Malam</th>
                                <th class="text-right">Tarif</th>
                                <th class="text-right">Total Bayar</th>
                                <th>Oleh Staf</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($guests->isEmpty())
                                <tr>
                                    <td colspan="12" class="text-center text-muted">Tidak ada transaksi check-in pada periode ini.</td>
                                </tr>
                            @else
                                @foreach($guests as $guest)
                                    <tr>
                                        <td>{{ $guest->registration_date->format('d M Y') }}</td>
                                        <td class="font-weight-bold text-dark">{{ htmlspecialchars($guest->formatted_name) }}</td>
                                        <td>
                                            @if($guest->type === 'online')
                                                <span class="badge badge-info"><i class="fas fa-globe mr-1"></i>Online</span>
                                            @else
                                                <span class="badge badge-warning"><i class="fas fa-walking mr-1"></i>Walk-in</span>
                                            @endif
                                        </td>
                                        <td>{{ $guest->booking_id ?? '-' }}</td>
                                        <td class="font-weight-bold text-primary">{{ $guest->room_number }}</td>
                                        <td class="text-center font-weight-bold">{{ $guest->rooms->count() }}</td>
                                        <td>{{ $guest->check_in_date->format('d M Y') }}</td>
                                        <td>{{ $guest->check_out_date->format('d M Y') }}</td>
                                        <td class="text-center">{{ $guest->total_nights }} Malam</td>
                                        <td class="text-right text-muted">Rp {{ number_format($guest->rate, 0, ',', '.') }}</td>
                                        <td class="text-right text-success font-weight-bold">Rp {{ number_format($guest->payment_total, 0, ',', '.') }}</td>
                                        <td>{{ $guest->creator ? $guest->creator->name : 'System' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi DataTables lokal untuk keindahan interface
    $('#summaryTable').DataTable({
        pageLength: 14,
        lengthChange: false,
        searching: false,
        paging: false,
        info: false,
        order: [[0, 'asc']]
    });

    $('#dailyTable').DataTable({
        pageLength: 31,
        lengthChange: true,
        searching: false,
        ordering: false,
        language: {
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ hari",
            lengthMenu: "Tampilkan _MENU_ hari",
            paginate: {
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });

    $('#detailTable').DataTable({
        pageLength: 10,
        language: {
            search: "Cari Transaksi:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            paginate: {
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });
});
</script>
@endpush
