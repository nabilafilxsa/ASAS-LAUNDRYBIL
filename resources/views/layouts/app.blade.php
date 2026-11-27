<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LaundryApp') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 h-screen overflow-hidden">

    <div class="flex flex-col md:flex-row h-full">

        <!-- ========================================== -->
        <!-- SIDEBAR / NAVBAR (RESPONSIVE)              -->
        <!-- ========================================== -->
        <aside class="w-full md:w-64 bg-indigo-900 text-white flex flex-col shadow-xl z-20">
            <!-- Logo & Judul -->
            <div class="h-16 md:h-20 flex items-center justify-center md:justify-start md:px-6 border-b border-indigo-800 shrink-0">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-8 h-8 md:w-10 md:h-10 object-contain rounded-full bg-white p-1 mr-3">
                <span class="text-lg md:text-xl font-bold tracking-wider">LAUNDRY APP</span>

                <!-- Tombol Logout Khusus HP -->
                <div class="md:hidden ml-auto mr-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-300 font-semibold hover:text-white transition">Logout</button>
                    </form>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="flex flex-row md:flex-col overflow-x-auto md:overflow-x-hidden flex-1 px-2 md:px-4 py-2 md:py-6 space-x-2 md:space-x-0 md:space-y-2 hide-scrollbar">
                <a href="{{ route('dashboard') }}" class="flex-shrink-0 flex items-center justify-center md:justify-start px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-700 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white transition' }}">
                    <svg class="w-5 h-5 md:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="hidden md:inline">Rekap Transaksi</span>
                    <span class="md:hidden text-xs ml-2">Rekap</span>
                </a>

                <a href="{{ route('laporan.index') }}" class="flex-shrink-0 flex items-center justify-center md:justify-start px-4 py-3 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-indigo-700 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white transition' }}">
                    <svg class="w-5 h-5 md:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="hidden md:inline">Laporan</span>
                    <span class="md:hidden text-xs ml-2">Laporan</span>
                </a>

                @if(auth()->user()->role == 'admin')
                <a href="{{ route('admin.services.index') }}" class="flex-shrink-0 flex items-center justify-center md:justify-start px-4 py-3 rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-indigo-700 text-white font-semibold' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white transition' }}">
                    <svg class="w-5 h-5 md:mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="hidden md:inline">Data Layanan</span>
                    <span class="md:hidden text-xs ml-2">Layanan</span>
                </a>
                @endif
            </nav>

            <!-- User Info & Logout (Desktop/Laptop) -->
            <div class="hidden md:block p-4 border-t border-indigo-800 bg-indigo-950 mt-auto shrink-0">
                <div class="flex items-center mb-4">
                    <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-indigo-300 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm text-red-400 hover:text-red-300 transition">Log Out</button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col h-full overflow-hidden w-full">
            <header class="bg-white shadow-sm h-14 md:h-16 flex items-center px-4 md:px-8 border-b border-gray-100 shrink-0">
                <h1 class="text-lg md:text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
            </header>

            <main class="p-4 md:p-8 overflow-y-auto w-full">
                @yield('content')
            </main>
        </div>
    </div>

    <style>
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</body>
</html>
