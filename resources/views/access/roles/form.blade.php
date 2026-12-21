<x-app-layout>
    @php
        $selectedPermissions = old('permissions', $role?->permissions->pluck('name')->all() ?? []);
    @endphp

    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="mb-6">
                    <a href="{{ route('roles.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Daftar Role</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $role ? 'Atur Role' : 'Buat Role Baru' }}</h1>
                    <p class="mt-1 text-sm text-slate-600">Pilih izin per modul dan aksi. Role admin sistem dikelola secara khusus.</p>
                </div>

                <form action="{{ $role ? route('roles.update', $role) : route('roles.store') }}" method="POST"
                    class="space-y-6">
                    @csrf
                    @if ($role)
                        @method('PUT')
                    @endif

                    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <label for="name" class="block text-sm font-bold text-slate-800">Nama role</label>
                        <input id="name" name="name" value="{{ old('name', $role?->name) }}" required
                            pattern="[a-z0-9][a-z0-9_-]*" placeholder="contoh: editor-koperasi"
                            class="mt-2 block w-full max-w-lg rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <p class="mt-2 text-xs text-slate-500">Gunakan huruf kecil, angka, tanda hubung, atau garis bawah.</p>
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </section>

                    @error('permissions') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h2 class="font-bold text-slate-900">Permission per modul</h2>
                            <p class="mt-1 text-xs text-slate-500">Akses endpoint juga diperiksa di server, bukan hanya dari menu.</p>
                        </div>
                        <div class="divide-y divide-slate-100">
                            @foreach ($modules as $module => $label)
                                <div class="grid gap-3 px-5 py-4 sm:grid-cols-[minmax(12rem,1fr)_2fr] sm:items-center">
                                    <h3 class="text-sm font-semibold text-slate-800">{{ $label }}</h3>
                                    <div class="flex flex-wrap gap-x-6 gap-y-3">
                                        @foreach ($actions as $action => $actionLabel)
                                            @php $permission = "{$module}.{$action}"; @endphp
                                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                                    @checked(in_array($permission, $selectedPermissions, true))
                                                    class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                                                {{ $actionLabel }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                            Simpan Role
                        </button>
                        <a href="{{ route('roles.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
