@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- header --}}
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8 px-4 sm:px-6 lg:px-8 pt-4">
    <div>
        <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Management Overview</h2>
        <p class="text-slate-500 text-sm font-medium mt-1">Real-time statistics for Percy's Boarding House</p>
    </div>
    
    <div class="flex items-center gap-3">
        {{-- FIXED: Changed route from stays.create to stays.index --}}
        <a href="{{ route('stays.index') }}" 
           class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-[11px] font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap tracking-wide">
            <i data-lucide="key" class="w-3.5 h-3.5"></i>
            Quick check-in
        </a>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10 px-4 sm:px-6 lg:px-8">
    {{-- Gross Revenue --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col justify-between group hover:border-emerald-200 transition-all">
        <div class="flex justify-between items-start mb-4">
            <div class="bg-emerald-50 p-3 rounded-2xl text-emerald-600 transition-colors group-hover:bg-emerald-500 group-hover:text-white">
                <i data-lucide="banknote" class="w-6 h-6"></i>
            </div>
            <span class="text-[9px] text-emerald-500 font-black uppercase tracking-widest bg-emerald-50 px-2.5 py-1 rounded-lg">TOTAL</span>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest">Gross Revenue</p>
            <h3 class="text-2xl font-black text-slate-800 mt-1 tracking-tight">₱{{ number_format($totalRevenue, 0) }}</h3>
        </div>
    </div>

    {{-- Appliance Revenue --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col justify-between group hover:border-amber-200 transition-all">
        <div class="flex justify-between items-start mb-4">
            <div class="bg-amber-50 p-3 rounded-2xl text-amber-600 transition-colors group-hover:bg-amber-500 group-hover:text-white">
                <i data-lucide="plug" class="w-6 h-6"></i>
            </div>
            <span class="text-[9px] text-amber-500 font-black uppercase tracking-widest bg-amber-50 px-2.5 py-1 rounded-lg">EXTRA</span>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest">Appliance Fees</p>
            <h3 class="text-2xl font-black text-slate-800 mt-1 tracking-tight">₱{{ number_format($applianceRevenue, 0) }}</h3>
        </div>
    </div>

    {{-- Active Tenants --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col justify-between group hover:border-blue-200 transition-all">
        <div class="flex justify-between items-start mb-4">
            <div class="bg-blue-50 p-3 rounded-2xl text-[#2563eb] transition-colors group-hover:bg-[#2563eb] group-hover:text-white">
                <i data-lucide="user-check" class="w-6 h-6"></i>
            </div>
            <span class="text-[9px] text-[#2563eb] font-black uppercase tracking-widest bg-blue-50 px-2.5 py-1 rounded-lg">{{ $occupancyRate }}%</span>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest">Active Tenants</p>
            <h3 class="text-2xl font-black text-slate-800 mt-1 tracking-tight">{{ $totalTenants }}</h3>
        </div>
    </div>

    {{-- Unpaid Balance --}}
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col justify-between group hover:border-rose-200 transition-all">
        <div class="flex justify-between items-start mb-4">
            <div class="bg-rose-50 p-3 rounded-2xl text-rose-600 transition-colors group-hover:bg-rose-500 group-hover:text-white">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <span class="text-[9px] text-rose-500 font-black uppercase tracking-widest bg-rose-50 px-2.5 py-1 rounded-lg">ALERT</span>
        </div>
        <div>
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest">Unpaid</p>
            <h3 class="text-2xl font-black text-rose-500 mt-1 tracking-tight">{{ $unpaidCount }}</h3>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 sm:px-6 lg:px-8 pb-10">
    {{-- UNPAID TENANTS LIST --}}
    <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800 text-lg tracking-tight uppercase">Pending Collections</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Outstanding balances this month</p>
            </div>
            <span class="text-[9px] bg-rose-50 px-3 py-1.5 rounded-lg font-black text-rose-500 uppercase tracking-widest border border-rose-100">Action Required</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                        <th class="px-8 py-4">Tenant Name</th>
                        <th class="px-8 py-4">Unit</th>
                        <th class="px-8 py-4">Expected Amount</th>
                        <th class="px-8 py-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($unpaidTenantsList as $unpaid)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center group-hover:bg-[#2563eb] group-hover:text-white transition-all">
                                    <i data-lucide="user" class="w-3.5 h-3.5"></i>
                                </div>
                                <span class="font-bold text-slate-700 text-sm tracking-tight">{{ $unpaid->first_name }} {{ $unpaid->last_name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-500 rounded-lg border border-slate-200">
                                <i data-lucide="home" class="w-3 h-3"></i>
                                <span class="text-[10px] font-black uppercase">Room {{ $unpaid->room_number }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 font-black text-slate-900 text-sm">₱{{ number_format($unpaid->price_per_month, 2) }}</td>
                        <td class="px-8 py-5 text-right">
                            <span class="text-[8px] font-black uppercase tracking-tighter px-2.5 py-1 rounded-md bg-rose-500 text-white shadow-sm shadow-rose-500/10">
                                {{ $unpaid->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center">
                                    <i data-lucide="check-circle" class="w-6 h-6 text-emerald-500"></i>
                                </div>
                                <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">All accounts are settled!</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- SIDEBAR: ROOM SUMMARY --}}
    <div class="space-y-6">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 p-8">
            <h3 class="font-bold text-slate-800 text-lg mb-6 tracking-tight uppercase">Inventory Summary</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-blue-50/50 rounded-2xl border border-blue-100 group hover:bg-white transition-all cursor-default">
                    <div class="flex items-center gap-4">
                        <div class="bg-[#2563eb] p-2.5 rounded-xl text-white shadow-lg shadow-blue-500/20"><i data-lucide="home" class="w-4 h-4"></i></div>
                        <span class="font-bold text-slate-700 text-xs uppercase tracking-wider">Available Rooms</span>
                    </div>
                    <span class="text-[#2563eb] font-black text-xl">{{ $availableRoomsCount }}</span>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-emerald-50/50 rounded-2xl border border-emerald-100 group hover:bg-white transition-all cursor-default">
                    <div class="flex items-center gap-4">
                        <div class="bg-emerald-500 p-2.5 rounded-xl text-white shadow-lg shadow-emerald-500/20"><i data-lucide="zap" class="w-4 h-4"></i></div>
                        <span class="font-bold text-slate-700 text-xs uppercase tracking-wider">Appliances</span>
                    </div>
                    <span class="text-emerald-600 font-black text-[9px] uppercase tracking-widest bg-emerald-100 px-2 py-1 rounded-md">ACTIVE</span>
                </div>
            </div>

            <a href="{{ route('payments.index') }}" 
               class="block w-full text-center mt-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-[0.98]">
                Process New Payment
            </a>
        </div>
    </div>
</div>
@endsection