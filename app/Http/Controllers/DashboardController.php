<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller 
{
    /**
     * Display the main administrative overview.
     */
    public function index() 
    {
        return view('welcome', [
            // 1. Total All-Time Revenue (Sum of all actual physical payments)
            'totalRevenue' => DB::table('view_revenue_report')->sum('amount_paid') ?? 0,
            
            // 2. Current Month Physical Revenue
            'monthlyRevenue' => Payment::whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('amount_paid') ?? 0,

            // 3. CORRECTED: Calculate the total fees from ACTIVE appliance assignments only.
            // This ignores "Rent" and calculates based on the appliance catalog price.
            'applianceRevenue' => DB::table('tenant_appliances')
                ->join('appliances', 'tenant_appliances.appliance_id', '=', 'appliances.appliance_id')
                ->whereNull('tenant_appliances.end_date') // Only include current residents
                ->where('tenant_appliances.status', 'Online')
                ->sum(DB::raw('appliances.monthly_fee * tenant_appliances.quantity')) ?? 0,

            // 4. List of Unpaid Tenants (From View)
            'unpaidTenantsList' => DB::table('view_unpaid_tenants')->limit(5)->get(),

            // 5. Room & Tenant Statistics
            'rooms' => Room::orderBy('room_number', 'asc')->get(),
            'totalTenants' => Tenant::where('is_active', 1)->count(),
            'unpaidCount' => DB::table('view_unpaid_tenants')->count(),
            'availableRoomsCount' => Room::where('status', 'Available')->count(),
            
            // 6. Visual Occupancy Logic
            'occupancyRate' => $this->calculateOccupancyRate(),
        ]);
    }

    /**
     * Helper to calculate the percentage of occupied rooms.
     */
    private function calculateOccupancyRate()
    {
        $total = Room::count();
        if ($total === 0) return 0;

        $occupied = Room::where('status', 'Occupied')->count();
        return round(($occupied / $total) * 100, 1);
    }
}