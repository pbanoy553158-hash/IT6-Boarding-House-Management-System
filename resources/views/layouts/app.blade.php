<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Percy's Boarding House - @yield('title', 'Admin')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.01em; }
        [x-cloak] { display: none !important; }
        .nav-link { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-[#f8fafc] antialiased">

    <header class="bg-[#2563eb] text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16"> 
                {{-- Logo Section --}}
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 p-1.5 rounded-lg backdrop-blur-md border border-white/10">
                        <i data-lucide="building-2" class="w-5 h-5 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold leading-none tracking-tight">Percy's Admin</h1>
                    </div>
                </div>

                {{-- Navigation Links --}}
                <nav class="hidden lg:flex items-center gap-1">
                    @php
                        $baseStyle = "nav-link flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs active:scale-95";
                        $activeStyle = "bg-white text-[#2563eb] shadow-md font-bold";
                        $inactiveStyle = "text-white/80 hover:bg-white/10 hover:text-white font-medium";
                    @endphp

                    <a href="{{ route('dashboard') }}" class="{{ $baseStyle }} {{ request()->routeIs('dashboard') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i> Dashboard
                    </a>

                    <a href="{{ route('tenants.index') }}" class="{{ $baseStyle }} {{ request()->routeIs('tenants.*') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i> Tenants
                    </a>

                    <a href="{{ route('rooms.index') }}" class="{{ $baseStyle }} {{ request()->routeIs('rooms.*') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="door-open" class="w-3.5 h-3.5"></i> Rooms
                    </a>

                    {{-- Appliance Catalog (The selection master list) --}}
                    <a href="{{ route('appliances.index') }}" class="{{ $baseStyle }} {{ (request()->routeIs('appliances.index') || request()->is('appliances')) ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="box" class="w-3.5 h-3.5"></i> Appliances
                    </a>

                    {{-- Tenant Appliances (Recording tenant-specific items) --}}
                    <a href="{{ route('appliances.tenant_records') }}" class="{{ $baseStyle }} {{ request()->routeIs('appliances.tenant_records') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="plug" class="w-3.5 h-3.5"></i> Tenants Appliances
                    </a>

                    <a href="{{ route('maintenance.index') }}" class="{{ $baseStyle }} {{ request()->routeIs('maintenance.*') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="wrench" class="w-3.5 h-3.5"></i> Maintenance
                    </a>

                    <a href="{{ route('stays.index') }}" class="{{ $baseStyle }} {{ request()->routeIs('stays.*') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5"></i> Stays
                    </a>

                    <a href="{{ route('payments.index') }}" class="{{ $baseStyle }} {{ request()->routeIs('payments.*') ? $activeStyle : $inactiveStyle }}">
                        <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> Payments
                    </a>
                </nav>

                {{-- Action Section --}}
                <div class="flex items-center gap-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-rose-500 hover:bg-rose-600 px-3 py-1.5 rounded-lg text-white text-xs font-bold flex items-center gap-2 transition-all active:scale-95 shadow-md">
                            <i data-lucide="power" class="w-3.5 h-3.5"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Alert Notifications --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
             class="fixed bottom-5 right-5 z-[60] bg-emerald-500 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center gap-3 font-bold text-sm">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Content Area --}}
    <main class="max-w-7xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>