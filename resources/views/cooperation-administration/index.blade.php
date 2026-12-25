<x-app-layout>
    <div x-data="{ open: false, uploadOpen: {{ session()->has('importErrors') || $errors->has('file_excel') ? 'true' : 'false' }} }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <x-slot name="script">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const documentTypes = @js($documentTypes);
                const districtDocumentStats = @js($districtDocumentStats);
                const documentTypeFilter = document.getElementById('document-type-filter');
                const districtFilter = document.getElementById('district-filter');
                const exportLink = document.getElementById('export-excel');

                function updateExportLink() {
                    if (!exportLink) return;

                    const url = new URL(exportLink.href);
                    if (districtFilter.value) {
                        url.searchParams.set('district_id', districtFilter.value);
                    } else {
                        url.searchParams.delete('district_id');
                    }

                    if (documentTypeFilter.value !== 'all') {
                        url.searchParams.set('document_type', documentTypeFilter.value);
                    } else {
                        url.searchParams.delete('document_type');
                    }

                    exportLink.href = url.toString();
                }

                const tableColumns = [
                    { data: 'id', name: 'id', width: '6%' },
                    { data: 'district_name', name: 'district_name' },
                    { data: 'cooperation_name', name: 'cooperation_name' }
                ];
                Object.keys(documentTypes).forEach(key => {
                    tableColumns.push({ data: key, name: key, orderable: true, searchable: false });
                });
                tableColumns.push({ data: 'action', name: 'action', orderable: false, searchable: false, width: '12%' });

                const administrationTable = $('#crudTable').DataTable({
                    ajax: {
                        url: '{!! url()->current() !!}',
                        data: request => {
                            request.district_id = districtFilter.value;
                            request.document_type = documentTypeFilter.value;
                        }
                    },
                    columns: tableColumns,
                    order: [[0, 'desc']],
                    responsive: true
                });

                const districtChart = new Chart(document.getElementById('district-document-chart'), {
                    type: 'bar',
                    data: {
                        labels: districtDocumentStats.map(district => district.name),
                        datasets: [{
                            label: 'Jumlah Dokumen',
                            data: [],
                            backgroundColor: '#16a34a',
                            borderRadius: 5
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        onHover: (event, elements) => {
                            if (event.native) {
                                event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                            }
                        },
                        onClick: (event, elements) => {
                            if (!elements.length) return;

                            const district = districtDocumentStats[elements[0].index];
                            districtFilter.value = district.id;
                            updateExportLink();
                            administrationTable.ajax.reload();
                            document.getElementById('table-section').scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });

                function updateDistrictChart() {
                    const selectedType = documentTypeFilter.value;
                    districtChart.data.datasets[0].label = selectedType === 'all'
                        ? 'Jumlah Dokumen'
                        : documentTypes[selectedType];
                    districtChart.data.datasets[0].data = districtDocumentStats.map(district => {
                        if (selectedType !== 'all') {
                            return district.documents[selectedType] ?? 0;
                        }

                        return Object.values(district.documents).reduce((total, count) => total + count, 0);
                    });
                    districtChart.update();
                }

                documentTypeFilter.addEventListener('change', () => {
                    updateDistrictChart();
                    updateExportLink();
                    administrationTable.ajax.reload();
                });
                districtFilter.addEventListener('change', () => {
                    updateExportLink();
                    administrationTable.ajax.reload();
                });
                document.getElementById('clear-table-filters').addEventListener('click', () => {
                    districtFilter.value = '';
                    documentTypeFilter.value = 'all';
                    updateDistrictChart();
                    updateExportLink();
                    administrationTable.ajax.reload();
                });
                updateDistrictChart();
                updateExportLink();
            </script>
        </x-slot>
        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-8">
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
                        <div class="mb-5">
                            <h1 class="text-2xl font-bold text-gray-900">Dashboard Administrasi KDKMP</h1>
                            <p class="mt-1 text-sm text-gray-600">Ringkasan jumlah KDKMP dan kelengkapan dokumen administrasi.</p>
                        </div>
                        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <article class="rounded-lg border-l-4 border-emerald-500 bg-white p-5 shadow">
                                <p class="text-sm font-medium text-gray-500">Jumlah KDKMP</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($totalCooperations, 0, ',', '.') }}</p>
                            </article>
                            @php($cardClasses = [
                                'border-sky-500 text-sky-600',
                                'border-violet-500 text-violet-600',
                                'border-amber-500 text-amber-600',
                                'border-blue-500 text-blue-600',
                                'border-teal-500 text-teal-600',
                                'border-rose-500 text-rose-600',
                                'border-indigo-500 text-indigo-600',
                            ])
                            @foreach ($documentTypes as $key => $label)
                                @php($cardClass = $cardClasses[$loop->index])
                                @php($textClass = explode(' ', $cardClass)[1])
                                <article class="rounded-lg border-l-4 bg-white p-5 shadow {{ explode(' ', $cardClass)[0] }}">
                                    <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                                    <p class="mt-2 text-3xl font-bold {{ $textClass }}">{{ number_format($documentStats[$key], 0, ',', '.') }}</p>
                                </article>
                            @endforeach
                        </div>

                        <article class="rounded-lg bg-white p-5 shadow">
                            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                                <div>
                                    <h2 class="text-lg font-semibold text-gray-800">Jumlah Dokumen per Kecamatan</h2>
                                    <p class="mt-1 text-sm text-gray-500">Pilih jenis dokumen untuk melihat sebarannya.</p>
                                </div>
                                <div>
                                    <label for="document-type-filter" class="mb-1 block text-sm font-medium text-gray-700">Jenis Dokumen</label>
                                    <select id="document-type-filter" class="w-full rounded-md border-gray-300 shadow-sm sm:w-64">
                                        <option value="all">Semua Dokumen</option>
                                        @foreach ($documentTypes as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="h-[420px]">
                                <canvas id="district-document-chart" aria-label="Diagram batang jumlah dokumen administrasi per kecamatan"></canvas>
                            </div>
                        </article>
                    </section>

                    <div class="mb-6 flex flex-wrap gap-3">
                        @can('cooperation-administrations.create')
                            <a href="{{ route('cooperation-administrations.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">+ Tambah Administrasi</a>
                        @endcan
                        @can('cooperation-administrations.view')
                            <a id="export-excel" href="{{ route('cooperation-administrations.export') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                                Export Excel
                            </a>
                            <a href="{{ route('cooperation-administrations.template') }}" class="rounded bg-indigo-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-indigo-700">
                                Download Template
                            </a>
                        @endcan
                        @can('cooperation-administrations.create')
                            <button type="button" @click="uploadOpen = true" class="rounded bg-emerald-700 px-4 py-3 font-bold text-white shadow-lg hover:bg-emerald-800">
                                Upload Excel
                            </button>
                        @endcan
                    </div>
                    <div x-cloak x-show="uploadOpen" @keydown.escape.window="uploadOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="administration-upload-title">
                        <div @click.outside="uploadOpen = false" class="w-full max-w-xl rounded-lg bg-white p-6 shadow-xl">
                            <div class="mb-4 flex items-start justify-between gap-4">
                                <div>
                                    <h2 id="administration-upload-title" class="text-xl font-bold text-gray-800">Upload Data Administrasi KDKMP</h2>
                                    <p class="mt-1 text-sm text-gray-600">Cocokkan data menggunakan nama KDKMP sesuai yang terdaftar.</p>
                                </div>
                                <button type="button" @click="uploadOpen = false" class="text-2xl leading-none text-gray-500 hover:text-gray-800" aria-label="Tutup">&times;</button>
                            </div>
                            <p class="mb-4 rounded bg-blue-50 p-3 text-sm text-blue-800">
                                Isi setiap dokumen dengan <strong>Ada</strong> atau <strong>Belum Ada</strong>.
                                Jika ada satu baris tidak valid atau KDKMP tidak ditemukan, seluruh file tidak disimpan.
                            </p>
                            @if ($errors->has('file_excel'))
                                <p class="mb-4 text-sm text-red-700">{{ $errors->first('file_excel') }}</p>
                            @endif
                            <form action="{{ route('cooperation-administrations.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="administration-file-excel" class="mb-2 block text-sm font-semibold text-gray-700">Pilih file Excel</label>
                                <input id="administration-file-excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required class="mb-5 block w-full rounded border border-gray-300 p-2 text-sm">
                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="uploadOpen = false" class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">Batal</button>
                                    <button type="submit" class="rounded bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800">Proses Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div id="table-section" class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <div class="mb-4 flex flex-col gap-3 rounded-lg bg-gray-50 p-4 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <label for="district-filter" class="mb-1 block text-sm font-medium text-gray-700">Filter Kecamatan</label>
                                <select id="district-filter" class="w-full rounded-md border-gray-300 shadow-sm sm:w-64">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach ($districtDocumentStats as $district)
                                        <option value="{{ $district['id'] }}">{{ $district['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button id="clear-table-filters" type="button" class="rounded bg-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300">
                                Reset Filter
                            </button>
                        </div>
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Kecamatan</th>
                                    <th>Nama KDKMP</th>
                                    @foreach ($documentTypes as $label)
                                        <th>{{ $label }}</th>
                                    @endforeach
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
