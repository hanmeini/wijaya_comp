@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-bold shadow-lg shadow-primary/30">
            {{ substr(Auth::user()->name, 0, 1) }}
        </div>
        <div>
            <h1 class="text-2xl font-bold text-dark">Profil Saya</h1>
            <p class="text-slate-500 text-sm">Kelola informasi akun dan alamat pengirimanmu.</p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-bold text-dark mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-primary/20 transition-all outline-none">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-bold text-dark mb-2">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-primary/20 transition-all outline-none">
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-sm font-bold text-dark mb-2">Nomor WhatsApp / HP</label>
                    <input type="number" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-primary/20 transition-all outline-none">
                </div>

                <!-- Password (Opsional) -->
                <div>
                    <label class="block text-sm font-bold text-dark mb-2">Password Baru <span class="text-slate-400 font-normal text-xs">(Kosongkan jika tidak ganti)</span></label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-primary/20 transition-all outline-none">
                </div>
            </div>

            <!-- Alamat -->
            <div class="mb-8">
                <label class="block text-sm font-bold text-dark mb-2">Alamat Lengkap (Default)</label>
                <textarea name="address" rows="3" placeholder="Alamat ini akan otomatis muncul saat checkout..." class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-primary focus:ring-primary/20 transition-all outline-none">{{ old('address', $user->address) }}</textarea>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end">
                <button type="submit" class="bg-dark hover:bg-primary text-white font-bold px-8 py-3 rounded-xl transition-all shadow-lg hover:shadow-primary/30 transform hover:-translate-y-1">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
