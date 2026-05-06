<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms with active tenant counts.
     */
    public function index(Request $request)
    {
        // standardized relationship name to stayRecords
        $query = Room::withCount(['stayRecords as active_tenants_count' => function($query) {
            $query->whereNull('move_out_date');
        }]);

        // Handle Search by Room Number
        if ($request->filled('search')) {
            $query->where('room_number', 'like', '%' . $request->search . '%');
        }

        // Handle Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->orderBy('room_number', 'asc')->get();

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Store a newly created room.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'     => 'required|unique:rooms,room_number',
            'room_type'       => 'required|in:Single,Double,Triple,Quad', 
            'price_per_month' => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1' 
        ]);

        // New rooms are always "Available" by default
        Room::create([
            'room_number'     => $validated['room_number'],
            'room_type'       => $validated['room_type'],
            'price_per_month' => $validated['price_per_month'],
            'status'          => 'Available',
            'capacity'        => $validated['capacity'],
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    /**
     * Update the room details.
     */
    public function update(Request $request, $id)
    {
        // Find using custom primary key 'room_id'
        $room = Room::where('room_id', $id)->withCount(['stayRecords as active_tenants_count' => function($query) {
            $query->whereNull('move_out_date');
        }])->firstOrFail();

        $validated = $request->validate([
            'room_number'     => 'required|unique:rooms,room_number,' . $id . ',room_id',
            'room_type'       => 'required|in:Single,Double,Triple,Quad',
            'price_per_month' => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1'
        ]);

        // Recalculate status based on the new capacity and current tenants
        $newStatus = ($room->active_tenants_count >= $validated['capacity']) ? 'Occupied' : 'Available';

        $room->update([
            'room_number'     => $validated['room_number'],
            'room_type'       => $validated['room_type'],
            'price_per_month' => $validated['price_per_month'],
            'status'          => $newStatus,
            'capacity'        => $validated['capacity'],
        ]);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    /**
     * Remove the specified room.
     */
    public function destroy($id)
    {
        $room = Room::where('room_id', $id)->firstOrFail();
        
        // Safety check: Prevent deletion if people are still living there
        $hasActiveTenants = $room->stayRecords()->whereNull('move_out_date')->exists();

        if ($hasActiveTenants) {
            return redirect()->route('rooms.index')->with('error', 'Cannot delete Room ' . $room->room_number . ' because it currently has active tenants.');
        }

        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}