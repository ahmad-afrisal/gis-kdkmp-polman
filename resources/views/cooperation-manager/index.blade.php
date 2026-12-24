<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>

        <x-slot name="script">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const districtFilter = document.getElementById('district-filter');
                const exportLink = document.getElementById('export-excel');
                const districtManagerStats = @js($districtManagerStats);
                const managerTable = $('#crudTable').DataTable({
                    responsive: true,
                    ajax: {
                        url: '{!! url()->current() !!}',
                        data: request => {
                            request.district_id = districtFilter.value;
                        }
                    },
                    columns: [
                        { data: 'id', name: 'id', width: '8%' },
                        { data: 'district_name', name: 'district_name', orderable: false, searchable: false },
                        { data: 'cooperation_name', name: 'cooperation.name' },
                        { data: 'manager_status', name: 'has_manager', searchable: false },
                        { data: 'name', name: 'name' },
                        { data: 'contact', name: 'contact' },
                        { data: 'employee_count', name: 'employee_count' },
                        { data: 'action', name: 'action', orderable: false, searchable: false, width: '18%' }
                    ]
                });

                function updateExportLink() {
                    if (!exportLink) return;

                    const url = new URL(exportLink.href);
                    if (districtFilter.value) {
                        url.searchParams.set('district_id', districtFilter.value);
                    } else {
                        url.searchParams.delete('district_id');
                    }
                    exportLink.href = url.toString();
                }

                districtFilter.addEventListener('change', () => {
                    updateExportLink();
                    managerTable.ajax.reload();
                });

                document.getElementById('clear-filters').addEventListener('click', () => {
                    districtFilter.value = '';
                    updateExportLink();
                    managerTable.ajax.reload();
                });

                new Chart(document.getElementById('manager-district-chart'), {
                    type: 'bar',
                    data: {
                        labels: districtManagerStats.map(district => district.name),
                        datasets: [{
                            label: 'KDKMP dengan manager',
                            data: districtManagerStats.map(district => district.manager_count),
                            backgroundColor: '#16a34a',
                            borderRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        onHover: (event, elements) => {
                            if (event.native) {
                                event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                            }
                        },
                        onClick: (event, elements) => {
                            if (!elements.length) return;

                            const district = districtManagerStats[elements[0].index];
                            districtFilter.value = districtFilter.value === String(district.id) ? '' : district.id;
                            updateExportLink();
                            managerTable.ajax.reload();
                        },
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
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

                    <section class="mb-8">
                        <h2 class="mb-4 text-xl font-bold text-gray-800">Ringkasan Statistik Manager</h2>
                        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Jumlah Koperasi</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($statistics['total_cooperations'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">KDKMP Sudah Memiliki Manager</p>
                                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ number_format($statistics['with_manager'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">KDKMP Belum Memiliki Manager</p>
                                <p class="mt-2 text-3xl font-bold text-rose-600">{{ number_format($statistics['without_manager'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Jumlah Keseluruhan Karyawan</p>
                                <p class="mt-2 text-3xl font-bold text-sky-600">{{ number_format($statistics['total_employees'], 0, ',', '.') }}</p>
                            </article>
                        </div>
                        <article class="rounded-lg bg-white p-5 shadow">
                            <h3 class="mb-4 font-semibold text-gray-800">Jumlah Manager per Kecamatan</h3>
                            <p class="mb-2 text-sm text-gray-500">Klik batang untuk memfilter tabel berdasarkan kecamatan.</p>
                            <div class="h-80">
                                <canvas id="manager-district-chart" aria-label="Diagram batang jumlah manager per kecamatan"></canvas>
                            </div>
                        </article>
                    </section>

                    <div class="mb-10 flex flex-wrap gap-3">
                        @can('cooperation-managers.create')
                            <a href="{{ route('cooperation-managers.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                                + Tambah Manager
                            </a>
                        @endcan
                        @can('cooperation-managers.view')
                            <a id="export-excel" href="{{ route('cooperation-managers.export') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                                Export Excel
                            </a>
                        @endcan
                    </div>

                    <div class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <div class="mb-4 flex flex-col gap-3 rounded-lg bg-gray-50 p-4 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <label for="district-filter" class="mb-1 block text-sm font-medium text-gray-700">Filter Kecamatan</label>
                                <select id="district-filter" class="w-full rounded-md border-gray-300 shadow-sm sm:w-64">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button id="clear-filters" type="button" class="rounded bg-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                                Reset Filter
                            </button>
                        </div>
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Kecamatan</th>
                                    <th>KDKMP</th>
                                    <th>Status Manager</th>
                                    <th>Nama Manager</th>
                                    <th>Kontak</th>
                                    <th>Jumlah Karyawan</th>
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
