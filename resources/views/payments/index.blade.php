@extends('layouts.app')

@section('title', 'Payments Management')

@section('content')

{{-- 1. HEADER SECTION --}}
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6 px-4 sm:px-6 lg:px-8 pt-4">
    <div>
        <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Payments</h2>
        <p class="text-slate-500 text-sm font-medium mt-1">
            {{ $payments->total() }} financial records in directory
        </p>
    </div>

    <a href="{{ route('payments.create') }}" 
       class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Record Payment
    </a>
</div>

{{-- 2. DYNAMIC STATS CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 px-4 sm:px-6 lg:px-8">
    <div class="bg-[#00ba6f] p-5 rounded-[1.5rem] text-white shadow-xl flex justify-between items-center group">
        <div>
            <p class="text-[10px] font-bold uppercase opacity-80 mb-0.5">total revenue</p>
            <h3 class="text-2xl font-black tracking-tighter">₱{{ number_format($totalRevenue, 2) }}</h3>
        </div>
        <div class="bg-white/20 p-2.5 rounded-xl group-hover:scale-110 transition-transform">
            <i data-lucide="banknote" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="bg-[#2563eb] p-5 rounded-[1.5rem] text-white shadow-xl flex justify-between items-center group">
        <div>
            <p class="text-[10px] font-bold uppercase opacity-80 mb-0.5">transactions</p>
            <h3 class="text-2xl font-black tracking-tighter">{{ $payments->total() }}</h3>
        </div>
        <div class="bg-white/20 p-2.5 rounded-xl group-hover:scale-110 transition-transform">
            <i data-lucide="receipt" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="bg-[#a855f7] p-5 rounded-[1.5rem] text-white shadow-xl flex justify-between items-center group">
        <div>
            <p class="text-[10px] font-bold uppercase opacity-80 mb-0.5">rent payments</p>
            <h3 class="text-2xl font-black tracking-tighter">{{ $rentCount }}</h3>
        </div>
        <div class="bg-white/20 p-2.5 rounded-xl group-hover:scale-110 transition-transform">
            <i data-lucide="home" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="bg-slate-900 p-5 rounded-[1.5rem] text-white shadow-xl flex justify-between items-center group">
        <div>
            <p class="text-[10px] font-bold uppercase opacity-80 mb-0.5">deposits</p>
            <h3 class="text-2xl font-black tracking-tighter">{{ $depositCount }}</h3>
        </div>
        <div class="bg-white/10 p-2.5 rounded-xl group-hover:scale-110 transition-transform">
            <i data-lucide="shield-check" class="w-5 h-5"></i>
        </div>
    </div>
</div>

{{-- 3. SEARCH & FILTER --}}
<div class="flex flex-col md:flex-row gap-3 mb-6 px-4 sm:px-6 lg:px-8">
    <form action="{{ route('payments.index') }}" method="GET" class="relative flex-1">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
        <input type="text" name="search" value="{{ request('search') }}" 
               placeholder="search resident name..."
               class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-[#2563eb] transition shadow-sm">
    </form>

    <div class="flex bg-slate-100 p-1 rounded-xl border border-slate-200 w-fit">
        <a href="{{ route('payments.index') }}" 
           class="px-4 py-1.5 {{ !request('type') ? 'bg-white text-[#2563eb] shadow-sm' : 'text-slate-500' }} rounded-lg font-bold text-[10px] uppercase tracking-wider transition">All</a>
        <a href="{{ route('payments.index', ['type' => 'Rent']) }}" 
           class="px-4 py-1.5 {{ request('type') == 'Rent' ? 'bg-white text-[#2563eb] shadow-sm' : 'text-slate-500' }} rounded-lg font-bold text-[10px] uppercase tracking-wider transition">Rent</a>
    </div>
</div>

{{-- 4. TABLE SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 mb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="px-8 py-4">Resident</th>
                    <th class="px-6 py-4 text-center">Payment Categories</th>
                    <th class="px-6 py-4 text-right">Amount Collected</th>
                    <th class="px-6 py-4 text-center">Method</th> {{-- Updated Label --}}
                    <th class="px-6 py-4 text-center">Date</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-50">
            @forelse($payments as $payment)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-8 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-800 tracking-tight">
                                {{ $payment->tenant->full_name }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-medium">Room {{ $payment->tenant->room_number }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex flex-wrap justify-center gap-1">
                            @foreach(explode(', ', $payment->payment_type) as $type)
                            <span class="px-2.5 py-1 rounded-md text-[8px] font-black uppercase border 
                                {{ $type == 'Rent' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 
                                   ($type == 'Deposit' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-purple-50 text-purple-600 border-purple-100') }}">
                                {{ $type }}
                            </span>
                            @endforeach
                        </div>
                    </td>

                    <td class="px-6 py-4 text-right">
                        <span class="text-sm font-black text-slate-900 tracking-tighter">
                            ₱{{ number_format($payment->amount_paid, 2) }}
                        </span>
                    </td>

                    {{-- Method Column --}}
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-slate-100 text-slate-600 text-[9px] font-black uppercase tracking-tighter">
                            <i data-lucide="banknote" class="w-3 h-3"></i>
                            Cash
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <div class="text-[11px] font-bold text-slate-500 inline-flex items-center gap-1.5">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-300"></i>
                            {{ date('M d, Y', strtotime($payment->payment_date)) }}
                        </div>
                    </td>

                    <td class="px-8 py-4 text-right">
                        <div class="flex items-center justify-end gap-1">
                            {{-- View Receipt Button --}}
                            <a href="{{ route('payments.show', $payment->payment_id) }}" class="p-2 text-slate-300 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="View Receipt">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>

                            {{-- Delete Button --}}
                            <form action="{{ route('payments.destroy', $payment->payment_id) }}" method="POST" 
                                  onsubmit="return confirm('Delete transaction record?');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-300 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Delete Record">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center">
                                <i data-lucide="database" class="w-6 h-6 text-slate-300"></i>
                            </div>
                            <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">no cash records found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 5. PAGINATION --}}
<div class="mt-8 mb-12 flex justify-center px-4">
    {{ $payments->appends(request()->query())->links() }}
</div>

@endsection