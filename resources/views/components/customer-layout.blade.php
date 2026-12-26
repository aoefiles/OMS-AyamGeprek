<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Ayam Geprek') }}</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <!-- Tambahan Google Font Lilita One -->
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Class khusus untuk menggunakan font Lilita One */
        .font-lilita { font-family: 'Lilita One', cursive; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <!-- Mobile Wrapper (Membatasi lebar tampilan seperti HP di layar PC) -->
    <div class="max-w-md mx-auto min-h-screen relative shadow-2xl overflow-x-hidden bg-white">
        {{ $slot }}
    </div>
</body>
</html>