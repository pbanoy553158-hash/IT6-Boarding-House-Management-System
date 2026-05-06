@extends('layouts.app')

@section('content')

{{-- MODAL OVERLAY --}}
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    
    {{-- MODAL CONTAINER --}}
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-slate-200 transform transition-all">
        
        {{-- MODAL HEADER --}}
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Quick check-in</h3>
                <p class="text-[11px] text-slate-500">Assign a resident to a dedicated unit and record move-in.</p>
            </div>
            <a href="{{ route('stays.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </a>
        </div>

        {{-- FORM BODY --}}
        <form action="{{ route('stays.store') }}" method="POST" class="p-6 bg-white">
            @csrf
            
            <div class="space-y-5">
                {{-- Select Resident --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Select resident</label>
                    <div class="relative">
                        <select name="tenant_id" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all appearance-none cursor-pointer">
                            <option value="" disabled selected>Choose an active tenant...</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->tenant_id }}">
                                    {{ $tenant->first_name }} {{ $tenant->last_name }}
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                    @error('tenant_id') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Select Room --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Assign room & rate</label>
                    <div class="relative">
                        <select name="room_id" required 
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all appearance-none cursor-pointer">
                            <option value="" disabled selected>Select available room...</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->room_id }}">
                                    Room {{ $room->room_number }} (₱{{ number_format($room->price_per_month, 0) }})
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                    @error('room_id') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Move-in Date --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Move-in date</label>
                    <div class="relative">
                        <input type="date" name="move_in_date" value="{{ date('Y-m-d') }}" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-[#2563eb] outline-none transition-all">
                        <i data-lucide="calendar" class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                    @error('move_in_date') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- FORM FOOTER --}}
            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('stays.index') }}"
                   class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-all">
                    Cancel
                </a>

                <button type="submit" 
                        class="bg-[#2563eb] hover:bg-blue-700 text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-md shadow-blue-500/20 transition-all active:scale-95 flex items-center gap-2">
                    Confirm assignment
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>
</div>

@endsection