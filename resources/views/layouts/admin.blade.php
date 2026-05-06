<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Percy's Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden text-slate-900">

    <aside class="w-72 bg-slate-900 text-white flex flex-col shadow-xl">
        <div class="p-8 flex items-center gap-3">
            <div class="bg-indigo-500 p-2 rounded-lg"><i data-lucide="home" class="w-6 h-6 text-white"></i></div>
            <span class="text-xl font-bold tracking-tight">Percy's Admin</span>
        </div>
        
        <nav class="flex-1 px-4 space-y-2">
            <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main Menu</p>
            
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>

            <a href="{{ route('tenants.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all {{ request()->routeIs('tenants.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="users" class="w-5 h-5"></i> Tenants
            </a>

            <a href="{{ route('rooms.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-xl transition-all {{ request()->routeIs('rooms.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="door-open" class="w-5 h-5"></i> Rooms
            </a>
        </nav>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white border-b border-slate-200 px-10 py-5 flex justify-between items-center sticky top-0 z-10">
            <h1 class="text-2xl font-bold text-slate-800">@yield('page_title')</h1>
            @yield('header_actions')
        </header>

        <div class="p-10 max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>