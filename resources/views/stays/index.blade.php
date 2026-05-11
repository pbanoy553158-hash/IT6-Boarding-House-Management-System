@extends('layouts.app')

@section('title', 'Stay Records')

@section('content')

{{-- Alert Messages --}}
<div class="px-8 mt-4">
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-bold animate-in fade-in slide-in-from-top-4 duration-300">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm font-bold animate-in fade-in slide-in-from-top-4 duration-300">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif
</div>

{{-- Header Section --}}
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Stay Records</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">
        Historical and current room assignments for all tenants
    </p>
</div>

{{-- Actions Section --}}
<div class="flex flex-col md:flex-row justify-end items-center gap-3 mb-6 px-4 sm:px-6 lg:px-8 mt-4">
    
    {{-- Status Filter Dropdown --}}
    <div class="relative w-full md:w-56">
        <select onchange="location = this.value;" 
                class="w-full pl-4 pr-10 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold outline-none appearance-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm cursor-pointer">
            <option value="{{ route('stays.index') }}" {{ !request('status') ? 'selected' : '' }}>All Records</option>
            <option value="{{ route('stays.index', ['status' => 'active']) }}" {{ request('status') === 'active' ? 'selected' : '' }}>Current Residents (Active)</option>
            <option value="{{ route('stays.index', ['status' => 'inactive']) }}" {{ request('status') === 'inactive' ? 'selected' : '' }}>Past Residents (Moved Out)</option>
        </select>
        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
    </div>

    {{-- Compact Search Bar --}}
    <div class="relative w-full max-w-xs group">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-[#2563eb] transition-colors"></i>
        <input type="text" 
               id="staySearch" 
               placeholder="Search by resident or room..." 
               class="w-full pl-11 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm">
    </div>

    {{-- Quick Check-in Button --}}
    <button onclick="toggleModal('assignStayModal')"
            class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap h-[38px]">
        <i data-lucide="key" class="w-4 h-4"></i>
        Quick Check-in
    </button>
</div>

{{-- Table Section --}}
<div class="px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse" id="stayTable">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="px-8 py-4">Tenant Info</th>
                    <th class="px-6 py-4">Room</th>
                    <th class="px-6 py-4">Move-in Date</th>
                    <th class="px-6 py-4">Move-out Date</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-50">
            @forelse($stays as $stay)
                <tr class="stay-row hover:bg-blue-50/30 transition-colors group" 
                    data-search="{{ strtolower(($stay->tenant->first_name ?? '') . ' ' . ($stay->tenant->last_name ?? '') . ' room ' . ($stay->room->room_number ?? '')) }}">
                    
                    <td class="px-8 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl {{ ($stay->tenant->is_active ?? false) ? 'bg-[#2563eb]' : 'bg-slate-400' }} text-white flex items-center justify-center shadow-md flex-shrink-0">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-sm leading-tight truncate">
                                    {{ $stay->tenant->first_name ?? '' }} {{ $stay->tenant->last_name ?? '' }}
                                    @if(!($stay->tenant->is_active ?? true))
                                        <span class="ml-1 text-[8px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded uppercase font-black">Moved Out</span>
                                    @endif
                                </p>
                                <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter">
                                    REF-{{ str_pad($stay->stay_id, 5, '0', STR_PAD_LEFT) }}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-3">
                        <div class="inline-flex items-center gap-2 px-2.5 py-1 bg-blue-50 text-[#2563eb] rounded-lg border border-blue-100">
                            <i data-lucide="door-open" class="w-3 h-3"></i>
                            <span class="text-[10px] font-black uppercase">Room {{ $stay->room->room_number ?? 'n/a' }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-3">
                        <div class="text-[11px] font-bold text-slate-700 flex items-center gap-1.5">
                            <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                            {{ \Carbon\Carbon::parse($stay->move_in_date)->format('M d, Y') }}
                        </div>
                    </td>

                    <td class="px-6 py-3">
                        @if($stay->move_out_date)
                            <div class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                <i data-lucide="calendar-x" class="w-3.5 h-3.5 text-slate-400"></i>
                                {{ \Carbon\Carbon::parse($stay->move_out_date)->format('M d, Y') }}
                            </div>
                        @else
                            <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-500 border border-blue-100 uppercase tracking-tight">Active Stay</span>
                        @endif
                    </td>

                    <td class="px-8 py-3 text-right">
                        <div class="flex justify-end items-center gap-1">
                            <button onclick="openEditStayModal({{ json_encode($stay->load('tenant')) }})" 
                                    class="p-2 text-slate-400 hover:text-[#2563eb] hover:bg-blue-50 rounded-lg transition-all active:scale-95" title="Edit Record">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>

                            @if(is_null($stay->move_out_date))
                                {{-- THE FIX: Changed to POST with @method('PATCH') --}}
                                <form action="{{ route('stays.checkout', $stay->stay_id) }}" method="POST" onsubmit="return confirm('Process check-out for this resident?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-all active:scale-95" title="Check-out">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('stays.destroy', $stay->stay_id) }}" method="POST" onsubmit="return confirm('Permanently delete this record?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all active:scale-95" title="Delete Record">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr id="noResultsRow">
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center justify-center gap-2">
                            <i data-lucide="database" class="w-8 h-8 text-slate-200"></i>
                            <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">No stay records found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: Quick Check-in --}}
<div id="assignStayModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-200">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Quick check-in</h3>
                <p class="text-[11px] text-slate-500 uppercase font-black tracking-widest">New Stay Entry</p>
            </div>
            <button onclick="toggleModal('assignStayModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form action="{{ route('stays.store') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase">Select tenant</label>
                    <select name="tenant_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 outline-none font-medium">
                        <option value="" disabled selected>Choose an active tenant...</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->tenant_id }}">{{ $tenant->first_name }} {{ $tenant->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase">Assign room</label>
                    <select name="room_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 outline-none font-medium">
                        <option value="" disabled selected>Select a room...</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->room_id }}" {{ $room->active_tenants_count >= $room->capacity ? 'disabled' : '' }}>
                                Room {{ $room->room_number }} 
                                {{ $room->active_tenants_count >= $room->capacity ? '[ FULL ]' : '(₱' . number_format($room->price_per_month, 0) . ')' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase">Move-in date</label>
                    <input type="date" name="move_in_date" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 outline-none font-medium">
                </div>
            </div>
            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <button type="button" onclick="toggleModal('assignStayModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all active:scale-95">Confirm Assignment</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: Update Assignment --}}
