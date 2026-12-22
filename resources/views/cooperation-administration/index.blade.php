<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <x-slot name="script">
            <script>
                $('#crudTable').DataTable({
                    responsive: true,
                    ajax: { url: '{!! url()->current() !!}' },
                    columns: [
                        { data: 'id', name: 'id', width: '8%' },
                        { data: 'cooperation_name', name: 'cooperation.name' },
                        { data: 'available_count', name: 'items', orderable: false, searchable: false },
                        { data: 'action', name: 'action', orderable: false, searchable: false, width: '18%' }
                    ]
                });
            </script>
        </x-slot>
        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    @if (session('success'))
                        <div class="mb-5 rounded bg-green-100 px-4 py-3 text-green-700">{{ session('success') }}</div>
                    @endif
                    @can('cooperation-administrations.create')
                        <div class="mb-10">
                            <a href="{{ route('cooperation-administrations.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">+ Tambah Administrasi</a>
                        </div>
                    @endcan
                    <div class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <table id="crudTable" class="display cell-border">
                            <thead><tr><th>ID</th><th>Nama KDKMP</th><th>Jumlah Dokumen Ada</th><th>Aksi</th></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
