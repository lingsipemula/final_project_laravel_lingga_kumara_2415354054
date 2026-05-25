<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ERP System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="flex min-h-screen relative">
        
        <aside id="sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between p-4 shrink-0 transition-all duration-300 relative z-30">
            <div>
                <div class="flex items-center justify-between mb-8 px-2 overflow-hidden">
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="w-8 h-8 bg-slate-800 rounded-full flex items-center justify-center text-white font-bold text-lg">
                            E
                        </div>
                        <span class="sidebar-text text-xl font-bold text-slate-800 tracking-tight transition-opacity duration-200">ERP</span>
                    </div>
                    
                    <button type="button" onclick="toggleSidebar()" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition cursor-pointer shrink-0">
                        <svg id="toggleIcon" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                        </svg>
                    </button>
                </div>

                <nav class="space-y-1">
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition overflow-hidden {{ Request::routeIs('dashboard.*') ? 'bg-slate-50 text-slate-900 font-bold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}" title="Dashboard">
                        <svg class="w-5 h-5 shrink-0 {{ Request::routeIs('dashboard.*') ? 'text-slate-700 stroke-[2.5px]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="sidebar-text transition-opacity duration-200">Dashboard</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition overflow-hidden {{ Request::routeIs('users.*') ? 'bg-slate-50 text-slate-900 font-bold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}" title="Users">
                        <svg class="w-5 h-5 shrink-0 {{ Request::routeIs('users.*') ? 'text-slate-700 stroke-[2.5px]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="sidebar-text transition-opacity duration-200">Users</span>
                    </a>
                    
                    <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition overflow-hidden {{ Request::routeIs('customers.*') ? 'bg-slate-50 text-slate-900 font-bold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}" title="Customers">
                        <svg class="w-5 h-5 shrink-0 {{ Request::routeIs('customers.*') ? 'text-slate-700 stroke-[2.5px]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="sidebar-text transition-opacity duration-200">Customers</span>
                    </a>
                    
                    <a href="{{ route('services.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition overflow-hidden {{ Request::routeIs('services.*') ? 'bg-slate-50 text-slate-900 font-bold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}" title="Services">
                        <svg class="w-5 h-5 shrink-0 {{ Request::routeIs('services.*') ? 'text-slate-700 stroke-[2.5px]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span class="sidebar-text transition-opacity duration-200">Services</span>
                    </a>
                    
                    <a href="{{ route('subscriptions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition overflow-hidden {{ Request::routeIs('subscriptions.*') ? 'bg-slate-50 text-slate-900 font-bold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-gray-900' }}" title="Subscription">
                        <svg class="w-5 h-5 shrink-0 {{ Request::routeIs('subscriptions.*') ? 'text-slate-700 stroke-[2.5px]' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="sidebar-text transition-opacity duration-200">Subscription</span>
                    </a>
                </nav>
            </div>

            <div class="px-2 overflow-hidden">
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition" title="Sign Out">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span class="sidebar-text transition-opacity duration-200">Sign Out</span>
                </a>
            </div>
        </aside>

        <div class="flex-1 min-w-0 transition-all duration-300">
            <main class="p-8">
                @yield('content')
            </main>
        </div>

    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const texts = document.querySelectorAll('.sidebar-text');
            const toggleIcon = document.getElementById('toggleIcon');

            if (sidebar.classList.contains('w-64')) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20', 'items-center');
                texts.forEach(el => el.classList.add('hidden'));
                toggleIcon.classList.add('rotate-180');
            } else {
                sidebar.classList.remove('w-20', 'items-center');
                sidebar.classList.add('w-64');
                texts.forEach(el => el.classList.remove('hidden'));
                toggleIcon.classList.remove('rotate-180');
            }
        }
    </script>
</body>
</html>