<div id="editStayModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-200">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Update Assignment</h3>
                <p id="editTenantName" class="text-[10px] text-[#2563eb] font-bold uppercase tracking-wider"></p>
            </div>
            <button onclick="toggleModal('editStayModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form id="editStayForm" method="POST" class="p-6">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase">Assign room</label>
                    <select name="room_id" id="edit_room_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 outline-none font-medium">
                        @foreach($rooms as $room)
                            <option value="{{ $room->room_id }}">
                                Room {{ $room->room_number }} 
                                {{ $room->active_tenants_count >= $room->capacity ? '[ FULL ]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase">Move-in date</label>
                        <input type="date" name="move_in_date" id="edit_move_in" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 outline-none font-medium">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1 uppercase">Move-out date</label>
                        <input type="date" name="move_out_date" id="edit_move_out" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500/20 outline-none font-medium">
                    </div>
                </div>
                <p class="text-[9px] text-slate-400 italic font-medium">* Setting a Move-out date will automatically deactivate the tenant's profile.</p>
            </div>
            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <button type="button" onclick="toggleModal('editStayModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-lg hover:bg-blue-700 transition-all active:scale-95">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        const isHidden = modal.classList.contains('hidden');
        modal.classList.toggle('hidden', !isHidden);
        modal.classList.toggle('flex', isHidden);
        document.body.style.overflow = isHidden ? 'hidden' : 'auto';
    }

    function openEditStayModal(stay) {
        const form = document.getElementById('editStayForm');
        form.action = `/stays/${stay.stay_id}`;
        
        const firstName = stay.tenant.first_name || '';
        const lastName = stay.tenant.last_name || '';
        document.getElementById('editTenantName').textContent = `${firstName} ${lastName}`;
        
        document.getElementById('edit_room_id').value = stay.room_id;
        document.getElementById('edit_move_in').value = stay.move_in_date;
        document.getElementById('edit_move_out').value = stay.move_out_date || '';

        toggleModal('editStayModal');
    }

    document.getElementById('staySearch').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.stay-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const searchData = row.getAttribute('data-search');
            if (searchData.includes(term)) {
                row.style.display = 'table-row';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const noResults = document.getElementById('noResultsRow');
        if (noResults) noResults.style.display = (visibleCount === 0) ? 'table-row' : 'none';
    });

    // Close modals on background click
    window.onclick = function(event) {
        const addModal = document.getElementById('assignStayModal');
        const editModal = document.getElementById('editStayModal');
        if (event.target == addModal) toggleModal('assignStayModal');
        if (event.target == editModal) toggleModal('editStayModal');
    }
</script>

@endsection