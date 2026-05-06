@extends('layouts.app')

@section('title', 'Appliance Registry')

@section('content')

{{-- 1. HEADER SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Appliance Registry</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">
        Total records: <span id="activeCount" class="text-[#2563eb] font-bold">{{ $assignments->groupBy('tenant_id')->count() }}</span>
    </p>
</div>

{{-- 2. ACTIONS SECTION --}}
<div class="flex justify-end items-center gap-3 mb-6 px-4 sm:px-6 lg:px-8 mt-4">
    {{-- Search Bar --}}
    <div class="relative w-full max-w-xs group">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-[#2563eb] transition-colors"></i>
        <input type="text" id="applianceSearch" placeholder="Search by tenant name..."
               class="w-full pl-11 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm">
    </div>

    {{-- Assign Button --}}
    <button onclick="toggleModal('assignApplianceModal')" 
        class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap h-[38px]">
        <i data-lucide="plus" class="w-4 h-4"></i> 
        Assign Appliance
    </button>
</div>

{{-- 3. TABLE SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse" id="applianceTable">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[10px] font-bold uppercase text-slate-500 tracking-widest">
                    <th class="px-8 py-4">Tenant Name</th>
                    <th class="px-6 py-4">Assigned Appliances</th>
                    <th class="px-4 py-4 text-center">Quantity</th>
                    <th class="px-6 py-4">Date Period</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-50">
            @forelse($assignments->groupBy('tenant_id') as $tenantId => $items)
                @php 
                    $tenant = $items->first();
                    $totalQty = $items->sum('quantity');
                    $searchKey = strtolower($tenant->first_name . ' ' . $tenant->last_name);
                    
                    // Business Logic: Offline if end_date exists and today is past that date
                    $isOffline = $tenant->end_date && strtotime($tenant->end_date) < time();
                @endphp
                <tr class="appliance-row hover:bg-blue-50/30 transition-colors {{ $isOffline ? 'opacity-60 grayscale-[0.5]' : '' }}" data-search="{{ $searchKey }}">
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl {{ $isOffline ? 'bg-slate-200' : 'bg-slate-100' }} text-slate-500 flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm leading-tight">
                                    {{ $tenant->first_name }} {{ $tenant->last_name }}
                                </p>
                                <p class="text-[10px] text-slate-400 font-bold mt-0.5">Resident</p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1.5 max-w-xs">
                            @foreach($items as $item)
                                <span class="px-2 py-0.5 {{ $isOffline ? 'bg-slate-100 text-slate-500' : 'bg-blue-50 text-[#2563eb]' }} border border-blue-100 rounded text-[9px] font-bold">
                                    {{ $item->item_name }}
                                </span>
                            @endforeach
                        </div>
                    </td>

                    <td class="px-4 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                            {{ $totalQty }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="text-[10px] font-bold text-slate-600 space-y-1">
                            <div class="flex items-center gap-1.5">
                                <span class="text-slate-400 w-6 font-medium">Start:</span> 
                                {{ date('M d, Y', strtotime($tenant->start_date)) }}
                            </div>
                            <div class="flex items-center gap-1.5 {{ $tenant->end_date ? 'text-amber-600' : 'text-slate-300' }}">
                                <span class="text-slate-400 w-6 font-medium">End:</span> 
                                {{ $tenant->end_date ? date('M d, Y', strtotime($tenant->end_date)) : 'Ongoing' }}
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full {{ $isOffline ? 'bg-slate-400' : 'bg-emerald-500' }}"></span>
                            <span class="text-[11px] font-bold {{ $isOffline ? 'text-slate-500' : 'text-emerald-600' }}">
                                {{ $isOffline ? 'Offline' : 'Online' }}
                            </span>
                        </div>
                    </td>

                    <td class="px-8 py-4 text-right">
                        <div class="flex justify-end items-center gap-2">
                            <button onclick="openEditModal({{ json_encode($items) }}, {{ $tenantId }}, '{{ $tenant->first_name }} {{ $tenant->last_name }}')" 
                               class="p-2 bg-transparent text-slate-400 hover:text-[#2563eb] transition-all active:scale-95">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </button>

                            @if(!$isOffline)
                            <form action="{{ route('appliances.end_assignment', $tenantId) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" title="End Billing Period" 
                                    class="p-2 bg-transparent text-slate-400 hover:text-amber-500 transition-all active:scale-95">
                                    <i data-lucide="power" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center">
                        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">No appliance history found</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: Assign Appliance --}}
<div id="assignApplianceModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="text-slate-800 font-bold text-lg tracking-tight">New Assignment</h3>
            <button onclick="toggleModal('assignApplianceModal')" class="text-slate-400"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form action="{{ route('appliances.assign') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">Select Tenant</label>
                    <select name="tenant_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 transition-all">
                        <option value="" disabled selected>Choose resident...</option>
                        @foreach($tenants as $t)
                            <option value="{{ $t->tenant_id }}">{{ $t->first_name }} {{ $t->last_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">Select Appliances</label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto pr-1">
                        @foreach($availableAppliances as $choice)
                        <label class="flex items-center gap-3 p-2 bg-slate-50 border border-slate-200 rounded-lg cursor-pointer hover:border-blue-500 transition-all">
                            <input type="checkbox" name="appliances[]" value="{{ $choice->appliance_id }}" class="rounded text-blue-600">
                            <span class="text-[10px] font-bold text-slate-700 uppercase">{{ $choice->item_name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">Start Date</label>
                        <input type="date" name="start_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">End Date (Optional)</label>
                        <input type="date" name="end_date" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm">
                    </div>
                </div>
            </div>
            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <button type="button" onclick="toggleModal('assignApplianceModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500 uppercase tracking-widest">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-lg uppercase tracking-widest">Record Assignment</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: Update Registry --}}
<div id="editApplianceModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg">Update Registry</h3>
                <p id="editTenantName" class="text-[10px] text-[#2563eb] font-bold uppercase tracking-widest"></p>
            </div>
            <button onclick="toggleModal('editApplianceModal')" class="text-slate-400"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form id="editForm" method="POST" class="p-6">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">Update Appliances</label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto pr-1" id="editApplianceList">
                        @foreach($availableAppliances as $choice)
                        <label class="flex items-center gap-3 p-2 bg-slate-50 border border-slate-200 rounded-lg cursor-pointer hover:border-blue-500 transition-all">
                            <input type="checkbox" name="appliances[]" value="{{ $choice->appliance_id }}" class="edit-checkbox rounded text-blue-600">
                            <span class="text-[10px] font-bold text-slate-700 uppercase">{{ $choice->item_name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">Start Date</label>
                        <input type="date" name="start_date" id="edit_start" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 mb-1.5 block uppercase tracking-wider">End Date</label>
                        <input type="date" name="end_date" id="edit_end" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none">
                    </div>
                </div>
            </div>
            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <button type="button" onclick="toggleModal('editApplianceModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500 uppercase tracking-widest">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-6 py-2.5 rounded-xl font-bold shadow-lg uppercase tracking-widest">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        const isHidden = modal.classList.contains('hidden');
        modal.classList.toggle('hidden', !isHidden);
        modal.classList.toggle('flex', isHidden);
    }

    function openEditModal(items, tenantId, fullName) {
        const form = document.getElementById('editForm');
        form.action = `/appliances/update/${tenantId}`; 
        
        document.getElementById('editTenantName').textContent = fullName;
        
        document.querySelectorAll('.edit-checkbox').forEach(cb => cb.checked = false);
        
        const currentItemIds = items.map(i => i.appliance_id.toString());
        document.querySelectorAll('.edit-checkbox').forEach(cb => {
            if (currentItemIds.includes(cb.value)) cb.checked = true;
        });

        if(items.length > 0) {
            document.getElementById('edit_start').value = items[0].start_date;
            document.getElementById('edit_end').value = items[0].end_date || '';
        }

        toggleModal('editApplianceModal');
    }

    document.getElementById('applianceSearch').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.appliance-row');
        rows.forEach(row => {
            row.style.display = row.getAttribute('data-search').includes(term) ? 'table-row' : 'none';
        });
    });
</script>

@endsection