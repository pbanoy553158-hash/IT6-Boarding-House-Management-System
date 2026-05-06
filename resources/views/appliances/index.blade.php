@extends('layouts.app')

@section('title', 'Appliance Catalog')

@section('content')

{{-- HEADER SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Appliance Catalog</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">
        Viewing {{ $appliances->count() }} total items | 
        <span class="text-[#2563eb] font-bold">Total Monthly Revenue: ₱{{ number_format($appliances->sum('monthly_fee'), 2) }}</span>
    </p>
</div>

{{-- ACTIONS SECTION --}}
<div class="flex justify-end gap-3 mb-6 px-4 sm:px-6 lg:px-8 mt-4">
    <div class="relative w-full max-w-xs group">
        <form action="{{ route('appliances.index') }}" method="GET">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-[#2563eb] transition-colors"></i>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search items..." 
                   class="w-full pl-11 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm">
        </form>
    </div>

    <button onclick="openAddModal()"
            class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap h-[38px]">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Item
    </button>
</div>

{{-- TABLE SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="px-8 py-4">ID Reference</th>
                    <th class="px-6 py-4">Appliance Name</th>
                    <th class="px-6 py-4">Monthly Billing Fee</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-50">
            @forelse($appliances->sortBy('appliance_id') as $item)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-8 py-4">
                        <span class="font-bold text-slate-400 text-xs">#{{ $item->appliance_id }}</span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shadow-md shadow-blue-500/10">
                                <i data-lucide="plug-2" class="w-4 h-4"></i>
                            </div>
                            {{-- SUBTEXT REMOVED --}}
                            <p class="font-bold text-slate-800 text-sm">{{ $item->item_name }}</p>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <p class="text-sm font-black text-[#2563eb]">₱{{ number_format($item->monthly_fee, 2) }}</p>
                    </td>

                    <td class="px-8 py-4 text-right">
                        <div class="flex justify-end gap-1">
                            <button type="button" 
                                    onclick="openEditModal({{ json_encode($item) }})"
                                    class="p-2 text-slate-400 hover:text-[#2563eb] rounded-lg hover:bg-blue-50 transition-all">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>

                            <form action="{{ route('appliances.destroy', $item->appliance_id) }}" method="POST" onsubmit="return confirm('Remove this appliance?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-all">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-20 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-slate-50 p-4 rounded-full mb-3">
                                <i data-lucide="package-search" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No appliances found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL SYSTEM --}}
<div id="applianceModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-md">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200 transform transition-all duration-200 scale-95 opacity-0" id="modalContent">
        <div class="px-6 py-5 border-b flex justify-between items-center bg-slate-50">
            <h3 id="modalTitle" class="text-slate-800 font-bold">Add Appliance</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="applianceForm" method="POST" class="p-6 space-y-4">
            @csrf
            <div id="methodField"></div>
            
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Appliance name</label>
                <input type="text" name="item_name" id="item_name" placeholder="e.g. Electric Fan" required 
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 focus:border-blue-500 transition-all">
            </div>

            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Monthly billing fee (₱)</label>
                <input type="number" name="monthly_fee" id="monthly_fee" step="0.01" placeholder="0.00" required 
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 font-bold text-[#2563eb] focus:border-blue-500 transition-all">
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <button type="button" onclick="closeModal()" class="px-5 py-2.5 text-xs font-bold text-slate-500">Discard</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-8 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">
                    Save Record
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('applianceModal');
    const modalContent = document.getElementById('modalContent');
    const form = document.getElementById('applianceForm');
    const methodField = document.getElementById('methodField');
    const title = document.getElementById('modalTitle');

    function openAddModal() {
        title.innerText = 'Add New Appliance';
        form.action = "{{ route('appliances.store') }}";
        methodField.innerHTML = '';
        form.reset();
        toggleModal(true);
    }

    function openEditModal(item) {
        title.innerText = 'Edit Appliance Details';
        form.action = `/appliances/${item.appliance_id}`;
        methodField.innerHTML = '@method("PUT")';
        document.getElementById('item_name').value = item.item_name;
        document.getElementById('monthly_fee').value = item.monthly_fee;
        toggleModal(true);
    }

    function closeModal() { toggleModal(false); }

    function toggleModal(show) {
        if (show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
            document.body.style.overflow = 'hidden';
        } else {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
            document.body.style.overflow = 'auto';
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    window.onclick = function(event) {
        if (event.target.id === 'applianceModal') closeModal();
    }
</script>
@endsection