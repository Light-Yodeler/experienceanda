<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display the visual room availability board.
     */
    public function index()
    {
        // Load all rooms and eager-load their active (checked-in) or expected guests
        $rooms = Room::with(['guests' => function ($query) {
            $query->whereIn('status', ['checked_in', 'expected']);
        }])->orderBy('room_number', 'asc')->get();

        // Calculate statistics
        $totalRooms = $rooms->count();
        $occupiedCount = 0;
        $reservedCount = 0;
        $dirtyCount = 0;

        $doubleTotal = 0;
        $doubleOccupied = 0;
        $doubleReserved = 0;
        $doubleDirty = 0;

        $twinTotal = 0;
        $twinOccupied = 0;
        $twinReserved = 0;
        $twinDirty = 0;

        foreach ($rooms as $room) {
            $activeGuest = $room->guests->firstWhere('status', 'checked_in');
            $expectedGuest = $room->guests->firstWhere('status', 'expected');

            $isOccupied = !is_null($activeGuest);
            $isReserved = !is_null($expectedGuest);

            if ($isOccupied) {
                $occupiedCount++;
            } elseif ($isReserved) {
                $reservedCount++;
            } elseif ($room->status === 'dirty') {
                $dirtyCount++;
            }

            if ($room->type === 'double') {
                $doubleTotal++;
                if ($isOccupied) {
                    $doubleOccupied++;
                } elseif ($isReserved) {
                    $doubleReserved++;
                } elseif ($room->status === 'dirty') {
                    $doubleDirty++;
                }
            } elseif ($room->type === 'twin') {
                $twinTotal++;
                if ($isOccupied) {
                    $twinOccupied++;
                } elseif ($isReserved) {
                    $twinReserved++;
                } elseif ($room->status === 'dirty') {
                    $twinDirty++;
                }
            }
        }

        $availableCount = $totalRooms - $occupiedCount - $reservedCount - $dirtyCount;
        $doubleAvailable = $doubleTotal - $doubleOccupied - $doubleReserved - $doubleDirty;
        $twinAvailable = $twinTotal - $twinOccupied - $twinReserved - $twinDirty;

        $stats = [
            'total' => $totalRooms,
            'available' => $availableCount, // Vacant & Ready
            'occupied' => $occupiedCount,   // Occupied
            'reserved' => $reservedCount,   // Reserved / Expected
            'dirty' => $dirtyCount,         // Vacant & Dirty
            'double_total' => $doubleTotal,
            'double_available' => $doubleAvailable,
            'double_occupied' => $doubleOccupied,
            'double_reserved' => $doubleReserved,
            'double_dirty' => $doubleDirty,
            'twin_total' => $twinTotal,
            'twin_available' => $twinAvailable,
            'twin_occupied' => $twinOccupied,
            'twin_reserved' => $twinReserved,
            'twin_dirty' => $twinDirty,
        ];

        return view('rooms.index', compact('rooms', 'stats'));
    }

    /**
     * Update the status of a room (e.g., from dirty to ready).
     */
    public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => ['required', 'string', 'in:ready,dirty'],
            'notes' => ['nullable', 'string'],
        ]);

        $updateData = [
            'status' => $request->status,
        ];

        if ($request->status === 'ready') {
            $updateData['notes'] = null;
        } elseif ($request->has('notes')) {
            $updateData['notes'] = $request->notes;
        }

        $room->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Status kamar berhasil diperbarui.',
            'room' => $room
        ]);
    }

    /**
     * Check room availability for a given date range.
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after_or_equal:check_in_date'],
            'exclude_guest_id' => ['nullable', 'integer', 'exists:guests,id'],
        ]);

        $inDate = \Carbon\Carbon::parse($request->check_in_date);
        $outDate = \Carbon\Carbon::parse($request->check_out_date);
        $excludeGuestId = $request->exclude_guest_id;

        $rooms = Room::with(['guests' => function ($query) use ($inDate, $outDate, $excludeGuestId) {
            $query->whereIn('status', ['checked_in', 'expected'])
                ->where(function ($q) use ($inDate, $outDate) {
                    $q->where('check_in_date', '<', $outDate)
                      ->where('check_out_date', '>', $inDate);
                });
            if ($excludeGuestId) {
                $query->where('guests.id', '!=', $excludeGuestId);
            }
        }])->orderBy('room_number', 'asc')->get();

        $availability = $rooms->map(function ($room) {
            $overlappingGuest = $room->guests->first();
            
            $status = 'ready';
            $label = '';
            
            if ($overlappingGuest) {
                if ($overlappingGuest->status === 'checked_in') {
                    $status = 'occupied';
                    $label = 'Terisi (' . $overlappingGuest->name . ')';
                } else {
                    $status = 'expected';
                    $label = 'Disiapkan (' . $overlappingGuest->name . ')';
                }
            } elseif ($room->status === 'dirty') {
                $status = 'dirty';
                $label = 'Kotor' . ($room->notes ? ' (' . $room->notes . ')' : '');
            }

            return [
                'room_id' => $room->id,
                'room_number' => $room->room_number,
                'type' => $room->type,
                'room_status' => $room->status,
                'availability_status' => $status,
                'label' => $label,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $availability
        ]);
    }
}
