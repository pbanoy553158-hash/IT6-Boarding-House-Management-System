@extends('layouts.app')

@section('title', 'Record Physical Payment')

@section('content')
<div class="max-w-xl mx-auto py-8 px-4">
    {{-- Back Link --}}
    <a href="{{ route('payments.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors mb-6 group">
        <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
        <span class="text-[11px] font-bold tracking-widest">Return to history</span>
    </a>

    <div class="bg-white w-full rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
        {{-- Header --}}
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Record cash payment</h3>
                <p class="text-[11px] text-slate-500 font-medium">Log manual cash collection into the system.</p>
            </div>
            <div class="bg-emerald-50 p-2.5 rounded-xl">
                <i data-lucide="banknote" class="w-5 h-5 text-emerald-600"></i>
            </div>
        </div>

        <form action="{{ route('payments.store') }}" method="POST" class="p-6 bg-white">
            @csrf
            
            <div class="space-y-6">
                @if ($errors->any())
                    <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-100" role="alert">
                        <ul class="list-disc pl-5 font-bold">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tenant Selection --}}
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-400 ml-1 tracking-wider">Payer (Tenant)</label>
                    <div class="relative">
                        <select name="tenant_id" id="tenant_select" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-[#2563eb] outline-none transition-all appearance-none cursor-pointer">
                            <option value="" disabled selected>Select tenant...</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant['tenant_id'] }}" 
                                        data-room="{{ $tenant['room_price'] }}" 
                                        data-appliances="{{ $tenant['appliance_fees'] }}">
                                    {{ $tenant['full_name'] }} (Room {{ $tenant['room_number'] }})
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                {{-- Category Selection --}}
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 ml-1 tracking-wider">Payment type</label>
                    <div class="grid grid-cols-3 gap-3">
                        {{-- Rent - Checked by default --}}
                        <label class="cursor-pointer group">
                            <input type="checkbox" name="payment_type[]" value="Rent" class="payment-type-checkbox hidden peer" checked>
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-slate-100 bg-slate-50 text-slate-400 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-600 transition-all group-hover:bg-slate-100 h-full shadow-sm">
                                <i data-lucide="home" class="w-5 h-5 mb-1.5"></i>
                                <span class="text-[10px] font-black">Rent</span>
                            </div>
                        </label>

                        {{-- Appliances - Checked by default to include in auto-calculation --}}
                        <label class="cursor-pointer group">
                            <input type="checkbox" name="payment_type[]" value="Appliances" class="payment-type-checkbox hidden peer" checked>
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-slate-100 bg-slate-50 text-slate-400 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600 transition-all group-hover:bg-slate-100 h-full shadow-sm">
                                <i data-lucide="plug" class="w-5 h-5 mb-1.5"></i>
                                <span class="text-[10px] font-black">Appliances</span>
                            </div>
                        </label>

                        {{-- Deposit --}}
                        <label class="cursor-pointer group">
                            <input type="checkbox" name="payment_type[]" value="Deposit" class="payment-type-checkbox hidden peer">
                            <div class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-slate-100 bg-slate-50 text-slate-400 peer-checked:border-slate-900 peer-checked:bg-slate-900 peer-checked:text-white transition-all group-hover:bg-slate-100 h-full shadow-sm">
                                <i data-lucide="shield-check" class="w-5 h-5 mb-1.5"></i>
                                <span class="text-[10px] font-black">Deposit</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Date --}}
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 ml-1 tracking-wider">Payment date</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-[#2563eb] outline-none transition-all">
                    </div>

                    {{-- Amount --}}
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-slate-400 ml-1 tracking-wider flex justify-between">
                            Amount paid
                            <span class="text-emerald-500 tracking-normal font-bold">Auto-calculated</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-400 text-sm">₱</span>
                            <input type="number" name="amount_paid" id="amount_input" step="0.01" required placeholder="0.00" 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-4 py-3 text-lg text-slate-800 font-black focus:ring-4 focus:ring-blue-500/10 focus:border-[#2563eb] outline-none transition-all">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('payments.index') }}" class="px-5 py-2.5 text-[10px] font-black text-slate-400 hover:text-slate-600 transition-all">Cancel</a>
                <button type="submit" class="bg-[#2563eb] hover:bg-blue-700 text-white text-[11px] px-8 py-3 rounded-xl font-black shadow-xl shadow-blue-500/20 transition-all active:scale-95 flex items-center gap-2">
                    Confirm collection
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tenantSelect = document.getElementById('tenant_select');
        const amountInput = document.getElementById('amount_input');
        const checkboxes = document.querySelectorAll('.payment-type-checkbox');

        function calculateTotal() {
            const selectedOption = tenantSelect.options[tenantSelect.selectedIndex];
            
            if (!selectedOption || selectedOption.value === "") {
                amountInput.value = "";
                return;
            }

            // Extract data from attributes
            const roomPrice = parseFloat(selectedOption.getAttribute('data-room')) || 0;
            const applianceFees = parseFloat(selectedOption.getAttribute('data-appliances')) || 0;

            let total = 0;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    if (cb.value === 'Rent') total += roomPrice;
                    if (cb.value === 'Appliances') total += applianceFees;
                    if (cb.value === 'Deposit') total += roomPrice; // Assuming Deposit = 1 month rent
                }
            });

            // Update Input
            amountInput.value = total.toFixed(2);
            
            // Animation for "Pop Up" effect
            amountInput.classList.add('bg-blue-50', 'text-blue-600', 'ring-2', 'ring-blue-400');
            setTimeout(() => {
                amountInput.classList.remove('bg-blue-50', 'text-blue-600', 'ring-2', 'ring-blue-400');
            }, 400);
        }

        tenantSelect.addEventListener('change', calculateTotal);
        checkboxes.forEach(cb => {
            cb.addEventListener('change', calculateTotal);
        });
    });
</script>
@endsection