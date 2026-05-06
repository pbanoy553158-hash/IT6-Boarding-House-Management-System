<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Appliance;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants with search and pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Tenant::with(['appliances', 'stay']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('address', 'LIKE', "%{$search}%")
                  ->orWhere('contact_number', 'LIKE', "%{$search}%");
            });
        }

        $tenants = $query->orderBy('last_name', 'asc')->paginate(10);
        $availableAppliances = Appliance::all();

        return view('tenants.index', compact('tenants', 'search', 'availableAppliances'));
    }

    /**
     * Store a newly created tenant.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'contact_number' => 'required|string|max:20',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_number' => 'nullable|string|max:20',
        ]);

        Tenant::create([
            'first_name'        => $validated['first_name'],
            'last_name'         => $validated['last_name'],
            'email'             => $validated['email'],
            'address'           => $validated['address'],
            'contact_number'    => $validated['contact_number'],
            'emergency_contact' => $validated['emergency_contact'],
            'emergency_number'  => $validated['emergency_number'] ?? null,
            'date_registered'   => now(),
            'is_active'         => 1,
        ]);

        return redirect()->route('tenants.index')->with('success', 'Tenant added successfully');
    }

    /**
     * Show the form for editing the specified tenant.
     */
    public function edit($id)
    {
        $tenant = Tenant::findOrFail($id);
        return view('tenants.edit', compact('tenant'));
    }

    /**
     * Update the specified tenant.
     */
    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'contact_number' => 'required|string|max:20',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_number' => 'nullable|string|max:20',
            'is_active' => 'required|boolean'
        ]);

        $tenant->update($validated);

        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully');
    }

    /**
     * Show tenant details.
     */
    public function show($id)
    {
        $tenant = Tenant::with(['appliances', 'stay.room'])->findOrFail($id);
        return view('tenants.show', compact('tenant'));
    }

    /**
     * Remove the specified tenant.
     */
    public function destroy($id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->delete();
        
        return redirect()->route('tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}