<?php

namespace App\Http\Controllers;

use App\Models\Appliance;
use App\Models\Tenant;
use App\Models\TenantAppliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantApplianceController extends Controller
{
    /**
     * Display the registry.
     */
    public function index()
    {
        $tenants = Tenant::orderBy('last_name', 'asc')->get();
        $availableAppliances = Appliance::all();

        $assignments = TenantAppliance::with(['tenant', 'appliance'])
            ->get()
            ->map(function($assignment) {
                return (object) [
                    'id' => $assignment->id,
                    'tenant_id' => $assignment->tenant_id,
                    'appliance_id' => $assignment->appliance_id,
                    'first_name' => $assignment->tenant->first_name ?? 'N/A',
                    'last_name' => $assignment->tenant->last_name ?? 'N/A',
                    'item_name' => $assignment->appliance->item_name ?? 'Unknown',
                    'quantity' => $assignment->quantity,
                    'start_date' => $assignment->start_date,
                    'end_date' => $assignment->end_date,
                    'status' => $assignment->status
                ];
            });

        return view('tenant_appliances.index', compact('tenants', 'availableAppliances', 'assignments'));
    }

    /**
     * Store new appliance assignments.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tenant_id'  => 'required|exists:tenants,tenant_id',
            'appliances' => 'required|array',
            'start_date' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->appliances as $appliance_id) {
                TenantAppliance::create([
                    'tenant_id'    => $request->tenant_id,
                    'appliance_id' => $appliance_id,
                    'quantity'     => 1, 
                    'start_date'   => $request->start_date,
                    'end_date'     => $request->end_date,
                    'status'       => 'Online'
                ]);
            }
        });

        return redirect()->route('appliances.tenant_records')->with('success', 'Items registered successfully!');
    }

    /**
     * Update assignments for a specific tenant.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'appliances' => 'required|array',
            'start_date' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id) {
            // Option A: Hard Reset (Delete and re-add)
            // TenantAppliance::where('tenant_id', $id)->delete();
            
            // Option B: Soft Update (Keep existing, update dates, add new)
            // For simplicity and to match your UI's 'sync' feel:
            TenantAppliance::where('tenant_id', $id)->delete();

            foreach ($request->appliances as $appliance_id) {
                TenantAppliance::create([
                    'tenant_id'    => $id,
                    'appliance_id' => $appliance_id,
                    'quantity'     => 1,
                    'start_date'   => $request->start_date,
                    'end_date'     => $request->end_date,
                    'status'       => 'Online'
                ]);
            }
        });

        return redirect()->route('appliances.tenant_records')->with('success', 'Registry updated!');
    }

    /**
     * NEW: End the billing period for all active appliances of a tenant.
     * Triggered by the "Power" icon in the UI.
     */
    public function endAssignment($tenant_id)
    {
        DB::transaction(function () use ($tenant_id) {
            // Update all records for this tenant that don't have an end_date yet
            TenantAppliance::where('tenant_id', $tenant_id)
                ->whereNull('end_date')
                ->update([
                    'end_date' => now()->toDateString(),
                    'status'   => 'Offline'
                ]);
        });

        return redirect()->route('appliances.tenant_records')->with('success', 'Billing period ended for this resident.');
    }

    /**
     * Remove all appliances for a specific tenant.
     */
    public function unassignAll($tenant_id)
    {
        TenantAppliance::where('tenant_id', $tenant_id)->delete();
        return redirect()->route('appliances.tenant_records')->with('success', 'All appliances removed.');
    }

    /**
     * Remove a single appliance record by its ID.
     */
    public function destroy($id)
    {
        TenantAppliance::destroy($id);
        return redirect()->route('appliances.tenant_records')->with('success', 'Assignment removed.');
    }
}