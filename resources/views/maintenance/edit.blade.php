@extends('layouts.app')

@section('title', 'Edit Maintenance Ticket')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumb/Back Link --}}
    <a href="{{ route('maintenance.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#2563eb] text-xs font-bold uppercase tracking-widest mb-6 transition-colors group">
        <i data-lucide="arrow-left" class="w-4 h-4 transition-transform group-hover:-translate-x-1"></i>
        Back to Tickets
    </a>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        {{-- Header --}}
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#2563eb] flex items-center justify-center">
                    <i data-lucide="wrench" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Edit Maintenance Ticket</h2>
                    <p class="text-slate-500 text-xs font-medium mt-0.5">Updating record #{{ $request->request_id }}</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('maintenance.update', $request->request_id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Resident Selection --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Resident</label>
                    <select name="tenant_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-[#2563eb] font-medium transition-all">
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->tenant_id }}" {{ $request->tenant_id == $tenant->tenant_id ? 'selected' : '' }}>
                                {{ $tenant->first_name }} {{ $tenant->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Room Selection --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Room Number</label>
                    <select name="room_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-[#2563eb] font-medium transition-all">
                        @foreach($rooms as $room)
                            <option value="{{ $room->room_id }}" {{ $request->room_id == $room->room_id ? 'selected' : '' }}>
                                Room {{ $room->room_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Status --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Ticket Status</label>
                    <select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-[#2563eb] font-bold transition-all">
                        <option value="Pending" {{ $request->status == 'Pending' ? 'selected' : '' }} class="text-amber-600">Pending</option>
                        <option value="In Progress" {{ $request->status == 'In Progress' ? 'selected' : '' }} class="text-blue-600">In Progress</option>
                        <option value="Completed" {{ $request->status == 'Completed' ? 'selected' : '' }} class="text-emerald-600">Completed</option>
                    </select>
                </div>

                {{-- Date --}}
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Request Date</label>
                    <input type="date" name="request_date" required value="{{ date('Y-m-d', strtotime($request->request_date)) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-blue-500/10 focus:border-[#2563eb] outline-none transition-all">
                </div>
            </div>

            {{-- Description --}}
            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 ml-1">Issue Details</label>
                <textarea name="description" rows="5" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-[#2563eb] font-medium leading-relaxed transition-all">{{ $request->description }}</textarea>
            </div>

            {{-- Footer Actions --}}
            <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-100">
                <a href="{{ route('maintenance.index') }}" class="px-6 py-3 text-sm font-bold text-slate-400 hover:text-slate-600 transition-all">
                    Cancel
                </a>
                <button type="submit" class="bg-[#2563eb] hover:bg-blue-700 text-white text-sm px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Initialize icons if not handled by layout
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection