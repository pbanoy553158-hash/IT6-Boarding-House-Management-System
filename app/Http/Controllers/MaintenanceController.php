<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the maintenance requests.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $requests = MaintenanceRequest::with(['room', 'tenant'])
            ->when($search, function($query) use ($search) {
                $query->whereHas('tenant', function($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhereHas('room', function($q) use ($search) {
                    $q->where('room_number', 'like', "%{$search}%");
                })->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('request_date', 'desc')
            ->get();

        $maintenanceChoices = [
            'Bed Frame/Cracks', 'Door Knob/Lock', 'Wall Cracks/Paint',
            'Window/Screen Issue', 'Electrical Socket', 'Lighting/Bulb',
            'Plumbing/Leak', 'Cabinet/Closet'
        ];

        $stats = [
            'pending'     => $requests->where('status', 'Pending')->count(),
            'in_progress' => $requests->where('status', 'In Progress')->count(),
            'completed'   => $requests->where('status', 'Completed')->count(),
        ];

        $tenants = Tenant::all();
        $rooms = Room::all();

        return view('maintenance.index', compact('requests', 'tenants', 'rooms', 'stats', 'maintenanceChoices', 'search'));
    }

    /**
     * Store a newly created maintenance request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id'    => 'required|exists:tenants,tenant_id',
            'room_id'      => 'required|exists:rooms,room_id',
            'description'  => 'required|string',
            'status'       => 'required|in:Pending,In Progress,Completed',
            'request_date' => 'required|date',
            'tags'         => 'nullable|array',
        ]);

        $tags = $request->input('tags', []);
        $tagString = !empty($tags) ? '[' . implode(', ', $tags) . '] ' : '';
        
        $cleanDescription = preg_replace('/^\[.*?\]\s*/', '', $request->description);
        $finalDescription = $tagString . $cleanDescription;

        MaintenanceRequest::create([
            'tenant_id'    => $request->tenant_id,
            'room_id'      => $request->room_id,
            'description'  => $finalDescription,
            'status'       => $request->status,
            'request_date' => $request->request_date,
        ]);

        return redirect()->back()->with('success', 'Maintenance request logged.');
    }

    /**
     * Show the form for editing the specified maintenance request.
     * FIXES: Call to undefined method MaintenanceController::edit()
     */
    public function edit($id)
    {
        // Use findOrFail so it throws a 404 if the ID is wrong
        $request = MaintenanceRequest::findOrFail($id);
        
        $tenants = Tenant::all();
        $rooms = Room::all();
        $maintenanceChoices = [
            'Bed Frame/Cracks', 'Door Knob/Lock', 'Wall Cracks/Paint',
            'Window/Screen Issue', 'Electrical Socket', 'Lighting/Bulb',
            'Plumbing/Leak', 'Cabinet/Closet'
        ];

        return view('maintenance.edit', compact('request', 'tenants', 'rooms', 'maintenanceChoices'));
    }

    /**
     * Update the specified maintenance request in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tenant_id'    => 'required|exists:tenants,tenant_id',
            'room_id'      => 'required|exists:rooms,room_id',
            'description'  => 'required|string',
            'status'       => 'required|in:Pending,In Progress,Completed',
            'request_date' => 'required|date',
        ]);

        $maintenance = MaintenanceRequest::findOrFail($id);
        $maintenance->update($validated);

        return redirect()->back()->with('success', 'Ticket updated successfully.');
    }

    /**
     * Remove the specified maintenance request from storage.
     */
    public function destroy($id)
    {
        MaintenanceRequest::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Ticket removed.');
    }
}