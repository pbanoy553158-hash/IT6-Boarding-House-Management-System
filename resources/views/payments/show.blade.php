@extends('layouts.app')

@section('title', 'Payment Receipt')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
    
    {{-- Navigation --}}
    <div class="mb-4 no-print flex justify-between items-center">
        <a href="{{ route('payments.index') }}" class="text-slate-400 hover:text-slate-600 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest transition-all">
            <i data-lucide="arrow-left" class="w-3 h-3"></i>
            Back to Directory
        </a>
    </div>

    {{-- THE RECEIPT CARD --}}
    <div class="bg-white rounded-[1.5rem] border border-slate-200 shadow-xl overflow-hidden relative">
        <div class="h-2 bg-[#2563eb]"></div>

        <div class="p-6 md:p-8">
            {{-- Header --}}
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tighter leading-none">RECEIPT</h1>
                    <p class="text-[#2563eb] font-bold uppercase tracking-widest text-[9px] mt-1">Percys Boarding House</p>
                </div>
                <div class="text-right">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Receipt No.</p>
                    <p class="text-sm font-black text-slate-900 leading-none">#{{ str_pad($payment->payment_id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

            @php
                $paymentDate = $payment->payment_date;
                
                // Get the stay record active during the payment
                $accurateStay = $payment->tenant->stayRecords()
                    ->where('move_in_date', '<=', $paymentDate)
                    ->where(function($query) use ($paymentDate) {
                        $query->where('move_out_date', '>=', $paymentDate)
                              ->orWhereNull('move_out_date');
                    })
                    ->first() ?? $payment->tenant->stayRecords()->latest('move_in_date')->first();

                // FIX: Pulling appliances using the correct relationship
                $tenantAppliances = $payment->tenant->appliances;
            @endphp

            {{-- Resident & Room Info --}}
            <div class="grid grid-cols-2 gap-6 mb-6 border-b border-slate-50 pb-6">
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Billed To</label>
                    <p class="text-md font-bold text-slate-800 leading-tight">{{ $payment->tenant->full_name }}</p>
                    
                    <div class="inline-flex items-center gap-1.5 mt-1 px-2 py-0.5 bg-blue-50 rounded-md border border-blue-100">
                        <i data-lucide="home" class="w-3 h-3 text-[#2563eb]"></i>
                        <span class="text-[10px] text-[#2563eb] font-black uppercase">
                            @if($accurateStay && $accurateStay->room)
                                Room {{ $accurateStay->room->room_number }}
                            @else
                                No Active Room
                            @endif
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1">Payment Date</label>
                    <p class="text-md font-bold text-slate-800 leading-tight">{{ date('F d, Y', strtotime($payment->payment_date)) }}</p>
                </div>
            </div>

            {{-- Appliance Breakdown: Uses item_name --}}
            <div class="mb-8 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-3 flex items-center gap-2">
                    <i data-lucide="plug-zap" class="w-3 h-3"></i>
                    Registered Appliances
                </label>
                <div class="space-y-2">
                    @forelse($tenantAppliances as $appliance)
                        <div class="flex justify-between items-center bg-white px-3 py-2 rounded-lg border border-slate-200 shadow-sm">
                            <div class="flex flex-col">
                                {{-- ACCURACY FIX: Changed from appliance_name to item_name --}}
                                <span class="text-[11px] font-black text-slate-800 uppercase tracking-tight">
                                    {{ $appliance->item_name ?? 'Item #' . $appliance->appliance_id }}
                                </span>
                                <span class="text-[9px] text-slate-400 font-bold uppercase">Qty: {{ $appliance->pivot->quantity }}</span>
                            </div>
                            <span class="text-xs font-black text-slate-900">
                                ₱{{ number_format($appliance->monthly_fee * $appliance->pivot->quantity, 2) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-[10px] text-slate-400 italic">No appliances recorded for this tenant.</p>
                    @endforelse
                </div>
            </div>

            {{-- Payment Detail --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2 px-1 text-[9px] font-black text-slate-400 uppercase tracking-widest">
                    <span>Charge Type</span>
                    <span>Subtotal</span>
                </div>
                <div class="flex justify-between items-center py-4 px-4 bg-white border-2 border-slate-50 rounded-2xl">
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 bg-blue-600 rounded-xl text-white shadow-lg shadow-blue-200">
                            <i data-lucide="receipt-text" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-black text-slate-800 leading-none">{{ $payment->payment_type }}</p>
                            <p class="text-[9px] text-slate-500 font-bold uppercase mt-1 tracking-tight">Status: Paid (Cash)</p>
                        </div>
                    </div>
                    <p class="text-xl font-black text-slate-900 tracking-tighter">₱{{ number_format($payment->amount_paid, 2) }}</p>
                </div>
            </div>

            {{-- Total Summary --}}
            <div class="bg-slate-900 rounded-2xl p-5 text-white flex justify-between items-center shadow-xl">
                <div>
                    <p class="text-[8px] font-black uppercase tracking-[0.2em] opacity-50">Total Settled</p>
                    <p class="text-[10px] font-bold">Grand Total</p>
                </div>
                <h2 class="text-3xl font-black tracking-tighter">₱{{ number_format($payment->amount_paid, 2) }}</h2>
            </div>

            <div class="mt-8 text-center border-t border-dashed border-slate-100 pt-6">
                <p class="text-slate-400 text-[8px] font-black uppercase tracking-widest">Official Record - Percys Boarding House</p>
            </div>
        </div>
    </div>

    {{-- Print Button --}}
    <div class="mt-6 flex justify-center no-print">
        <button onclick="window.print()" class="bg-slate-900 hover:bg-black text-white px-10 py-4 rounded-xl font-black text-xs flex items-center gap-2 transition-all active:scale-95 shadow-lg">
            <i data-lucide="printer" class="w-4 h-4"></i>
            Print Accurate Receipt
        </button>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; margin: 0; padding: 0; }
        .max-w-xl { max-w: 100% !important; width: 100% !important; margin: 0 !important; }
        .shadow-xl { box-shadow: none !important; }
        .bg-slate-900 { background-color: #0f172a !important; color: white !important; -webkit-print-color-adjust: exact; }
        .bg-[#2563eb] { background-color: #2563eb !important; -webkit-print-color-adjust: exact; }
        .bg-slate-50 { background-color: #f8fafc !important; -webkit-print-color-adjust: exact; }
        .bg-blue-50 { background-color: #eff6ff !important; -webkit-print-color-adjust: exact; }
    }
</style>
@endsection