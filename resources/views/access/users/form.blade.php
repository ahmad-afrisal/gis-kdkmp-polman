<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="mb-6">
                    <a href="{{ route('users.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Daftar Pengguna</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900">{{ $user ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>
                    <p class="mt-1 text-sm text-slate-600">Pilih role untuk menentukan akses ke modul aplikasi.</p>
                </div>

                <form action="{{ $user ? route('users.update', $user) : route('users.store') }}" method="POST"
                    class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    @csrf
                    @if ($user)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700">Nama</label>
                        <input id="name" name="name" value="{{ old('name', $user?->name) }}" required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}" required
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    @if (!$isAdmin)
                        <div>
                            <label for="role_id" class="block text-sm font-semibold text-slate-700">Role</label>
                            <select id="role_id" name="role_id" required
                                class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                <option value="">Pilih role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        @selected((string) old('role_id', $user?->roles->first()?->id) === (string) $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                            Akun admin dilindungi dan role-nya tidak dapat diubah dari halaman ini.
                        </div>
                    @endif

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">
                            {{ $user ? 'Password baru (opsional)' : 'Password' }}
                        </label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            @required(!$user)
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" @required(!$user)
                            class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                    </div>

                    <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-5">
                        <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                            Simpan Pengguna
                        </button>
                        <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
