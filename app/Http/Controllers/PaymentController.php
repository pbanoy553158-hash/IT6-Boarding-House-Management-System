<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use App\Models\Appliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of physical payments with summary stats.
     */
    public function index(Request $request)
    {
        $query = Payment::with('tenant');

        // Optional Search filter (Tenant Name or Payment ID)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('tenant', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            })->orWhere('payment_id', 'like', "%{$search}%");
        }

        // Type filter (Rent, Appliances, Deposit)
        if ($request->filled('type')) {
            $query->where('payment_type', 'like', "%" . $request->type . "%");
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate(10);

        // Summary statistics for the dashboard cards
        $totalRevenue = Payment::sum('amount_paid');
        $rentCount = Payment::where('payment_type', 'like', '%Rent%')->count();
        $depositCount = Payment::where('payment_type', 'like', '%Deposit%')->count();

        return view('payments.index', compact(
            'payments', 
            'totalRevenue', 
            'rentCount', 
            'depositCount'
        ));
    }

    /**
     * Show the form for recording a physical payment.
     */
    public function create(Request $request)
    {
        // Fetch active tenants with their room prices and appliance totals
        $tenants = Tenant::where('is_active', true)
            ->with(['stayRecords' => function($q) {
                $q->whereNull('move_out_date')->with('room');
            }, 'tenantAppliances.appliance'])
            ->orderBy('last_name')
            ->get()
            ->map(function($tenant) {
                $activeStay = $tenant->stayRecords->first();
                
                // Sum monthly fees for all appliances assigned to this tenant
                $applianceTotal = $tenant->tenantAppliances->sum(function($ta) {
                    return $ta->appliance->monthly_fee ?? 0;
                });

                return [
                    'tenant_id' => $tenant->tenant_id,
                    'full_name' => $tenant->first_name . ' ' . $tenant->last_name,
                    'room_price' => $activeStay->room->price_per_month ?? 0,
                    'appliance_fees' => $applianceTotal,
                    'room_number' => $activeStay->room->room_number ?? 'N/A'
                ];
            });
        
        return view('payments.create', compact('tenants'));
    }

    /**
     * Store the physical payment record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id'      => 'required|exists:tenants,tenant_id',
            'amount_paid'    => 'required|numeric|min:0.01', 
            'payment_type'   => 'required|array|min:1', 
            'payment_type.*' => 'in:Rent,Appliances,Deposit',
            'payment_date'   => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $typeString = implode(', ', $validated['payment_type']);

            Payment::create([
                'tenant_id'    => $validated['tenant_id'],
                'amount_paid'  => $validated['amount_paid'], 
                'payment_type' => $typeString, 
                'payment_date' => $validated['payment_date'],
            ]);

            DB::commit();

            return redirect()->route('payments.index')
                ->with('success', 'Payment recorded successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified payment receipt.
     */
    public function show($id)
    {
        // Find the payment and load the tenant and their current room info for the receipt
        $payment = Payment::with(['tenant.stayRecords.room'])->findOrFail($id);

        return view('payments.show', compact('payment'));
    }

    /**
     * Delete a payment record.
     */
    public function destroy($id)
    {
        try {
            $payment = Payment::findOrFail($id);
            $payment->delete();

            return redirect()->route('payments.index')
                ->with('success', 'Transaction record deleted.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting record.');
        }
    }
}