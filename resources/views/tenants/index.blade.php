@extends('layouts.app')

@section('title', 'Tenants Management')

@section('content')

{{-- FLASH MESSAGES --}}
@if(session('success'))
    <div class="mx-4 sm:mx-6 lg:mx-8 mt-4">
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-bold flex items-center gap-3 animate-fade-in-down">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
            {{ session('success') }}
        </div>
    </div>
@endif

{{-- HEADER SECTION --}}
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Tenants Management</h2>
    <p class="text-slate-500 text-sm font-medium mt-1">
        Viewing {{ $tenants->count() }} tenants on this page | 
        <span class="text-[#2563eb] font-bold">Total Directory: {{ $tenants->total() }}</span>
    </p>
</div>

{{-- ACTIONS SECTION --}}
<div class="flex justify-end gap-3 mb-6 px-4 sm:px-6 lg:px-8 mt-4">
    {{-- Search Bar --}}
    <div class="relative w-full max-w-xs group">
        <form action="{{ route('tenants.index') }}" method="GET">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-[#2563eb] transition-colors"></i>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Search tenants..." 
                   class="w-full pl-11 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:ring-4 focus:ring-blue-500/5 focus:border-[#2563eb] transition shadow-sm">
        </form>
    </div>

    {{-- Add Button --}}
    <button onclick="toggleModal('addTenantModal')"
            class="bg-[#2563eb] hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg shadow-blue-500/20 transition-all active:scale-95 whitespace-nowrap h-[38px]">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Add Tenant
    </button>
</div>

{{-- TENANTS TABLE --}}
<div class="px-4 sm:px-6 lg:px-8 pb-10">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-xl overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[1100px]">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr class="text-[9px] font-black uppercase text-slate-400 tracking-widest">
                    <th class="px-6 py-4">Tenant</th>
                    {{-- Status Column Removed --}}
                    <th class="px-6 py-4">Contact Details</th>
                    <th class="px-6 py-4">Address</th>
                    <th class="px-6 py-4">Emergency Contact</th>
                    <th class="px-8 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
            @forelse($tenants as $tenant)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-4">
                        <span class="font-bold text-slate-800 text-sm">{{ $tenant->full_name }}</span>
                    </td>
                    {{-- Status Cell Removed --}}
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                <i data-lucide="phone" class="w-3 h-3 text-slate-400"></i>
                                {{ $tenant->contact_number }}
                            </div>
                            <div class="flex items-center gap-1.5 text-[11px] text-slate-500">
                                <i data-lucide="mail" class="w-3 h-3 text-slate-400"></i>
                                {{ $tenant->email ?? 'No email' }}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 max-w-[200px]">
                        <span class="text-xs font-medium text-slate-500 truncate block">{{ $tenant->address ?? '---' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700">{{ $tenant->emergency_contact ?? '---' }}</span>
                            <div class="flex items-center gap-1.5 text-[11px] font-bold text-[#2563eb]">
                                <i data-lucide="phone-forwarded" class="w-3 h-3 text-blue-400"></i>
                                {{ $tenant->emergency_number ?? '---' }}
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-4 text-right">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('tenants.show', $tenant->tenant_id) }}" 
                               class="p-2 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition-all"
                               title="View Profile">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>

                            <a href="{{ route('tenants.edit', $tenant->tenant_id) }}" 
                               class="p-2 text-slate-400 hover:text-blue-600 rounded-lg hover:bg-blue-50 transition-all"
                               title="Edit Resident">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>

                            <form action="{{ route('tenants.destroy', $tenant->tenant_id) }}" method="POST" 
                                  onsubmit="return confirm('Permanently delete {{ $tenant->full_name }}? This action cannot be undone.')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-all" title="Delete Resident">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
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
                                <i data-lucide="users" class="w-8 h-8 text-slate-300"></i>
                            </div>
                            <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">No residents found</p>
                            @if(request('search'))
                                <a href="{{ route('tenants.index') }}" class="mt-2 text-blue-600 text-xs font-bold underline">Clear Search</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $tenants->appends(request()->query())->links() }}
    </div>
</div>

{{-- MODAL: ADD TENANT --}}
<div id="addTenantModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-slate-800 font-bold text-lg">Add New Tenant</h3>
                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-black">System Entry</p>
            </div>
            <button onclick="toggleModal('addTenantModal')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('tenants.store') }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">First Name</label>
                    <input type="text" name="first_name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Last Name</label>
                    <input type="text" name="last_name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
                <div class="col-span-2 space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Email Address</label>
                    <input type="email" name="email" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
                <div class="col-span-2 space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Permanent Address</label>
                    <input type="text" name="address" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
                <div class="col-span-2 space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Contact Number</label>
                    <input type="text" name="contact_number" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Emergency Person</label>
                    <input type="text" name="emergency_contact" placeholder="Full Name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-1">
                    <label class="text-[11px] font-bold text-slate-500 ml-1">Emergency Number</label>
                    <input type="text" name="emergency_number" placeholder="Phone Number" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all">
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                <button type="button" onclick="toggleModal('addTenantModal')" class="px-5 py-2.5 text-xs font-bold text-slate-500">Cancel</button>
                <button type="submit" class="bg-[#2563eb] text-white text-xs px-8 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-all">Save Tenant</button>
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
    
    window.onclick = function(event) {
        const modals = document.querySelectorAll('[id$="Modal"]');
        modals.forEach(modal => {
            if (event.target == modal) {
                toggleModal(modal.id);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>

@endsection