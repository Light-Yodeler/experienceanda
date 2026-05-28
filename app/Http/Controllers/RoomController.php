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
}
