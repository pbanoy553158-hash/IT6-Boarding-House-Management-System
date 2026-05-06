@extends('layouts.app')

@section('title', 'Maintenance Management')

@section('content')

{{-- HEADER SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Maintenance Management</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">
        Viewing <span id="activeTicketCount" class="font-bold text-slate-700">{{ $requests->count() }}</span> active service tickets
    </p>
</div>

{{-- ACTIONS SECTION --}}
<div class="flex justify-end gap-3 mb-6 px-4 sm:px-6 lg:px-8 mt-4">
    <div class="relative w-full max-w-xs group">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-[#2563eb] transition-colors"></i>
        <input type="text" 
               id="maintenanceSearch" 
               placeholder="Search by tenant, room, or issue..." 
               class="w-full pl-11 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm">
    </div>

    <button onclick="toggleModal('addRequestModal')"
            class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap h-[38px]">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Create Request
    </button>
</div>

{{-- TABLE SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse" id="maintenanceTable">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="px-8 py-4">Tenant</th>
                    <th class="px-6 py-4">Room</th>
                    <th class="px-6 py-4">Description</th>
                    <th class="px-6 py-4">Request Date</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-50">
            @forelse($requests as $request)
                <tr class="maintenance-row hover:bg-blue-50/30 transition-colors group" 
                    data-search="{{ strtolower(($request->tenant->full_name ?? '') . ' ' . ($request->room->room_number ?? '') . ' ' . $request->description) }}">
                    
                    <td class="px-8 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <p class="font-bold text-slate-800 text-sm truncate">
                                {{ $request->tenant->full_name ?? 'N/A' }}
                            </p>
                        </div>
                    </td>

                    <td class="px-6 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-[#2563eb] uppercase tracking-wide border border-blue-100">
                            Room {{ $request->room->room_number ?? 'N/A' }}
                        </span>
                    </td>

                    <td class="px-6 py-3">
                        <div class="flex items-start gap-2 max-w-sm xl:max-w-xl">
                            <div class="w-1.5 h-1.5 rounded-full bg-blue-500 mt-1.5 flex-shrink-0 shadow-[0_0_8px_rgba(37,99,235,0.4)]"></div>
                            <span class="text-[11px] font-bold text-slate-700 italic whitespace-normal line-clamp-3">
                                {{-- Added a trim/empty check here to debug missing descriptions --}}
                                "{{ !empty(trim($request->description)) ? $request->description : 'No description provided' }}"
                            </span>
                        </div>
                    </td>

                    <td class="px-6 py-3">
                        <span class="text-xs font-black text-slate-500 italic">
                            {{ date('M d, Y', strtotime($request->request_date)) }}
                        </span>
                    </td>

                    <td class="px-6 py-3 text-center">
                        <span class="px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest border 
                            {{ $request->status == 'Completed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 
                               ($request->status == 'In Progress' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-amber-50 text-amber-600 border-amber-100') }}">
                            {{ $request->status }}
                        </span>
                    </td>

                    <td class="px-8 py-3 text-right">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" 
                                    onclick="openEditModal({{ json_encode($request) }})"
                                    class="p-2 bg-transparent text-slate-400 hover:text-[#2563eb] transition-all active:scale-95">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>

                            <form action="{{ route('maintenance.destroy', $request->request_id) }}" method="POST" onsubmit="return confirm('Remove this ticket?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-transparent text-slate-400 hover:text-rose-500 transition-all active:scale-95">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr id="noResultsRow">
                    <td colspan="6" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center">
                                <i data-lucide="folder-open" class="w-6 h-6 text-slate-300"></i>
                            </div>
                            <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">no maintenance records found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: CREATE REQUEST --}}
<div id="addRequestModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl flex flex-col overflow-hidden border-none">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Create Request</h3>
                <p class="text-[11px] text-slate-500 uppercase font-black tracking-widest">New Service Entry</p>
            </div>
            <button onclick="toggleModal('addRequestModal')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('maintenance.store') }}" method="POST" class="flex flex-col">
            @csrf
            <div class="p-6 space-y-5 overflow-y-auto max-h-[65vh] custom-scrollbar">
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Tenant name</label>
                    <select name="tenant_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-500/20 font-medium appearance-none">
                        <option value="" disabled selected>Select tenant...</option>
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->tenant_id }}">{{ $tenant->first_name }} {{ $tenant->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1">Room number</label>
                        <select name="room_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none appearance-none">
                            <option value="" disabled selected>Select room...</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->room_id }}">Room {{ $room->room_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1">Request date</label>
                        <input type="date" name="request_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium">
                    </div>
                </div>

                <input type="hidden" name="status" value="Pending">

                <div class="space-y-3">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Quick issue tags</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($maintenanceChoices as $choice)
                        <label class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:border-[#2563eb]/40 transition-all group has-[:checked]:bg-blue-50/50 has-[:checked]:border-[#2563eb]">
                            <input type="checkbox" value="{{ $choice }}" class="create-checkbox w-4 h-4 rounded border-slate-300 text-[#2563eb]">
                            <span class="text-[11px] font-bold text-slate-700">{{ $choice }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Description details</label>
                    <textarea name="description" id="create_description_box" rows="3" required placeholder="Add specific details here..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 outline-none focus:ring-2 focus:ring-blue-500/20 font-medium"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 p-6 bg-slate-50">
                <button type="button" onclick="toggleModal('addRequestModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-xl">Cancel</button>
                <button type="submit" class="bg-[#2563eb] hover:bg-blue-700 text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">File Request</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: EDIT REQUEST --}}
<div id="editRequestModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl flex flex-col overflow-hidden border-none">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg tracking-tight">Edit Request</h3>
                <p class="text-[11px] text-slate-500 uppercase font-black tracking-widest">Update Ticket Info</p>
            </div>
            <button onclick="toggleModal('editRequestModal')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="editForm" method="POST" class="flex flex-col">
            @csrf
            @method('PUT')
            <div class="p-6 space-y-5 overflow-y-auto max-h-[65vh] custom-scrollbar">
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Tenant name</label>
                    <select name="tenant_id" id="edit_tenant_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium appearance-none">
                        @foreach($tenants as $tenant)
                            <option value="{{ $tenant->tenant_id }}">{{ $tenant->first_name }} {{ $tenant->last_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1">Room number</label>
                        <select name="room_id" id="edit_room_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium appearance-none">
                            @foreach($rooms as $room)
                                <option value="{{ $room->room_id }}">Room {{ $room->room_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-slate-500 ml-1">Status</label>
                        <select name="status" id="edit_status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-bold appearance-none">
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Request date</label>
                    <input type="date" name="request_date" id="edit_request_date" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium">
                </div>

                <div class="space-y-3">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Quick issue tags</label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($maintenanceChoices as $choice)
                        <label class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:border-[#2563eb]/40 transition-all group has-[:checked]:bg-blue-50/50 has-[:checked]:border-[#2563eb]">
                            <input type="checkbox" value="{{ $choice }}" class="edit-checkbox w-4 h-4 rounded border-slate-300 text-[#2563eb]">
                            <span class="text-[11px] font-bold text-slate-700">{{ $choice }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Description details</label>
                    <textarea name="description" id="edit_description" rows="4" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 font-medium"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 p-6 bg-slate-50">
                <button type="button" onclick="toggleModal('editRequestModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">Update Ticket</button>
            </div>
        </form>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        const isHidden = modal.classList.contains('hidden');
        modal.classList.toggle('hidden', !isHidden);
        modal.classList.toggle('flex', isHidden);
        document.body.style.overflow = isHidden ? 'hidden' : 'auto';
    }

    function openEditModal(request) {
        const form = document.getElementById('editForm');
        form.action = `/maintenance/${request.request_id}`;

        document.getElementById('edit_tenant_id').value = request.tenant_id;
        document.getElementById('edit_room_id').value = request.room_id;
        document.getElementById('edit_status').value = request.status;
        document.getElementById('edit_request_date').value = request.request_date.split(' ')[0]; 
        document.getElementById('edit_description').value = request.description;

        // Sync checkboxes based on existing description text
        const checkboxes = document.querySelectorAll('.edit-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = request.description.includes(`[${cb.value}]`) || request.description.includes(cb.value);
        });

        toggleModal('editRequestModal');
    }

    // Search functionality
    document.getElementById('maintenanceSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.maintenance-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const data = row.getAttribute('data-search');
            if (data.includes(searchTerm)) {
                row.style.display = 'table-row';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        document.getElementById('activeTicketCount').textContent = visibleCount;
    });

    /**
     * Improved Tag Synchronization Logic
     * Prevents wiping manual description and handles bracketed tags properly.
     */
    function setupTagSync(checkboxClass, textareaId) {
        const checkboxes = document.querySelectorAll(`.${checkboxClass}`);
        const textarea = document.getElementById(textareaId);

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const selected = Array.from(checkboxes)
                    .filter(i => i.checked)
                    .map(i => i.value);

                // Identify if there is a current [Tag] block at the start
                let currentContent = textarea.value;
                
                // Regex matches anything starting with [tags] and a space
                let manualText = currentContent.replace(/^\[.*?\]\s*/, '');
                
                if (selected.length > 0) {
                    textarea.value = "[" + selected.join(', ') + "] " + manualText;
                } else {
                    textarea.value = manualText;
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        setupTagSync('create-checkbox', 'create_description_box');
        setupTagSync('edit-checkbox', 'edit_description');
    });
</script>

@endsection