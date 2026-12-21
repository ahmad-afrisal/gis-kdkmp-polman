<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>

        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                    <nav class="mb-7 flex items-center space-x-2 text-sm text-gray-600">
                        <a href="{{ route('dashboard') }}" class="hover:text-green-600">Home</a>
                        <span>›</span>
                        <a href="{{ route('cooperative-reference-values.index') }}" class="hover:text-green-600">Referensi Koperasi</a>
                        <span>›</span>
                        <span>{{ isset($data) ? 'Edit' : 'Tambah' }}</span>
                    </nav>

                    @if ($errors->any())
                        <div class="mb-5 rounded-lg border border-red-300 bg-red-100 p-4 text-red-700" role="alert">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ isset($data) ? route('cooperative-reference-values.update', $data->id) : route('cooperative-reference-values.store') }}"
                        method="POST" class="space-y-5 rounded-xl bg-white p-6 shadow-md">
                        @csrf
                        @isset($data)
                            @method('PUT')
                        @endisset

                        <div>
                            <label for="category" class="mb-2 block font-semibold text-gray-700">Jenis Referensi</label>
                            @isset($data)
                                <input id="category" type="text" value="{{ $data->categoryLabel() }}"
                                    class="form-input w-full bg-gray-100" disabled>
                            @else
                                <select id="category" name="category" class="form-input w-full" required>
                                    <option value="">Pilih Jenis Referensi</option>
                                    @foreach ($categories as $key => $label)
                                        <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            @endisset
                        </div>

                        <div>
                            <label for="name" class="mb-2 block font-semibold text-gray-700">Nama Referensi</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $data->name ?? '') }}"
                                class="form-input w-full" maxlength="255" required>
                        </div>

                        <div class="flex justify-end gap-3 border-t pt-5">
                            <a href="{{ route('cooperative-reference-values.index') }}"
                                class="rounded bg-gray-500 px-5 py-2 font-semibold text-white hover:bg-gray-600">
                                Kembali
                            </a>
                            <button type="submit"
                                class="rounded bg-green-600 px-5 py-2 font-semibold text-white hover:bg-green-700">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
