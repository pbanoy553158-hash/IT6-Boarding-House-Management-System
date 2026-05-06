<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment; // Added this

class DashboardController extends Controller 
{
    public function index() 
    {
        return view('welcome', [
            // 1. Total Revenue from the View
            'totalRevenue' => DB::table('view_revenue_report')->sum('amount_paid') ?? 0,
            
            // 2. NEW: Appliance-specific revenue (Monthly)
            'applianceRevenue' => Payment::where('payment_type', 'Appliances')
                ->whereMonth('payment_date', now()->month)
                ->sum('amount_paid') ?? 0,

            // 3. NEW: List of Unpaid Tenants (Top 5 for the dashboard table)
            'unpaidTenantsList' => DB::table('view_unpaid_tenants')->limit(5)->get(),

            // 4. Room & Tenant Stats
            'rooms' => Room::orderBy('room_number', 'asc')->get(),
            'totalTenants' => Tenant::count(),
            'unpaidCount' => DB::table('view_unpaid_tenants')->count(),
            'availableRoomsCount' => Room::where('status', 'Available')->count(),
            
            // 5. Occupancy Logic
            'occupancyRate' => $this->calculateOccupancyRate(),
        ]);
    }

    private function calculateOccupancyRate()
    {
        $total = Room::count();
        if ($total === 0) return 0;

        $occupied = Room::where('status', 'Occupied')->count();
        return round(($occupied / $total) * 100, 1);
    }
}