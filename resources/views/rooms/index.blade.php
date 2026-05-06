@extends('layouts.app')

@section('title', 'Rooms Management')

@section('content')

{{-- HEADER SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Rooms Management</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">
        Viewing {{ $rooms->count() }} total units | 
        <span class="text-[#2563eb] font-bold">Total Revenue: ₱{{ number_format($rooms->sum('price_per_month'), 0) }}</span>
    </p>
</div>

{{-- ACTIONS SECTION --}}
<div class="flex justify-end gap-3 mb-6 px-4 sm:px-6 lg:px-8 mt-4">
    <div class="relative w-full max-w-xs group">
        <form action="{{ route('rooms.index') }}" method="GET">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-[#2563eb] transition-colors"></i>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search room number..." 
                   class="w-full pl-11 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm">
        </form>
    </div>

    <button onclick="toggleModal('addRoomModal')"
            class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap h-[38px]">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Room
    </button>
</div>

{{-- ROOMS TABLE --}}
<div class="px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="px-8 py-4">Room Number</th>
                    <th class="px-6 py-4">Capacity</th>
                    <th class="px-6 py-4">Occupancy Status</th>
                    <th class="px-6 py-4">Monthly Rate</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
            @forelse($rooms as $room)
                @php 
                    $count = $room->active_tenants_count ?? 0;
                    $max = $room->capacity ?? 1;
                    $perc = ($count / $max) * 100;
                    $isFull = $count >= $max;
                @endphp
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#2563eb] text-white flex items-center justify-center shadow-md shadow-blue-500/10">
                                <i data-lucide="door-closed" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 text-sm">Room {{ $room->room_number }}</p>
                                <p class="text-[9px] text-slate-400 font-bold uppercase">{{ $room->room_type }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-700">
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="users" class="w-3.5 h-3.5 text-slate-400"></i>
                            {{ $count }} / {{ $max }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="w-32">
                            <div class="flex justify-between text-[8px] font-black uppercase mb-1">
                                <span class="{{ $isFull ? 'text-rose-500' : 'text-emerald-500' }}">
                                    {{ $isFull ? 'Full' : 'Available' }}
                                </span>
                                <span class="text-slate-400">{{ round($perc) }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="h-full {{ $isFull ? 'bg-rose-500' : 'bg-emerald-500' }} transition-all duration-500" style="width: {{ $perc }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-black text-[#2563eb]">₱{{ number_format($room->price_per_month, 0) }}</td>
                    <td class="px-8 py-4 text-right">
                        <div class="flex justify-end gap-1">
                            <button onclick="openEditModal({{ json_encode($room) }})" class="p-2 text-slate-400 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            </button>
                            <form action="{{ route('rooms.destroy', $room->room_id) }}" method="POST" onsubmit="return confirm('Delete this room?')">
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
                    <td colspan="5" class="p-20 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="bg-slate-50 p-4 rounded-full mb-3">
                                <i data-lucide="search-x" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No rooms found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL: ADD ROOM --}}
<div id="addRoomModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
        <div class="px-6 py-5 border-b flex justify-between items-center bg-slate-50">
            <h3 class="text-slate-800 font-bold">Add New Room</h3>
            <button onclick="toggleModal('addRoomModal')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form action="{{ route('rooms.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Room Number</label>
                <input type="text" name="room_number" required placeholder="e.g. 101" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 focus:border-blue-500 transition-all">
            </div>
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Room Type</label>
                <select name="room_type" id="add_type" onchange="syncRoomData('add_type', 'add_cap', 'add_price')" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 focus:border-blue-500">
                    <option value="" disabled selected>Select Type</option>
                    <option value="Single" data-cap="1" data-price="2500">Single</option>
                    <option value="Double" data-cap="2" data-price="4500">Double</option>
                    <option value="Triple" data-cap="3" data-price="6000">Triple</option>
                    <option value="Quad" data-cap="4" data-price="8000">Quad</option>
                </select>
            </div>
            <input type="hidden" name="capacity" id="add_cap">
            
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Monthly Rate (₱)</label>
                <input type="number" name="price_per_month" id="add_price" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 font-bold text-[#2563eb]">
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <button type="button" onclick="toggleModal('addRoomModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-8 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">Save Room</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL: EDIT ROOM --}}
<div id="editRoomModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
        <div class="px-6 py-5 border-b flex justify-between items-center bg-slate-50">
            <h3 class="text-slate-800 font-bold">Edit Room Details</h3>
            <button onclick="toggleModal('editRoomModal')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form id="editRoomForm" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Room Number</label>
                <input type="text" name="room_number" id="edit_num" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 focus:border-blue-500">
            </div>
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Room Type</label>
                <select name="room_type" id="edit_type" onchange="syncRoomData('edit_type', 'edit_cap', 'edit_price')" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1">
                    <option value="Single" data-cap="1" data-price="2500">Single</option>
                    <option value="Double" data-cap="2" data-price="4500">Double</option>
                    <option value="Triple" data-cap="3" data-price="6000">Triple</option>
                    <option value="Quad" data-cap="4" data-price="8000">Quad</option>
                </select>
            </div>
            <input type="hidden" name="capacity" id="edit_cap">
            
            <div>
                <label class="text-[11px] font-bold text-slate-500 ml-1">Monthly Rate (₱)</label>
                <input type="number" name="price_per_month" id="edit_price" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none mt-1 font-bold text-[#2563eb]">
            </div>
            
            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <button type="button" onclick="toggleModal('editRoomModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-8 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">Update Room</button>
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
    }

    function syncRoomData(selectId, capId, priceId) {
        const select = document.getElementById(selectId);
        const option = select.options[select.selectedIndex];
        if(option.dataset.cap) {
            document.getElementById(capId).value = option.dataset.cap;
            document.getElementById(priceId).value = option.dataset.price;
        }
    }

    function openEditModal(room) {
        document.getElementById('editRoomForm').action = `/rooms/${room.room_id}`;
        document.getElementById('edit_num').value = room.room_number;
        document.getElementById('edit_type').value = room.room_type;
        document.getElementById('edit_price').value = room.price_per_month;
        document.getElementById('edit_cap').value = room.capacity;
        toggleModal('editRoomModal');
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    window.onclick = function(event) {
        if (event.target.id === 'addRoomModal') toggleModal('addRoomModal');
        if (event.target.id === 'editRoomModal') toggleModal('editRoomModal');
    }
</script>

@endsection