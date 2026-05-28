<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display the room occupancy and revenue report page.
     */
    public function roomReport(Request $request)
    {
        // Parse date filters or set defaults (start of current month to end of current month)
        $startDateStr = $request->input('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDateStr = $request->input('end_date', Carbon::today()->endOfMonth()->format('Y-m-d'));

        $start = Carbon::parse($startDateStr)->startOfDay();
        $end = Carbon::parse($endDateStr)->endOfDay();

        // Calculate statistics and lists
        $data = $this->calculateReportData($start, $end);

        return view('rooms.report', [
            'startDate' => $startDateStr,
            'endDate' => $endDateStr,
            'stats' => $data['stats'],
            'roomReport' => $data['roomReport'],
            'guests' => $data['guests'],
            'dailyReport' => $data['dailyReport'],
        ]);
    }

    /**
     * Generate and download Excel sheet for the room report.
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->endOfDay();

        // Calculate statistics and lists
        $data = $this->calculateReportData($start, $end);

        $filename = "Laporan_Kamar_" . $start->format('dMy') . "_sd_" . $end->format('dMy') . ".xls";

        // Return response with Excel headers
        return response()->view('rooms.export_excel', [
            'start' => $start,
            'end' => $end,
            'stats' => $data['stats'],
            'roomReport' => $data['roomReport'],
            'guests' => $data['guests'],
            'dailyReport' => $data['dailyReport'],
        ])
        ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');
    }

    /**
     * Internal helper to retrieve and process room and guest data.
     */
    private function calculateReportData(Carbon $start, Carbon $end)
    {
        // Fetch all guest check-ins where check-in date falls in range
        $guests = Guest::with('rooms', 'creator')
            ->whereBetween('check_in_date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->orderBy('check_in_date', 'asc')
            ->get();

        // Initialize report structure for the 14 rooms
        $rooms = Room::orderBy('room_number', 'asc')->get();
        $roomReport = [];
        
        foreach ($rooms as $room) {
            $roomReport[$room->id] = [
                'room_number' => $room->room_number,
                'type' => $room->type,
                'bookings_count' => 0,
                'total_nights' => 0,
                'total_revenue' => 0,
            ];
        }

        // Initialize daily report data for the selected period
        $dailyReport = [];
        $currentDate = $start->copy();
        while ($currentDate->lte($end)) {
            $dateStr = $currentDate->format('Y-m-d');
            $dailyReport[$dateStr] = [
                'date' => $currentDate->copy(),
                'bookings_count' => 0,
                'nights_sold' => 0,
                'revenue' => 0,
            ];
            $currentDate->addDay();
        }

        $totalReservations = $guests->count();
        $totalNightsSold = 0;
        $totalRevenue = 0;
        $occupiedRoomNights = 0;

        foreach ($guests as $guest) {
            $guestNights = $guest->total_nights;
            $guestPayment = $guest->payment_total;
            $roomsLinked = $guest->rooms;
            $roomCount = $roomsLinked->count();

            $totalNightsSold += $guestNights;
            $totalRevenue += $guestPayment;
            
            // For occupancy rate, multi-room counts multiply the night footprint
            $occupiedRoomNights += ($guestNights * max(1, $roomCount));

            // Populate daily stats based on guest check-in date
            $checkInStr = $guest->check_in_date->format('Y-m-d');
            if (isset($dailyReport[$checkInStr])) {
                $dailyReport[$checkInStr]['bookings_count']++;
                $dailyReport[$checkInStr]['nights_sold'] += ($guestNights * max(1, $roomCount));
                $dailyReport[$checkInStr]['revenue'] += $guestPayment;
            }

            if ($roomCount > 0) {
                // Distribute nights and revenue equally among all selected rooms in this check-in
                $nightsPerRoom = $guestNights; 
                $revenuePerRoom = $guestPayment / $roomCount;

                foreach ($roomsLinked as $room) {
                    if (isset($roomReport[$room->id])) {
                        $roomReport[$room->id]['bookings_count']++;
                        $roomReport[$room->id]['total_nights'] += $nightsPerRoom;
                        $roomReport[$room->id]['total_revenue'] += $revenuePerRoom;
                    }
                }
            }
        }

        // Calculate occupancy rate percentage
        $daysCount = max(1, $start->diffInDays($end, true) + 1);
        $totalCapacity = $rooms->count() * $daysCount;
        $occupancyRate = $totalCapacity > 0 ? min(100, ($occupiedRoomNights / $totalCapacity) * 100) : 0;

        $stats = [
            'total_reservations' => $totalReservations,
            'total_nights_sold' => $totalNightsSold,
            'total_revenue' => $totalRevenue,
            'occupancy_rate' => round($occupancyRate, 1),
            'days_count' => $daysCount,
        ];

        return [
            'stats' => $stats,
            'roomReport' => $roomReport,
            'guests' => $guests,
            'dailyReport' => $dailyReport,
        ];
    }
}
