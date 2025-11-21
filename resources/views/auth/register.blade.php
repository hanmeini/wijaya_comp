@extends('layouts.auth')

@section('content')
    <!-- Header Form -->
    <div class="text-center lg:text-left">
        <div class="flex justify-center lg:justify-start mb-6">
            <div class="bg-gray-900 text-white p-2 rounded-xl inline-flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Buat Akun Baru 🚀</h2>
        <p class="mt-2 text-sm text-gray-500">Bergabunglah sekarang dan temukan laptop terbaikmu!</p>
    </div>

    <!-- Form Register -->
    <form class="mt-8 space-y-5" action="{{ route('register.post') }}" method="POST">
        @csrf

        <!-- Nama -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input id="name" name="name" type="text" required
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 transition-all outline-none text-sm"
                placeholder="Contoh: Budi Santoso" value="{{ old('name') }}">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
            <input id="email" name="email" type="email" required
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 transition-all outline-none text-sm"
                placeholder="nama@email.com" value="{{ old('email') }}">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
            <input id="password" name="password" type="password" required
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 transition-all outline-none text-sm"
                placeholder="Minimal 8 karakter">
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <!-- Konfirmasi Password (Optional, tapi bagus ada) -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Ulangi Kata Sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20 transition-all outline-none text-sm"
                placeholder="Ketik ulang sandi">
        </div>

        <!-- Button Submit -->
        <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all transform hover:scale-[1.02]">
            Daftar Sekarang
        </button>
    </form>

    <!-- Login Link -->
    <p class="mt-8 text-center text-sm text-gray-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-gray-900 hover:text-blue-600 transition-colors border-b-2 border-transparent hover:border-blue-600 pb-0.5">
            Masuk di sini
        </a>
    </p>
@endsection
