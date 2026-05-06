@extends('layouts.app')

@section('content')
<div class="py-8 px-4 pb-20">
    <div class="max-w-2xl mx-auto bg-white rounded-[2rem] border border-slate-200 shadow-xl shadow-slate-200/40 overflow-hidden">
        
        {{-- Header Section --}}
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center text-white shadow-md shadow-amber-100">
                    <i data-lucide="user-cog" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800 tracking-tight leading-tight">Edit Resident</h2>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Ref ID: #{{ $tenant->tenant_id }}</p>
                </div>
            </div>
            <a href="{{ route('tenants.index') }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 transition-all">
               <i data-lucide="x" class="w-4 h-4"></i>
            </a>
        </div>

        {{-- Form Section --}}
        <form action="{{ route('tenants.update', $tenant->tenant_id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-2xl">
                    <div class="flex items-center gap-2 mb-2 text-rose-700 font-bold text-xs uppercase tracking-wider">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        Please fix the following:
                    </div>
                    <ul class="list-disc list-inside text-xs text-rose-600 font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Hidden inputs for consistency --}}
            <input type="hidden" name="emergency_number" value="{{ old('emergency_number', $tenant->emergency_number) }}">
            <input type="hidden" name="is_active" value="{{ $tenant->is_active }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                
                {{-- First Name --}}
                <div class="space-y-1.5 group">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 group-focus-within:text-blue-600 transition-colors">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $tenant->first_name) }}" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                </div>

                {{-- Last Name --}}
                <div class="space-y-1.5 group">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 group-focus-within:text-blue-600 transition-colors">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $tenant->last_name) }}" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                </div>

                {{-- Email --}}
                <div class="col-span-1 md:col-span-2 space-y-1.5 group">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 group-focus-within:text-blue-600 transition-colors">Email Address</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="email" name="email" value="{{ old('email', $tenant->email) }}"
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                    </div>
                </div>

                {{-- Contact --}}
                <div class="col-span-1 md:col-span-2 space-y-1.5 group">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 group-focus-within:text-blue-600 transition-colors">Contact Number</label>
                    <div class="relative">
                        <i data-lucide="phone" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="text" name="contact_number" value="{{ old('contact_number', $tenant->contact_number) }}" required
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                    </div>
                </div>

                {{-- Home Address --}}
                <div class="col-span-1 md:col-span-2 space-y-1.5 group">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 group-focus-within:text-blue-600 transition-colors">Permanent Address</label>
                    <div class="relative">
                        <i data-lucide="map-pin" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="text" name="address" value="{{ old('address', $tenant->address) }}"
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                    </div>
                </div>

                {{-- Emergency Contact --}}
                <div class="col-span-1 md:col-span-2 space-y-1.5 group">
                    <label class="text-[11px] font-bold text-slate-500 ml-1 group-focus-within:text-rose-500 transition-colors">Emergency Contact Info</label>
                    <div class="relative">
                        <i data-lucide="alert-circle" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-rose-300"></i>
                        <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $tenant->emergency_contact) }}"
                               placeholder="Name & Contact Number"
                               class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 focus:ring-4 focus:ring-rose-500/10 focus:border-rose-400 outline-none transition-all">
                    </div>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route('tenants.index') }}" class="text-xs font-bold text-slate-400 hover:text-slate-600 transition-all px-2">Cancel</a>
                
                <button type="submit" class="bg-[#2563eb] text-white px-6 py-2.5 rounded-xl text-xs font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection