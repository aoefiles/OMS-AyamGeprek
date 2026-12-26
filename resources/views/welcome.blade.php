<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ayam Geprek - Pesan Sekarang</title>
    
    <!-- Fonts & CSS -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,600,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#b01116] text-white min-h-screen flex flex-col items-center justify-center p-4">
    
    <div class="max-w-md w-full text-center">
        <!-- Logo Bulat -->
        <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center shadow-2xl mx-auto mb-6 border-4 border-red-300">
            <span class="text-[#b01116] font-black text-2xl leading-tight">Ayam<br>Geprek</span>
        </div>
        
        <h1 class="text-4xl font-black mb-2">Lapar?</h1>
        <p class="text-red-200 mb-8 font-medium text-lg">Pesan menu favoritmu sekarang, kami siap antar ke tempatmu!</p>
        
        <!-- Tombol ini nanti akan diarahkan ke route katalog E-Menu yang sesungguhnya -->
        <a href="#" class="inline-block bg-white text-[#b01116] font-bold text-lg py-4 px-10 rounded-full shadow-lg hover:bg-gray-100 transition transform hover:scale-105 w-full sm:w-auto">
            Lihat E-Menu
        </a>
    </div>

    <!-- Link Khusus Admin (Diletakkan di bawah agar tersembunyi dari pelanggan biasa) -->
    <div class="absolute bottom-6">
        @auth
            <a href="{{ url('/dashboard') }}" class="text-red-300 hover:text-white text-sm transition">Masuk ke Dashboard Admin</a>
        @else
            <a href="{{ route('login') }}" class="text-red-300 hover:text-white text-sm transition opacity-50 hover:opacity-100">Admin Login</a>
        @endauth
    </div>

</body>
</html>