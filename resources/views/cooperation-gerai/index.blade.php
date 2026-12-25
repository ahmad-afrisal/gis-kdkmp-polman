<x-app-layout>
    <div x-data="{ open: false, uploadOpen: {{ session()->has('importErrors') || $errors->has('file_excel') ? 'true' : 'false' }} }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <x-slot name="script">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
            <script>
                Chart.register(ChartDataLabels);

                const developmentStats = @js($developmentStats);
                const geraiStats = @js($geraiStats);
                const districtFilter = document.getElementById('district-filter');
                const activeFilters = document.getElementById('active-filters');
                let chartFilter = { field: '', value: '', label: '' };

                const datatable = $('#crudTable').DataTable({
                    responsive: true,
                    ajax: {
                        url: '{!! url()->current() !!}',
                        data: request => {
                            request.district_id = districtFilter.value;
                            request.development_status = chartFilter.field === 'development_status' ? chartFilter.value : '';
                            request.gerai_status = chartFilter.field === 'gerai_status' ? chartFilter.value : '';
                        }
                    },
                    columns: [
                        { data: 'id', name: 'id', width: '8%' },
                        { data: 'cooperation_name', name: 'cooperation.name' },
                        { data: 'district_name', name: 'district_name', orderable: false, searchable: false },
                        { data: 'development_status_label', name: 'development_status' },
                        { data: 'developer_progress', name: 'developer_progress' },
                        { data: 'field_progress', name: 'field_progress' },
                        { data: 'gerai_status_label', name: 'gerai_status' },
                        { data: 'action', name: 'action', orderable: false, searchable: false, width: '18%' }
                    ]
                });

                function updateActiveFilters() {
                    const filters = [];
                    if (districtFilter.value) {
                        filters.push(`Kecamatan: ${districtFilter.options[districtFilter.selectedIndex].text}`);
                    }
                    if (chartFilter.value) {
                        filters.push(`Status: ${chartFilter.label}`);
                    }
                    activeFilters.textContent = filters.length ? filters.join(' | ') : 'Menampilkan semua data';
                }

                function createStatusChart(canvasId, stats, colors, filterField) {
                    return new Chart(document.getElementById(canvasId), {
                        type: 'doughnut',
                        data: {
                            labels: stats.labels.map((label, index) =>
                                `${label} (${stats.data[index].toLocaleString('id-ID')})`),
                            datasets: [{
                                data: stats.data,
                                backgroundColor: colors,
                                borderColor: '#ffffff',
                                borderWidth: 3
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '62%',
                            onHover: (event, elements) => {
                                if (event.native) {
                                    event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                                }
                            },
                            onClick: (event, elements) => {
                                if (!elements.length) return;

                                const index = elements[0].index;
                                const value = stats.statuses[index];
                                if (chartFilter.field === filterField && chartFilter.value === value) {
                                    chartFilter = { field: '', value: '', label: '' };
                                } else {
                                    chartFilter = {
                                        field: filterField,
                                        value,
                                        label: stats.labels[index]
                                    };
                                }
                                updateActiveFilters();
                                datatable.ajax.reload();
                            },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 16
                                    }
                                },
                                datalabels: {
                                    color: '#ffffff',
                                    formatter: value => value ? value.toLocaleString('id-ID') : '',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    }
                                }
                            }
                        }
                    });
                }

                createStatusChart('development-chart', developmentStats, ['#b45309', '#0369a1', '#047857'],
                    'development_status');
                createStatusChart('gerai-status-chart', geraiStats, ['#475569', '#b45309', '#047857'], 'gerai_status');

                districtFilter.addEventListener('change', () => {
                    updateActiveFilters();
                    datatable.ajax.reload();
                });
                document.getElementById('clear-filters').addEventListener('click', () => {
                    districtFilter.value = '';
                    chartFilter = { field: '', value: '', label: '' };
                    updateActiveFilters();
                    datatable.ajax.reload();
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
                    <section class="mb-8">
                        <h2 class="mb-4 text-xl font-bold text-gray-800">Ringkasan Statistik Gerai</h2>
                        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5">
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Jumlah Koperasi</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($statistics['total_cooperations'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Belum Ada Gerai (Progres 0% / Kosong)</p>
                                <p class="mt-2 text-3xl font-bold text-rose-600">{{ number_format($statistics['without_gerai_or_progress'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Progres Pengembang 1-50%</p>
                                <p class="mt-2 text-3xl font-bold text-amber-600">{{ number_format($statistics['progress_1_50'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Progres Pengembang 51-99%</p>
                                <p class="mt-2 text-3xl font-bold text-sky-600">{{ number_format($statistics['progress_51_99'], 0, ',', '.') }}</p>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Progres Pengembang 100%</p>
                                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ number_format($statistics['progress_100'], 0, ',', '.') }}</p>
                            </article>
                        </div>
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                            <article class="rounded-lg bg-white p-5 shadow">
                                <h3 class="mb-4 font-semibold text-gray-800">Status Pembangunan</h3>
                                <p class="mb-2 text-sm text-gray-500">Klik irisan grafik untuk memfilter data tabel.</p>
                                <div class="mx-auto h-72 max-w-md">
                                    <canvas id="development-chart" aria-label="Grafik status pembangunan gerai"></canvas>
                                </div>
                            </article>
                            <article class="rounded-lg bg-white p-5 shadow">
                                <h3 class="mb-4 font-semibold text-gray-800">Status Gerai</h3>
                                <p class="mb-2 text-sm text-gray-500">Klik irisan grafik untuk memfilter data tabel.</p>
                                <div class="mx-auto h-72 max-w-md">
                                    <canvas id="gerai-status-chart" aria-label="Grafik status gerai"></canvas>
                                </div>
                            </article>
                        </div>
                    </section>
                    <div class="mb-10 flex flex-wrap gap-3">
                        @can('cooperation-gerais.create')
                            <a href="{{ route('cooperation-gerais.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">+ Tambah Gerai</a>
                        @endcan
                        @can('cooperation-gerais.view')
                            <a href="{{ route('cooperation-gerais.export') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow-lg">Export Excel</a>
                            <a href="{{ route('cooperation-gerais.template') }}" class="rounded bg-indigo-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-indigo-700">Download Template</a>
                        @endcan
                        @can('cooperation-gerais.create')
                            <button type="button" @click="uploadOpen = true" class="rounded bg-emerald-700 px-4 py-3 font-bold text-white shadow-lg hover:bg-emerald-800">Upload Excel</button>
                        @endcan
                    </div>
                    <div x-cloak x-show="uploadOpen" @keydown.escape.window="uploadOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="gerai-upload-title">
                        <div @click.outside="uploadOpen = false" class="w-full max-w-xl rounded-lg bg-white p-6 shadow-xl">
                            <div class="mb-4 flex items-start justify-between gap-4">
                                <div>
                                    <h2 id="gerai-upload-title" class="text-xl font-bold text-gray-800">Upload Data Gerai KDKMP</h2>
                                    <p class="mt-1 text-sm text-gray-600">Cocokkan data menggunakan nama KDKMP sesuai yang terdaftar.</p>
                                </div>
                                <button type="button" @click="uploadOpen = false" class="text-2xl leading-none text-gray-500 hover:text-gray-800" aria-label="Tutup">&times;</button>
                            </div>
                            <p class="mb-4 rounded bg-blue-50 p-3 text-sm text-blue-800">
                                Isi status pembangunan: <strong>Belum Terbangun</strong>, <strong>Proses Pembangunan</strong>, atau <strong>Telah Terbangun</strong>.
                                Isi status gerai: <strong>Belum Ada</strong>, <strong>Belum Buka</strong>, atau <strong>Operasional</strong>.
                                Persentase bersifat opsional dan harus bernilai 0-100.
                            </p>
                            @if ($errors->has('file_excel'))
                                <p class="mb-4 text-sm text-red-700">{{ $errors->first('file_excel') }}</p>
                            @endif
                            <form action="{{ route('cooperation-gerais.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="gerai-file-excel" class="mb-2 block text-sm font-semibold text-gray-700">Pilih file Excel</label>
                                <input id="gerai-file-excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required class="mb-5 block w-full rounded border border-gray-300 p-2 text-sm">
                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="uploadOpen = false" class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">Batal</button>
                                    <button type="submit" class="rounded bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800">Proses Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div id="gerai-table-section" class="shadow overflow-hidden sm-rounded-md bg-white p-4">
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
                            <div class="flex items-center gap-3">
                                <p id="active-filters" class="text-sm text-gray-600">Menampilkan semua data</p>
                                <button id="clear-filters" type="button" class="rounded bg-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                                    Reset Filter
                                </button>
                            </div>
                        </div>
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama KDKMP</th>
                                    <th>Kecamatan</th>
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
