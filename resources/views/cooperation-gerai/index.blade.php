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
                        { data: 'development_status_label', name: 'development_status' },
                        { data: 'developer_progress', name: 'developer_progress' },
                        { data: 'field_progress', name: 'field_progress' },
                        { data: 'gerai_status_label', name: 'gerai_status' },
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
                    <div class="mb-10 flex gap-3">
                        @can('cooperation-gerais.create')
                            <a href="{{ route('cooperation-gerais.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">+ Tambah Gerai</a>
                        @endcan
                        @can('cooperation-gerais.view')
                            <a href="{{ route('cooperation-gerais.export') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow-lg">Export Excel</a>
                        @endcan
                    </div>
                    <div class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama KDKMP</th>
                                    <th>Status Pembangunan</th>
                                    <th>Progress Pengembang</th>
                                    <th>Progress Lapangan</th>
                                    <th>Status Gerai</th>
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
