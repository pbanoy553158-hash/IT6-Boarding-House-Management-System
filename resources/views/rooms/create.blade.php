@extends('layouts.app')

@section('title', 'Add New Room')

@section('content')
<div class="max-w-xl mx-auto py-8 px-4">
    {{-- Minimal Back Button --}}
    <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-slate-600 transition-colors mb-6 group">
        <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
        <span class="text-[11px] font-bold uppercase tracking-widest">Return to Directory</span>
    </a>

    <div class="bg-white w-full rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
        {{-- Modal Header --}}
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Add New Room</h3>
                <p class="text-[11px] text-slate-500">Configure unit details and monthly pricing.</p>
            </div>
            <div class="bg-blue-50 p-2 rounded-lg">
                <i data-lucide="door-open" class="w-5 h-5 text-blue-600"></i>
            </div>
        </div>

        <form action="{{ route('rooms.store') }}" method="POST" class="p-6 bg-white">
            @csrf
            
            <div class="space-y-5">
                {{-- Room Number --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Room Number</label>
                    <div class="relative">
                        <input type="text" name="room_number" required 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all placeholder:text-slate-400"
                               placeholder="e.g. 101-A" value="{{ old('room_number') }}">
                    </div>
                    @error('room_number') <p class="text-rose-500 text-[10px] mt-1 ml-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    {{-- Capacity --}}
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1">Capacity</label>
                        <div class="relative">
                            <select name="room_type" required 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all appearance-none cursor-pointer">
                                <option value="" disabled {{ old('room_type') ? '' : 'selected' }}>Select capacity...</option>
                                <option value="Single">Single (1 person)</option>
                                <option value="Double">Double (2 persons)</option>
                                <option value="Quad">Quad (4 persons)</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    {{-- Capacity Status --}}
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1">Occupancy Status</label>
                        <div class="relative">
                            <select name="status" required 
                                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all appearance-none cursor-pointer">
                                <option value="Available">Available</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                {{-- Amount --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Monthly Rental (PHP)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-sm">₱</span>
                        <input type="number" name="price_per_month" step="0.01" required placeholder="0.00" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-4 py-2.5 text-sm text-slate-800 font-bold focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all">
                    </div>
                </div>
            </div>

            {{-- Footer Action Buttons --}}
            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('rooms.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-xl transition-all">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-md shadow-blue-500/20 transition-all active:scale-95 flex items-center gap-2">
                    Register Room
                    <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection