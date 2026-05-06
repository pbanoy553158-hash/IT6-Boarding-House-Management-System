@extends('layouts.app')

@section('page_title', 'Register New Resident')

@section('header_actions')
    <a href="{{ route('tenants.index') }}" class="text-slate-500 hover:text-slate-800 flex items-center gap-2 text-sm font-bold transition-all active:scale-95 group">
        <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> 
        Back to Directory
    </a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 pb-20">
    <form action="{{ route('tenants.store') }}" method="POST" class="space-y-6">
        @csrf
        
        {{-- Main Form Card --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-2xl shadow-slate-200/50 overflow-hidden">
            
            {{-- Header --}}
            <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-200">
                        <i data-lucide="user-plus" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Personal Information</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Please ensure all details match a valid government-issued ID.</p>
                    </div>
                </div>
            </div>

            {{-- Form Fields --}}
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                {{-- First Name --}}
                <div class="space-y-2 group">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-focus-within:text-blue-600 transition-colors">First Name</label>
                    <div class="relative">
                        <input type="text" name="first_name" required 
                               class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all text-sm font-semibold text-slate-700 bg-slate-50/30"
                               placeholder="Juan">
                    </div>
                </div>

                {{-- Last Name --}}
                <div class="space-y-2 group">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-focus-within:text-blue-600 transition-colors">Last Name</label>
                    <div class="relative">
                        <input type="text" name="last_name" required 
                               class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all text-sm font-semibold text-slate-700 bg-slate-50/30"
                               placeholder="Dela Cruz">
                    </div>
                </div>

                {{-- Email Address --}}
                <div class="space-y-2 group md:col-span-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-focus-within:text-blue-600 transition-colors">Email Address</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="email" name="email"
                               class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all text-sm font-semibold text-slate-700 bg-slate-50/30"
                               placeholder="juan.delacruz@email.com">
                    </div>
                </div>

                {{-- Phone Number --}}
                <div class="space-y-2 group">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 group-focus-within:text-blue-600 transition-colors">Phone Number</label>
                    <div class="relative">
                        <i data-lucide="phone" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="text" name="contact_number" required 
                               class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all text-sm font-semibold text-slate-700 bg-slate-50/30"
                               placeholder="0912 345 6789">
                    </div>
                </div>

                {{-- Emergency Contact (Combined Name & Number) --}}
                <div class="space-y-2 group">
                    <label class="text-[10px] font-black text-rose-400 uppercase tracking-widest ml-1 group-focus-within:text-rose-500 transition-colors">Emergency Contact Information</label>
                    <div class="relative">
                        <i data-lucide="alert-circle" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-rose-300"></i>
                        <input type="text" name="emergency_contact" required 
                               class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-rose-500/5 focus:border-rose-400 outline-none transition-all text-sm font-semibold text-slate-700 bg-slate-50/30"
                               placeholder="Maria Clara (0917...)">
                    </div>
                </div>
            </div>

            {{-- Footer / Submit --}}
            <div class="p-8 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between">
                <div class="hidden md:block">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</p>
                    <p class="text-xs text-slate-500 font-bold">Registering as Active Tenant</p>
                </div>
                
                <button type="submit" class="w-full md:w-auto bg-[#2563eb] text-white px-10 py-4 rounded-2xl font-bold shadow-xl shadow-blue-500/20 hover:bg-blue-700 hover:shadow-blue-500/40 transition-all active:scale-95 flex items-center justify-center gap-2">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    Complete Registration
                </button>
            </div>
        </div>
    </form>
</div>
@endsection