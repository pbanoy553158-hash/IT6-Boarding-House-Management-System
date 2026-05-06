@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Edit Appliance</h2>
            <p class="text-slate-400 text-sm font-medium">Updating Item ID: #{{ $appliance->appliance_id }}</p>
        </div>
        <a href="{{ route('appliances.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">Go Back</a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-2xl shadow-slate-200/50 overflow-hidden">
        <form action="{{ route('appliances.update', $appliance->appliance_id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Appliance Name</label>
                <input type="text" name="item_name" value="{{ $appliance->item_name }}" required 
                       class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 outline-none focus:border-blue-500 focus:bg-white transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Monthly Fee (₱)</label>
                <div class="relative">
                    <span class="absolute left-5 top-1/2 -translate-y-1/2 font-bold text-slate-400">₱</span>
                    <input type="number" name="monthly_fee" step="0.01" value="{{ $appliance->monthly_fee }}" required 
                           class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl pl-10 pr-5 py-4 text-sm font-bold text-blue-600 outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
            </div>

            <div class="flex gap-4 mt-4">
                <button type="submit" class="flex-1 bg-slate-900 hover:bg-black text-white font-bold py-4 rounded-2xl shadow-lg transition-all active:scale-[0.98]">
                    Update Details
                </button>
            </div>
        </form>
    </div>
</div>
@endsection