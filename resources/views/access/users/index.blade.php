<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold text-emerald-700">Pengaturan akses</p>
                        <h1 class="mt-1 text-2xl font-bold text-slate-900">Manajemen Pengguna</h1>
                        <p class="mt-1 text-sm text-slate-600">Buat akun dan tetapkan satu role akses.</p>
                    </div>
                    <a href="{{ route('users.create') }}" class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                        Tambah Pengguna
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->has('user'))
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first('user') }}
                    </div>
                @endif

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Nama</th>
                                    <th class="px-5 py-3">Email</th>
                                    <th class="px-5 py-3">Role</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="px-5 py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                                        <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>
                                        <td class="px-5 py-4 text-slate-600">
                                            {{ $user->getRoleNames()->implode(', ') ?: 'Tanpa role' }}
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <div class="inline-flex items-center gap-3">
                                                <a href="{{ route('users.edit', $user) }}" class="font-semibold text-emerald-700 hover:underline">Ubah</a>
                                                @if (!$user->hasRole($adminRole) && $user->id !== auth()->id())
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                        onsubmit="return confirm('Hapus pengguna ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="font-semibold text-red-600 hover:underline">Hapus</button>
                                                    </form>
                                                @else
                                                    <span class="text-slate-400">Dilindungi</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada pengguna.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
                </div>
                <a href="{{ route('roles.index') }}" class="mt-5 inline-flex text-sm font-semibold text-emerald-700 hover:underline">
                    Kelola role <span class="ml-1" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </main>
    </div>
</x-app-layout>
