<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'OMS Kuliner') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<!-- x-data untuk kontrol Sidebar di HP -->
<body class="font-sans antialiased bg-gray-50 text-gray-900" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Overlay Gelap (Meredupkan layar belakang saat menu HP terbuka) -->
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden" @click="sidebarOpen = false" style="display: none;"></div>

        <!-- SIDEBAR (Bisa bersembunyi di kiri saat layar sempit) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#b01116] text-white flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 shadow-2xl lg:shadow-none">
            <!-- Logo Area -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-red-800">
                <h1 class="text-2xl font-bold italic">Ayam Geprek</h1>
                <!-- Tombol Tutup (Hanya muncul di HP) -->
                <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-red-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 mt-6 px-4 space-y-2 overflow-y-auto pb-6">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-red-800 border-l-4 border-white font-bold' : 'hover:bg-red-800' }} rounded-r-md transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Pesanan Masuk
                </a>
                <a href="{{ route('analytics.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('analytics.*') ? 'bg-red-800 border-l-4 border-white font-bold' : 'hover:bg-red-800' }} rounded-r-md transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Analisis Penjualan
                </a>
                <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('transactions.*') ? 'bg-red-800 border-l-4 border-white font-bold' : 'hover:bg-red-800' }} rounded-r-md transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Data Transaksi
                </a>
                <a href="{{ route('menus.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('menus.*') || request()->routeIs('categories.*') ? 'bg-red-800 border-l-4 border-white font-bold' : 'hover:bg-red-800' }} rounded-r-md transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Manajemen Menu
                </a>
            </nav>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col overflow-hidden w-full">
            
            <!-- HEADER -->
            <header class="h-16 lg:h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-8 shadow-sm">
                
                <div class="flex items-center flex-1">
                    <!-- Tombol Hamburger (Hanya muncul di HP) -->
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden mr-4 p-2 rounded-md hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    
                    <!-- Search Bar (Disembunyikan di HP terkecil agar header rapi) -->
                    <div class="relative w-full max-w-md hidden sm:block">
                        <input type="text" placeholder="Cari nama menu, id pesanan.." class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-1 focus:ring-red-500 focus:border-red-500 text-sm">
                        <svg class="w-5 h-5 text-gray-400 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <!-- Header Kanan -->
                <div class="flex items-center space-x-2 lg:space-x-4">
                    <a href="{{ route('frontend.index') }}" target="_blank" class="flex items-center text-gray-400 hover:text-[#b01116] p-2 lg:px-3 lg:py-2 rounded-lg transition hover:bg-red-50" title="Lihat E-Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        <span class="text-sm font-bold ml-2 hidden lg:inline">Lihat E-Menu</span>
                    </a>
                    
                    <div class="h-6 w-px bg-gray-300"></div>
                    
                    <a href="{{ route('profile.edit') }}" class="flex items-center hover:bg-red-50 p-2 lg:px-4 lg:py-2 rounded-lg transition">
                        <svg class="w-6 h-6 text-[#b01116] lg:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="font-bold text-[#b01116] hidden lg:inline">{{ Auth::user()->name }}</span>
                    </a>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <!-- Padding dikurangi di HP (p-4) agar tabel muat -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- SweetAlert2 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", showConfirmButton: false, timer: 2000, customClass: { popup: 'rounded-xl shadow-xl' }});
        @endif
        @if($errors->any())
            Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', html: 'Terdapat isian yang kosong atau tidak sesuai.<br>Silakan periksa kembali form Anda.', confirmButtonColor: '#b01116', customClass: { popup: 'rounded-xl shadow-xl' }});
        @endif
    </script>
</body>
</html>