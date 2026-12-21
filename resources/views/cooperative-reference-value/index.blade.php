<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>

        <x-slot name="script">
            <script>
                $('#crudTable').DataTable({
                    responsive: true,
                    ajax: {
                        url: '{!! url()->current() !!}'
                    },
                    columns: [{
                            data: 'id',
                            name: 'id',
                            width: '10%'
                        },
                        {
                            data: 'category_label',
                            name: 'category'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            </script>
        </x-slot>

        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <nav class="mb-7 flex items-center space-x-2 text-sm text-gray-600">
                        <a href="{{ route('dashboard') }}" class="hover:text-green-600">Home</a>
                        <span>›</span>
                        <span>Master Data</span>
                        <span>›</span>
                        <span class="text-gray-500">Referensi Koperasi</span>
                    </nav>

                    @if (session('success'))
                        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-gray-600">
                            Kelola bentuk, jenis, model pengelolaan, dan kelompok koperasi yang tersedia di formulir dan template Excel.
                        </p>
                        <a href="{{ route('cooperative-reference-values.create') }}"
                            class="rounded bg-green-600 px-4 py-3 font-bold text-white shadow hover:bg-green-700">
                            + Tambah Referensi
                        </a>
                    </div>

                    <div class="overflow-hidden rounded-md bg-white p-4 shadow">
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Jenis Referensi</th>
                                    <th>Nama</th>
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
