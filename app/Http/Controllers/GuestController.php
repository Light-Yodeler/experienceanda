<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    /**
     * Display a listing of the guests or return DataTable JSON.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Guest::with('creator', 'rooms', 'invoices');

            // Filter by Status
            if ($status = $request->input('status')) {
                if ($status !== 'all') {
                    $query->where('status', $status);
                }
            }

            // Global Search
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('booking_id', 'like', "%{$search}%")
                      ->orWhere('room_number', 'like', "%{$search}%")
                      ->orWhere('nationality', 'like', "%{$search}%");
                });
            }

            $total = $query->count();

            // Ordering
            $columns = [
                0 => 'registration_date',
                1 => 'name',
                2 => 'type',
                3 => 'booking_id',
                4 => 'nationality',
                5 => 'room_number',
                6 => 'id', // room_count
                7 => 'check_in_date',
                8 => 'check_out_date',
                9 => 'total_nights',
                10 => 'payment_total',
                11 => 'status',
                12 => 'created_by'
            ];
            $orderIndex = $request->input('order.0.column', 0);
            $orderColumn = $columns[$orderIndex] ?? 'id';
            $orderDir = $request->input('order.0.dir', 'desc');
            $query->orderBy($orderColumn, $orderDir);

            // Pagination
            $start = $request->input('start', 0);
            $length = $request->input('length', 10);
            $guests = $query->offset($start)->limit($length)->get();

            $data = $guests->map(function ($guest) {
                // Tipe Badge
                $typeBadge = $guest->type === 'online' 
                    ? '<span class="badge badge-info"><i class="fas fa-globe mr-1"></i>Online</span>' 
                    : '<span class="badge badge-warning"><i class="fas fa-walking mr-1"></i>Walk-in</span>';

                // Status Badge
                if ($guest->status === 'checked_in') {
                    $statusBadge = '<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Checked In</span>';
                } elseif ($guest->status === 'expected') {
                    $statusBadge = '<span class="badge badge-warning text-dark"><i class="fas fa-clock mr-1"></i>Akan Check-In</span>';
                } else {
                    $statusBadge = '<span class="badge badge-secondary"><i class="fas fa-history mr-1"></i>Checked Out</span>';
                    if ($guest->early_checkout_reason) {
                        $statusBadge .= '<br><small class="text-danger font-weight-bold" title="Alasan: ' . htmlspecialchars($guest->early_checkout_reason) . '"><i class="fas fa-exclamation-triangle mr-1"></i>Awal: ' . htmlspecialchars(\Illuminate\Support\Str::limit($guest->early_checkout_reason, 15)) . '</small>';
                    }
                }

                // Format Currency Rupiah/General IDR style, or just prefix with Rp/currency
                $formattedRate = 'Rp ' . number_format($guest->rate, 0, ',', '.');
                $formattedTotal = 'Rp ' . number_format($guest->payment_total, 0, ',', '.');

                // Creator name
                $creatorName = $guest->creator ? htmlspecialchars($guest->creator->name) : '<span class="text-muted">System</span>';

                // Display notes under guest name if present
                $nameHtml = htmlspecialchars($guest->formatted_name);
                if ($guest->notes) {
                    $nameHtml .= '<br><small class="text-info font-weight-bold" title="Catatan"><i class="fas fa-sticky-note mr-1"></i>' . htmlspecialchars($guest->notes) . '</small>';
                }

                $roomInvoice = $guest->invoices->firstWhere('invoice_type', 'room');
                $hasRoomInvoice = !is_null($roomInvoice);
                $roomInvoiceId = $hasRoomInvoice ? $roomInvoice->id : null;

                return [
                    'id' => $guest->id,
                    'registration_date' => $guest->registration_date->format('d M Y'),
                    'name' => $nameHtml,
                    'type' => $typeBadge,
                    'booking_id' => $guest->booking_id ? htmlspecialchars($guest->booking_id) : '<span class="text-muted">-</span>',
                    'nationality' => htmlspecialchars($guest->nationality),
                    'room_number' => htmlspecialchars($guest->room_number),
                    'room_count' => $guest->rooms->count() . ' Kamar',
                    'check_in_date' => $guest->check_in_date->format('d M Y'),
                    'check_out_date' => $guest->check_out_date->format('d M Y'),
                    'total_nights' => $guest->total_nights . ' Malam',
                    'rate' => $formattedRate,
                    'payment_total' => $formattedTotal,
                    'status' => $statusBadge,
                    'creator' => $creatorName,
                    'actions' => [
                        'id' => $guest->id,
                        'status' => $guest->status,
                        'has_room_invoice' => $hasRoomInvoice,
                        'room_invoice_id' => $roomInvoiceId,
                    ],
                ];
            });

            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $data,
            ]);
        }

        // Statistik Tamu Hari Ini
        $today = Carbon::today();
        $stats = [
            'expected_today' => Guest::whereDate('check_in_date', $today)->where('status', 'expected')->count(),
            'checkin_today' => Guest::whereDate('check_in_date', $today)->where('status', 'checked_in')->count(),
            'checkout_today' => Guest::whereDate('check_out_date', $today)->count(),
            'active_guests' => Guest::where('status', 'checked_in')->count(),
            'walkin_today' => Guest::whereDate('registration_date', $today)->where('type', 'walk_in')->count(),
        ];

        // Load all rooms for checkboxes in the check-in modal
        // Group by type or just pass all ordered by number
        $rooms = Room::with(['guests' => function ($query) {
            $query->whereIn('status', ['checked_in', 'expected']);
        }])->orderBy('room_number', 'asc')->get();

        return view('guests.index', compact('stats', 'rooms'));
    }

    /**
     * Store a newly created guest.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => ['required', 'string', 'in:online,walk_in'],
            'title' => ['nullable', 'string', 'in:Mr.,Mrs.,Ms.'],
            'name' => ['required', 'string', 'max:255'],
            'total_person' => ['required', 'integer', 'min:1'],
            'booking_id' => ['required_if:type,online', 'nullable', 'string', 'max:255'],
            'nationality' => ['required', 'string', 'max:255'],
            'rooms' => ['required', 'array'],
            'rooms.*' => ['exists:rooms,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after_or_equal:check_in_date'],
            'rate' => ['required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'string', 'in:expected,checked_in'],
            'notes' => ['nullable', 'string'],
        ]);

        $status = $request->input('status', 'checked_in');
        $inDate = Carbon::parse($request->check_in_date);
        $outDate = Carbon::parse($request->check_out_date);

        if ($status === 'checked_in' && Carbon::today()->lt($inDate)) {
            return response()->json([
                'success' => false,
                'message' => 'Tamu dengan status Checked In tidak boleh memiliki tanggal check-in di masa depan.'
            ], 422);
        }

        // Validate room availability and cleanliness
        $rooms = Room::whereIn('id', $request->rooms)->get();
        foreach ($rooms as $room) {
            $isOccupied = $room->guests()
                ->whereIn('status', ['checked_in', 'expected'])
                ->where(function ($query) use ($inDate, $outDate) {
                    $query->where('check_in_date', '<', $outDate)
                          ->where('check_out_date', '>', $inDate);
                })
                ->exists();

            if ($isOccupied) {
                return response()->json([
                    'success' => false,
                    'message' => "Kamar {$room->room_number} sedang terisi."
                ], 422);
            }
            if ($status === 'checked_in' && $room->status === 'dirty') {
                return response()->json([
                    'success' => false,
                    'message' => "Kamar {$room->room_number} masih kotor dan belum siap digunakan."
                ], 422);
            }
        }
        
        // Hitung total malam (minimal 1 malam jika check-in & check-out di hari yang sama)
        $nights = $inDate->diffInDays($outDate, true);
        $nights = max(1, $nights);

        $rate = $request->rate;
        $roomCount = count($request->rooms);
        $paymentTotal = $nights * $rate * $roomCount;

        // Dapatkan string nomor kamar untuk cache di tabel guests
        $rooms = Room::whereIn('id', $request->rooms)->get();
        $roomNumbersStr = $rooms->pluck('room_number')->implode(', ');

        $guest = Guest::create([
            'registration_date' => Carbon::today(),
            'title' => $request->title,
            'name' => $request->name,
            'total_person' => $request->total_person,
            'booking_id' => $request->type === 'online' ? $request->booking_id : null,
            'nationality' => $request->nationality,
            'room_number' => $roomNumbersStr,
            'check_in_date' => $inDate,
            'check_out_date' => $outDate,
            'total_nights' => $nights,
            'rate' => $rate,
            'payment_total' => $paymentTotal,
            'type' => $request->type,
            'status' => $status,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        // Sync pivot
        $guest->rooms()->sync($request->rooms);

        // Mark associated rooms as ready (only if checked in)
        if ($status === 'checked_in') {
            Room::whereIn('id', $request->rooms)->update(['status' => 'ready']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tamu berhasil check-in.',
            'guest' => $guest
        ]);
    }

    /**
     * Show guest details for editing.
     */
    public function show(Guest $guest)
    {
        if ($guest->status === 'checked_out' && !auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki wewenang untuk melihat data tamu yang sudah check-out.'
            ], 403);
        }

        $guestData = $guest->toArray();
        $guestData['room_ids'] = $guest->rooms->pluck('id')->toArray();
        
        return response()->json($guestData);
    }

    /**
     * Update guest details.
     */
    public function update(Request $request, Guest $guest)
    {
        if ($guest->status === 'checked_out' && !$request->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki wewenang untuk mengedit data tamu yang sudah check-out.'
            ], 403);
        }

        $oldStatus = $guest->status;

        $request->validate([
            'type' => ['required', 'string', 'in:online,walk_in'],
            'title' => ['nullable', 'string', 'in:Mr.,Mrs.,Ms.'],
            'name' => ['required', 'string', 'max:255'],
            'total_person' => ['required', 'integer', 'min:1'],
            'booking_id' => ['required_if:type,online', 'nullable', 'string', 'max:255'],
            'nationality' => ['required', 'string', 'max:255'],
            'rooms' => ['required', 'array'],
            'rooms.*' => ['exists:rooms,id'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after_or_equal:check_in_date'],
            'rate' => ['required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:expected,checked_in,checked_out'],
            'notes' => ['nullable', 'string'],
        ]);

        $status = $request->input('status', $guest->status);
        $inDate = Carbon::parse($request->check_in_date);
        $outDate = Carbon::parse($request->check_out_date);

        if ($status === 'checked_in' && Carbon::today()->lt($inDate)) {
            return response()->json([
                'success' => false,
                'message' => 'Tamu dengan status Checked In tidak boleh memiliki tanggal check-in di masa depan.'
            ], 422);
        }

        // Validate room availability and cleanliness (excluding the guest's own reservation from check)
        $rooms = Room::whereIn('id', $request->rooms)->get();
        foreach ($rooms as $room) {
            $isOccupied = $room->guests()
                ->where('guests.id', '!=', $guest->id)
                ->whereIn('status', ['checked_in', 'expected'])
                ->where(function ($query) use ($inDate, $outDate) {
                    $query->where('check_in_date', '<', $outDate)
                          ->where('check_out_date', '>', $inDate);
                })
                ->exists();

            if ($isOccupied) {
                return response()->json([
                    'success' => false,
                    'message' => "Kamar {$room->room_number} sedang terisi."
                ], 422);
            }
            if ($status === 'checked_in' && $room->status === 'dirty') {
                return response()->json([
                    'success' => false,
                    'message' => "Kamar {$room->room_number} masih kotor dan belum siap digunakan."
                ], 422);
            }
        }
        
        $nights = $inDate->diffInDays($outDate, true);
        $nights = max(1, $nights);

        $rate = $request->rate;
        $roomCount = count($request->rooms);
        $paymentTotal = $nights * $rate * $roomCount;

        // Dapatkan string nomor kamar untuk cache di tabel guests
        $rooms = Room::whereIn('id', $request->rooms)->get();
        $roomNumbersStr = $rooms->pluck('room_number')->implode(', ');

        // Get old room IDs to check if guest changes rooms
        $oldRoomIds = $guest->rooms->pluck('id')->toArray();

        $guest->update([
            'title' => $request->title,
            'name' => $request->name,
            'total_person' => $request->total_person,
            'booking_id' => $request->type === 'online' ? $request->booking_id : null,
            'nationality' => $request->nationality,
            'room_number' => $roomNumbersStr,
            'check_in_date' => $inDate,
            'check_out_date' => $outDate,
            'total_nights' => $nights,
            'rate' => $rate,
            'payment_total' => $paymentTotal,
            'type' => $request->type,
            'status' => $status,
            'notes' => $request->notes,
        ]);

        // Sync pivot
        $guest->rooms()->sync($request->rooms);

        // Mark associated rooms as ready (only if status is checked_in)
        if ($status === 'checked_in') {
            Room::whereIn('id', $request->rooms)->update(['status' => 'ready', 'notes' => null]);
        }

        // Mark left-behind rooms as dirty with notes (only if old status was checked_in)
        if ($oldStatus === 'checked_in') {
            $leftBehindRoomIds = array_diff($oldRoomIds, $request->rooms);
            if (!empty($leftBehindRoomIds)) {
                Room::whereIn('id', $leftBehindRoomIds)->update([
                    'status' => 'dirty',
                    'notes' => "Pindah kamar (Tamu: {$guest->name})"
                ]);
            }
        }

        // If status changed to checked_out, mark rooms as dirty
        if (($oldStatus === 'checked_in' || $oldStatus === 'expected') && $status === 'checked_out') {
            foreach ($guest->rooms as $room) {
                $room->update(['status' => 'dirty', 'notes' => null]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Data tamu berhasil diperbarui.'
        ]);
    }

    /**
     * Perform quick check-in for a guest.
     */
    public function checkin(Guest $guest)
    {
        if ($guest->status !== 'expected') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya tamu dengan status Rencana Check-In yang dapat melakukan check-in.'
            ], 422);
        }

        if (Carbon::today()->lt($guest->check_in_date)) {
            return response()->json([
                'success' => false,
                'message' => 'Tanggal check-in belum tiba (Jadwal check-in: ' . $guest->check_in_date->format('d M Y') . '). Silakan edit tanggal check-in terlebih dahulu jika tamu ingin check-in lebih awal.'
            ], 422);
        }

        // Validate room availability and cleanliness
        foreach ($guest->rooms as $room) {
            $isOccupied = $room->guests()->where('status', 'checked_in')->where('guest_id', '!=', $guest->id)->exists();
            if ($isOccupied) {
                return response()->json([
                    'success' => false,
                    'message' => "Kamar {$room->room_number} sedang terisi oleh tamu lain."
                ], 422);
            }
            if ($room->status === 'dirty') {
                return response()->json([
                    'success' => false,
                    'message' => "Kamar {$room->room_number} masih kotor dan belum siap digunakan."
                ], 422);
            }
        }

        $guest->update([
            'status' => 'checked_in',
            'check_in_date' => Carbon::today(), // Update check-in date to today
        ]);

        // Mark associated rooms as ready
        foreach ($guest->rooms as $room) {
            $room->update(['status' => 'ready', 'notes' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tamu berhasil check-in.'
        ]);
    }

    /**
     * Perform quick check-out for a guest.
     */
    public function checkout(Request $request, Guest $guest)
    {
        if ($guest->status === 'checked_out') {
            return response()->json([
                'success' => false,
                'message' => 'Tamu ini sudah melakukan check-out sebelumnya.'
            ], 422);
        }

        // Check if early checkout
        $isEarly = Carbon::today()->lt($guest->check_out_date);

        if ($isEarly && !$request->filled('early_checkout_reason')) {
            return response()->json([
                'success' => false,
                'requires_reason' => true,
                'message' => 'Tamu melakukan check-out lebih awal dari jadwal yang direncanakan. Harap berikan alasan.'
            ], 422);
        }

        $updateData = [
            'status' => 'checked_out'
        ];

        if ($isEarly) {
            $request->validate([
                'early_checkout_reason' => 'required|string|max:255'
            ]);
            $updateData['early_checkout_reason'] = $request->input('early_checkout_reason');
        }

        $guest->update($updateData);

        // Mark associated rooms as dirty (not ready) and clear notes
        foreach ($guest->rooms as $room) {
            $room->update(['status' => 'dirty', 'notes' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tamu berhasil check-out.'
        ]);
    }

    /**
     * Delete guest record.
     */
    public function destroy(Guest $guest)
    {
        // Pengecekan authorization manual jika butuh, tapi route middleware sudah menangani
        $guest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data tamu berhasil dihapus.'
        ]);
    }
}
