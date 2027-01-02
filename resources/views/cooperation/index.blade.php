<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Overlay (mobile only) -->
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>



        <x-slot name="script">
            <script>
                $('#crudTable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    order: [],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ koperasi',
                        infoEmpty: 'Belum ada data koperasi',
                        zeroRecords: 'Koperasi tidak ditemukan',
                        emptyTable: 'Belum ada data koperasi',
                        paginate: {
                            previous: 'Sebelumnya',
                            next: 'Berikutnya'
                        }
                    },
                    ajax: {
                        url: @js(route('cooperations.index'))
                    },
                    columns: [
                        {
                            data: 'district_name',
                            name: 'district_name',
                            orderable: false,
                            searchable: true
                        },
                        {
                            data: 'name',
                            name: 'name',
                            render: function(data, type) {
                                return type === 'display' ?
                                    `<span class="font-semibold text-slate-900">${$('<div>').text(data || '-').html()}</span>` :
                                    data;
                            }
                        },
                        {
                            data: 'leader_name',
                            name: 'leader_name',
                            orderable: false,
                            searchable: true
                        },
                        {
                            data: 'status_verval',
                            name: 'status_verval',
                            className: 'text-center',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            width: '220px',
                            className: 'text-center'
                        }
                    ]
                })
            </script>
        </x-slot>

        <main class="flex-1 overflow-y-auto">

            @include('components.header')
            <div class="min-h-full bg-slate-50 py-8 sm:py-10">
                <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
                    <nav class="flex items-center gap-2 text-sm text-slate-500">
                        <a href="{{ route('dashboard') }}" class="flex items-center hover:text-green-600">
                            <i data-lucide="home" class="w-4 h-4 mr-1"></i> Home
                        </a>
                        <span>›</span>
                        <span class="font-semibold text-slate-700">Koperasi Merah Putih</span>
                    </nav>

                    @if (session('success'))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <section class="flex flex-col gap-5 rounded-3xl bg-gradient-to-r from-emerald-800 to-teal-700 p-6 text-white shadow-lg sm:flex-row sm:items-center sm:justify-between sm:p-8">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-100">Pengelolaan Data</p>
                            <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">Koperasi Merah Putih</h1>
                            <p class="mt-2 max-w-2xl text-sm text-emerald-50">Kelola profil, data keanggotaan, simpanan, dan lokasi koperasi.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            @can('cooperations.view')
                                <a href="{{ route('cooperations.export') }}"
                                    class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-4 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                                    Export Excel
                                </a>
                            @endcan
                            @can('cooperations.create')
                                <a href="{{ route('cooperations.create') }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-3 text-sm font-bold text-emerald-800 shadow transition hover:bg-emerald-50">
                                    + Tambah Koperasi
                                </a>
                            @endcan
                        </div>
                    </section>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <p class="text-sm font-medium text-slate-500">Total Koperasi</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($totalCooperations, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <p class="text-sm font-medium text-slate-500">Memiliki Titik Koordinat</p>
                            <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ number_format($mappedCooperations, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:px-6">
                            <h2 class="text-lg font-bold text-slate-900">Daftar Koperasi</h2>
                            <p class="text-sm text-slate-500">Gunakan pencarian dan pagination untuk menemukan data.</p>
                        </div>
                        <div class="overflow-x-auto p-4 sm:p-6">
                            <table id="crudTable" class="min-w-full display">
                                <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Kecamatan</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Nama Koperasi</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Nama Ketua</th>
                                    <th class="px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Status Verval</th>
                                    <th class="px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Aksi</th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </section>

                </div>
            </div>
        </main>
    </div>
</x-app-layout>
