@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Daftar Pelanggan</h2>
        <p class="text-gray-500 text-sm">Kelola data pengguna yang terdaftar di toko.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                    <th class="p-4 w-16 text-center">No</th>
                    <th class="p-4">Nama Lengkap</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Bergabung</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="p-4 text-center text-gray-400 font-mono">{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <!-- Avatar Inisial -->
                            <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <span class="font-bold text-gray-800">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="p-4 text-gray-600">{{ $user->email }}</td>
                    <td class="p-4">
                        <span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-lg text-xs font-medium">
                            {{ $user->created_at->format('d M Y') }}
                        </span>
                    </td>
                    <td class="p-4 text-right">
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini? Data order mereka juga akan hilang!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-600 hover:bg-red-50 p-2 rounded-lg transition-colors" title="Hapus User">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-400">
                        <div class="flex flex-col items-center">
                            <i class="far fa-sad-tear text-4xl mb-3 opacity-50"></i>
                            <p>Belum ada pelanggan terdaftar.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">
        {{ $users->links('pagination::tailwind') }}
    </div>
</div>
@endsection
