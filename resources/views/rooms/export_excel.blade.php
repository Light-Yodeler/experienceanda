<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <!--[if gte mso 9]>
    <xml>
        {!! '<' . 'x:ExcelWorkbook>' !!}
            {!! '<' . 'x:ExcelWorksheets>' !!}
                {!! '<' . 'x:ExcelWorksheet>' !!}
                    {!! '<' . 'x:Name>Laporan Kamar</' . 'x:Name>' !!}
                    {!! '<' . 'x:WorksheetOptions>' !!}
                        {!! '<' . 'x:DisplayGridlines/>' !!}
                    {!! '</' . 'x:WorksheetOptions>' !!}
                {!! '</' . 'x:Worksheet>' !!}
            {!! '</' . 'x:ExcelWorksheets>' !!}
        {!! '</' . 'x:ExcelWorkbook>' !!}
    </xml>
    <![endif]-->
    <style>
        body { font-family: Arial, sans-serif; }
        .title { font-size: 16pt; font-weight: bold; text-align: center; }
        .subtitle { font-size: 12pt; text-align: center; color: #555555; }
        .period { font-size: 10pt; text-align: center; margin-bottom: 20px; font-style: italic; }
        
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th { border: 1px solid #000000; padding: 6px; font-weight: bold; background-color: #4e73df; color: #ffffff; text-align: center; }
        td { border: 1px solid #000000; padding: 6px; }
        
        .section-header { font-size: 11pt; font-weight: bold; margin-top: 15px; margin-bottom: 5px; color: #224abe; }
        .bg-gray { background-color: #f2f2f2; }
        .bg-light-blue { background-color: #e8f0fe; }
        .font-bold { font-weight: bold; }
        
        /* Excel Column Alignments & Formatting */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Excel Custom Formats */
        .excel-number { mso-number-format:"0"; text-align: center; }
        .excel-currency { mso-number-format:'"Rp "#,##0'; text-align: right; }
        .excel-text { mso-number-format:"\@"; text-align: left; }
        .excel-date { mso-number-format:"Short Date"; text-align: center; }
    </style>
</head>
<body>

    <!-- Header info -->
    <div class="title">{{ strtoupper($hotelName) }}</div>
    <div class="subtitle">Laporan Hunian & Pendapatan Kamar</div>
    <div class="period">Periode: {{ $start->format('d F Y') }} s/d {{ $end->format('d F Y') }}</div>

    <!-- Summary Metrics Table -->
    <div class="section-header">RINGKASAN METRIK KINERJA</div>
    <table>
        <thead>
            <tr>
                <th style="background-color: #224abe;">Total Reservasi</th>
                <th style="background-color: #224abe;">Malam Terjual (Nights Sold)</th>
                <th style="background-color: #224abe;">Total Pendapatan</th>
                <th style="background-color: #224abe;">Rata-rata Hunian Kamar (Occupancy Rate)</th>
                <th style="background-color: #224abe;">Jumlah Hari Periode</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #e8f0fe; font-weight: bold;">
                <td class="excel-number">{{ $stats['total_reservations'] }}</td>
                <td class="excel-number">{{ $stats['total_nights_sold'] }} Malam</td>
                <td class="excel-currency">{{ $stats['total_revenue'] }}</td>
                <td style="text-align: center;">{{ $stats['occupancy_rate'] }}%</td>
                <td class="excel-number">{{ $stats['days_count'] }} Hari</td>
            </tr>
        </tbody>
    </table>

    <!-- Section 1: Summary by Room -->
    <div class="section-header">REKAP PERFORMA PER KAMAR</div>
    <table>
        <thead>
            <tr>
                <th>Nomor Kamar</th>
                <th>Tipe Kamar</th>
                <th>Frekuensi Dipesan</th>
                <th>Total Malam Terisi</th>
                <th>Kontribusi Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalBookings = 0;
                $totalNights = 0;
                $totalRevenue = 0;
            @endphp
            @foreach($roomReport as $report)
                @php
                    $totalBookings += $report['bookings_count'];
                    $totalNights += $report['total_nights'];
                    $totalRevenue += $report['total_revenue'];
                @endphp
                <tr>
                    <td class="excel-text" style="font-weight: bold; text-align: center;">{{ $report['room_number'] }}</td>
                    <td style="text-align: center;">{{ strtoupper($report['type']) }}</td>
                    <td class="excel-number">{{ $report['bookings_count'] }}</td>
                    <td class="excel-number">{{ $report['total_nights'] }}</td>
                    <td class="excel-currency">{{ $report['total_revenue'] }}</td>
                </tr>
            @endforeach
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="2" style="text-align: center;">TOTAL KESELURUHAN</td>
                <td class="excel-number">{{ $totalBookings }}</td>
                <td class="excel-number">{{ $totalNights }}</td>
                <td class="excel-currency">{{ $totalRevenue }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Section 2: Rekap Pendapatan Harian -->
    <div class="section-header">REKAP PENDAPATAN HARIAN</div>
    <table>
        <thead>
            <tr>
                <th style="background-color: #36b9cc; color: #ffffff;">Hari</th>
                <th style="background-color: #36b9cc; color: #ffffff;">Tanggal</th>
                <th style="background-color: #36b9cc; color: #ffffff;">Jumlah Check-In</th>
                <th style="background-color: #36b9cc; color: #ffffff;">Kamar Terjual (Nights Sold)</th>
                <th style="background-color: #36b9cc; color: #ffffff;">Pendapatan Harian</th>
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
                <tr style="{{ $isWeekend ? 'background-color: #f9f9f9; font-weight: bold;' : '' }}">
                    <td style="text-align: center;">{{ $dayNameIndo }}</td>
                    <td class="excel-date">{{ $dayData['date']->format('d/m/Y') }}</td>
                    <td class="excel-number">{{ $dayData['bookings_count'] }}</td>
                    <td class="excel-number">{{ $dayData['nights_sold'] }}</td>
                    <td class="excel-currency" style="{{ $isWeekend ? 'font-weight: bold;' : '' }}">{{ $dayData['revenue'] }}</td>
                </tr>
            @endforeach
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="2" style="text-align: center;">TOTAL KESELURUHAN</td>
                <td class="excel-number">{{ $totalDailyBookings }}</td>
                <td class="excel-number">{{ $totalDailyNights }}</td>
                <td class="excel-currency">{{ $totalDailyRevenue }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Section 3: Detailed Check-in Transactions -->
    <div class="section-header">DETAIL TRANSAKSI RESERVASI TAMU</div>
    <table>
        <thead>
            <tr>
                <th style="background-color: #1cc88a;">Tgl Registrasi</th>
                <th style="background-color: #1cc88a;">Nama Tamu</th>
                <th style="background-color: #1cc88a;">Tipe</th>
                <th style="background-color: #1cc88a;">Booking ID</th>
                <th style="background-color: #1cc88a;">Nomor Kamar</th>
                <th style="background-color: #1cc88a;">Jumlah Kamar</th>
                <th style="background-color: #1cc88a;">Check In</th>
                <th style="background-color: #1cc88a;">Check Out</th>
                <th style="background-color: #1cc88a;">Total Malam</th>
                <th style="background-color: #1cc88a;">Tarif per Malam</th>
                <th style="background-color: #1cc88a;">Total Pembayaran</th>
                <th style="background-color: #1cc88a;">Diinput Oleh</th>
            </tr>
        </thead>
        <tbody>
            @if($guests->isEmpty())
                <tr>
                    <td colspan="12" class="text-center" style="font-style: italic;">Tidak ada transaksi check-in pada periode ini.</td>
                </tr>
            @else
                @foreach($guests as $guest)
                    <tr>
                        <td class="excel-date">{{ $guest->registration_date->format('d/m/Y') }}</td>
                        <td class="excel-text" style="font-weight: bold;">{{ $guest->formatted_name }}</td>
                        <td style="text-align: center;">{{ strtoupper($guest->type) }}</td>
                        <td class="excel-text">{{ $guest->booking_id ?? '-' }}</td>
                        <td class="excel-text" style="text-align: center; font-weight: bold;">{{ $guest->room_number }}</td>
                        <td class="excel-number">{{ $guest->rooms->count() }}</td>
                        <td class="excel-date">{{ $guest->check_in_date->format('d/m/Y') }}</td>
                        <td class="excel-date">{{ $guest->check_out_date->format('d/m/Y') }}</td>
                        <td class="excel-number">{{ $guest->total_nights }}</td>
                        <td class="excel-currency">{{ $guest->rate }}</td>
                        <td class="excel-currency" style="font-weight: bold; color: #28a745;">{{ $guest->payment_total }}</td>
                        <td class="excel-text">{{ $guest->creator ? $guest->creator->name : 'System' }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <div style="font-size: 8pt; text-align: left; margin-top: 20px; font-style: italic; color: #777777;">
        Laporan ini diunduh secara otomatis dari sistem manajemen hotel pada {{ date('d F Y, H:i') }} oleh {{ auth()->user()->name }}.
    </div>

</body>
</html>
