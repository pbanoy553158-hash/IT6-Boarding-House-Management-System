<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Room;
use App\Models\StayRecord;
use App\Models\TenantAppliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StayController extends Controller
{
    /**
     * Display a listing of stay records with status filtering.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        // Fetch records based on the Tenant's current is_active status
        $stays = StayRecord::with(['tenant', 'room'])
            ->when($status, function ($query) use ($status) {
                return $query->whereHas('tenant', function ($q) use ($status) {
                    $q->where('is_active', $status === 'active');
                });
            })
            ->orderBy('stay_id', 'desc')
            ->get();

        // Dropdown: Only active tenants who are NOT currently checked into a room
        $tenants = Tenant::where('is_active', 1)
            ->whereDoesntHave('stayRecords', function ($query) { 
                $query->whereNull('move_out_date');
            })
            ->orderBy('last_name', 'asc')
            ->get();

        // Fetch rooms with active resident counts
        $rooms = Room::withCount(['stayRecords as active_tenants_count' => function ($query) {
            $query->whereNull('move_out_date');
        }])->orderBy('room_number', 'asc')->get();

        return view('stays.index', compact('stays', 'tenants', 'rooms', 'status'));
    }

    /**
     * Store a new stay record (Check-in).
     */
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id'    => 'required|exists:tenants,tenant_id',
            'room_id'      => 'required|exists:rooms,room_id',
            'move_in_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $room = Room::withCount(['stayRecords as active_tenants_count' => function ($query) {
                $query->whereNull('move_out_date');
            }])->findOrFail($request->room_id);

            if ($room->active_tenants_count >= $room->capacity) {
                return back()->with('error', "Room {$room->room_number} is already at full capacity.");
            }

            StayRecord::create([
                'tenant_id'    => $request->tenant_id,
                'room_id'      => $request->room_id,
                'move_in_date' => $request->move_in_date,
                'amount_paid'  => $room->price_per_month,
            ]);

            // When checking in, ensure tenant is active (safety check)
            Tenant::where('tenant_id', $request->tenant_id)->update(['is_active' => 1]);

            $this->refreshRoomStatus($room->room_id);

            DB::commit();
            return redirect()->route('stays.index')->with('success', 'Resident assigned successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Check-in failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle check-out: Marks stay as finished AND deactivates tenant.
     */
    public function checkout($stay_id)
    {
        try {
            DB::beginTransaction();
            
            $stay = StayRecord::findOrFail($stay_id);
            
            // 1. End the stay record
            $stay->update(['move_out_date' => now()->toDateString()]);
            
            // 2. MANDATORY: Deactivate the tenant profile (is_active = 0)
            if ($stay->tenant) {
                $stay->tenant->update(['is_active' => 0]);
            }
            
            // 3. Set appliances to Offline
            TenantAppliance::where('tenant_id', $stay->tenant_id)->update(['status' => 'Offline']);
            
            // 4. Update room status
            $this->refreshRoomStatus($stay->room_id);

            DB::commit();
            return redirect()->back()->with('success', 'Resident checked out. Tenant profile is now Inactive.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Check-out failed: ' . $e->getMessage());
        }
    }

    /**
     * Update record manually: Syncs is_active based on presence of move_out_date.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'room_id'       => 'required|exists:rooms,room_id',
            'move_in_date'  => 'required|date',
            'move_out_date' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            $stay = StayRecord::findOrFail($id);
            $oldRoomId = $stay->room_id;

            $stay->update([
                'room_id'       => $request->room_id,
                'move_in_date'  => $request->move_in_date,
                'move_out_date' => $request->move_out_date,
            ]);

            // If move_out_date is filled, tenant is INACTIVE (0). If null, tenant is ACTIVE (1).
            if ($stay->tenant) {
                $newStatus = $request->filled('move_out_date') ? 0 : 1;
                $stay->tenant->update(['is_active' => $newStatus]);
            }

            // Sync room statuses
            $roomsToUpdate = array_unique([$oldRoomId, $request->room_id]);
            foreach ($roomsToUpdate as $roomId) {
                $this->refreshRoomStatus($roomId);
            }

            DB::commit();
            return redirect()->route('stays.index')->with('success', 'Stay and Tenant status synchronized.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    /**
     * Remove the stay record and refresh room availability.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $stay = StayRecord::findOrFail($id);
            $roomId = $stay->room_id;
            
            $stay->delete();
            $this->refreshRoomStatus($roomId);

            DB::commit();
            return redirect()->route('stays.index')->with('success', 'Record removed.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('stays.index')->with('error', 'Delete failed.');
        }
    }

    /**
     * Helper: Updates Room status based on current active residents.
     */
    private function refreshRoomStatus($roomId)
    {
        $room = Room::withCount(['stayRecords as active_count' => function ($query) {
            $query->whereNull('move_out_date');
        }])->find($roomId);

        if ($room) {
            $newStatus = ($room->active_count >= $room->capacity) ? 'Occupied' : 'Available';
            $room->update(['status' => $newStatus]);
        }
    }
}