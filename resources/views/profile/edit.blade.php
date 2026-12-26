<x-app-layout>
    <!-- Header Halaman Profile dengan Tombol Keluar -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-500 font-bold mb-2">Pengaturan <span class="text-[#b01116]">> Profile Admin</span></p>
            <h2 class="text-3xl font-bold text-gray-900">Pengaturan Akun</h2>
        </div>
        
        <!-- Tombol Keluar dari Sistem -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center bg-red-600 hover:bg-red-800 text-white font-bold py-2.5 px-6 rounded-full shadow-md transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar dari Sistem
            </button>
        </form>
    </div>

    <!-- Sisa kode pengaturan profile (Update Profile, Update Password, dll) tetap biarkan sama -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Update Profile -->
        <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Update Password -->
        <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="p-6 bg-red-50 border border-red-200 shadow-sm rounded-xl md:col-span-2">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>