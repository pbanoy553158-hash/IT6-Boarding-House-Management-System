<?php

namespace App\Http\Controllers;

use App\Models\Appliance;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplianceController extends Controller
{
    /**
     * Display the Appliance Catalog and Registry with search/pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $query = Appliance::query();

        if ($search) {
            $query->where('item_name', 'LIKE', "%{$search}%");
        }

        // Fetch appliances for the catalog list
        $appliances = $query->orderBy('item_name', 'asc')->paginate(10);

        // Fetch all residents and their assigned appliances for the Registry section
        $tenants = Tenant::with('appliances')->get();

        return view('appliances.index', compact('appliances', 'tenants', 'search'));
    }

    /**
     * Store a new appliance type in the catalog.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_name'   => 'required|string|max:255|unique:appliances,item_name',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        Appliance::create([
            'item_name'   => $request->item_name,
            'monthly_fee' => $request->monthly_fee,
        ]);

        return redirect()->route('appliances.index')->with('success', 'New appliance added to catalog!');
    }

    /**
     * Update an existing appliance type in the catalog.
     */
    public function update(Request $request, $id)
    {
        $appliance = Appliance::findOrFail($id);

        $request->validate([
            'item_name'   => 'required|string|max:255|unique:appliances,item_name,' . $id . ',appliance_id',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        $appliance->update([
            'item_name'   => $request->item_name,
            'monthly_fee' => $request->monthly_fee,
        ]);

        return redirect()->route('appliances.index')->with('success', 'Appliance updated successfully.');
    }

    /**
     * Remove an appliance from the catalog.
     */
    public function destroy($id)
    {
        $appliance = Appliance::findOrFail($id);
        
        try {
            $appliance->delete();
            return redirect()->route('appliances.index')->with('success', 'Appliance removed from catalog.');
        } catch (\Exception $e) {
            return redirect()->route('appliances.index')->with('error', 'Cannot delete: Item is currently assigned to tenants.');
        }
    }

    /**
     * REGISTRY LOGIC: Assign appliances to a tenant.
     */
    public function assign(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,tenant_id',
            'appliances' => 'required|array',
            'start_date' => 'required|date',
        ]);

        // Sync without detaching allows you to update existing lists easily
        $tenant = Tenant::findOrFail($request->tenant_id);
        
        // Pivot data to include the start date for the registry record
        $pivotData = [];
        foreach ($request->appliances as $applianceId) {
            $pivotData[$applianceId] = [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $tenant->appliances()->syncWithoutDetaching($pivotData);

        return back()->with('success', 'Appliances successfully registered to resident.');
    }

    /**
     * REGISTRY LOGIC: Remove a specific assignment from a tenant.
     */
    public function unassign(Request $request, $tenantId, $applianceId)
    {
        $tenant = Tenant::findOrFail($tenantId);
        $tenant->appliances()->detach($applianceId);

        return back()->with('success', 'Appliance removed from resident registry.');
    }
}