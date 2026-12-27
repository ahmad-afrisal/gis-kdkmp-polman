<x-app-layout>
    <div x-data="{ open: false, uploadOpen: {{ session()->has('importErrors') || $errors->has('file_excel') ? 'true' : 'false' }} }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>

        <x-slot name="script">
            <script>
                $('#crudTable').DataTable({
                    responsive: true,
                    ajax: { url: '{!! url()->current() !!}' },
                    columns: [
                        { data: 'id', name: 'id', width: '8%' },
                        { data: 'cooperative_name', name: 'cooperative_name' },
                        { data: 'cooperative_type', name: 'cooperative_type', searchable: false },
                        { data: 'rat_date', name: 'rat_date' },
                        { data: 'action', name: 'action', orderable: false, searchable: false, width: '18%' }
                    ]
                });
            </script>
        </x-slot>

        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <nav class="flex items-center text-sm text-gray-600 space-x-2 mb-7">
                        <a href="{{ route('dashboard') }}" class="flex items-center hover:text-green-600">
                            <i data-lucide="home" class="w-4 h-4 mr-1"></i> Home
                        </a>
                        <span>›</span>
                        <span class="text-gray-500">RAT</span>
                    </nav>

                    @if (session('success'))
                        <div class="mb-5 rounded bg-green-100 px-4 py-3 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-5 rounded bg-red-100 px-4 py-3 text-red-800" role="alert">
                            <p>{{ session('error') }}</p>
                            @if (session('importErrors'))
                                <ul class="mt-2 list-disc pl-5">
                                    @foreach (session('importErrors') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif

                    <div class="mb-10 flex flex-wrap gap-3">
                        @can('rats.create')
                            <a href="{{ route('rats.create') }}"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                                + Tambah RAT
                            </a>
                            <button type="button" @click="uploadOpen = true" class="rounded bg-emerald-700 px-4 py-3 font-bold text-white shadow-lg hover:bg-emerald-800">
                                Upload Excel
                            </button>
                        @endcan
                        @can('rats.view')
                            <a href="{{ route('rats.export') }}" class="rounded bg-blue-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-blue-700">
                                Export Excel
                            </a>
                            <a href="{{ route('rats.template') }}" class="rounded bg-indigo-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-indigo-700">
                                Download Template
                            </a>
                        @endcan
                    </div>

                    <div x-cloak x-show="uploadOpen" @keydown.escape.window="uploadOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="rat-upload-title">
                        <div @click.outside="uploadOpen = false" class="w-full max-w-xl rounded-lg bg-white p-6 shadow-xl">
                            <div class="mb-4 flex items-start justify-between gap-4">
                                <div>
                                    <h2 id="rat-upload-title" class="text-xl font-bold text-gray-800">Upload Data RAT KDKMP</h2>
                                    <p class="mt-1 text-sm text-gray-600">Cocokkan data menggunakan nama KDKMP yang terdaftar.</p>
                                </div>
                                <button type="button" @click="uploadOpen = false" class="text-2xl leading-none text-gray-500 hover:text-gray-800" aria-label="Tutup">&times;</button>
                            </div>
                            <p class="mb-4 rounded bg-blue-50 p-3 text-sm text-blue-800">
                                Template berisi nama KDKMP dan tanggal RAT dengan format <strong>YYYY-MM-DD</strong>.
                                Satu KDKMP dapat memiliki beberapa tanggal RAT; kombinasi KDKMP dan tanggal yang sama tidak boleh berulang.
                            </p>
                            @if ($errors->has('file_excel'))
                                <p class="mb-4 text-sm text-red-700">{{ $errors->first('file_excel') }}</p>
                            @endif
                            <form action="{{ route('rats.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="rat-file-excel" class="mb-2 block text-sm font-semibold text-gray-700">Pilih file Excel</label>
                                <input id="rat-file-excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required class="mb-5 block w-full rounded border border-gray-300 p-2 text-sm">
                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="uploadOpen = false" class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">Batal</button>
                                    <button type="submit" class="rounded bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800">Proses Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Koperasi</th>
                                    <th>Jenis Koperasi</th>
                                    <th>Tanggal RAT</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
