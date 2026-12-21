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
                        <h1 class="mt-1 text-2xl font-bold text-slate-900">Manajemen Role</h1>
                        <p class="mt-1 text-sm text-slate-600">Atur modul dan aksi yang dapat digunakan setiap role.</p>
                    </div>
                    <a href="{{ route('roles.create') }}"
                        class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                        Tambah Role
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->has('role'))
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first('role') }}
                    </div>
                @endif

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Role</th>
                                    <th class="px-5 py-3">Pengguna</th>
                                    <th class="px-5 py-3">Permission</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($roles as $role)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <span class="font-bold text-slate-900">{{ $role->name }}</span>
                                            @if ($role->name === $adminRole)
                                                <span class="ml-2 rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800">Role sistem</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">{{ $role->users_count }}</td>
                                        <td class="px-5 py-4 text-slate-600">{{ $role->permission_count }}</td>
                                        <td class="px-5 py-4 text-right">
                                            @if ($role->name !== $adminRole)
                                                <div class="inline-flex items-center gap-3">
                                                    <a href="{{ route('roles.edit', $role) }}"
                                                        class="font-semibold text-emerald-700 hover:underline">Atur akses</a>
                                                    <form action="{{ route('roles.destroy', $role) }}" method="POST"
                                                        onsubmit="return confirm('Hapus role ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="font-semibold text-red-600 hover:underline">Hapus</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-slate-400">Dilindungi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada role.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <a href="{{ route('users.index') }}" class="mt-5 inline-flex text-sm font-semibold text-emerald-700 hover:underline">
                    Kelola pengguna <span class="ml-1" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </main>
    </div>
</x-app-layout>
