<x-app-layout>
    <div x-data="{ open: false, uploadOpen: {{ session()->has('importErrors') || $errors->has('file_excel') ? 'true' : 'false' }} }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>

        <x-slot name="script">
            <script>
                const allSarprasStatistics = @js($sarprasStatistics);
                const districtSarprasStatistics = @js($districtSarprasStatistics);
                const districtFilter = document.getElementById('district-filter');
                const numberFormat = value => Number(value).toLocaleString('id-ID');

                const sarprasTable = $('#crudTable').DataTable({
                    responsive: true,
                    ajax: { url: '{!! url()->current() !!}' },
                    columns: [
                        { data: 'id', name: 'id', width: '8%' },
                        { data: 'cooperation_name', name: 'cooperation.name' },
                        { data: 'district_name', name: 'district_name', orderable: false, searchable: false },
                        { data: 'available_count', name: 'items', orderable: false, searchable: false },
                        { data: 'action', name: 'action', orderable: false, searchable: false, width: '18%' }
                    ]
                });

                function updateDashboard() {
                    const statistics = districtFilter.value
                        ? districtSarprasStatistics.find(district => String(district.id) === districtFilter.value)
                        : allSarprasStatistics;
                    const currentStatistics = statistics || allSarprasStatistics;
                    const itemStatistics = currentStatistics.item_stats;

                    document.querySelectorAll('[data-sarpras-summary]').forEach(row => {
                        const item = itemStatistics[row.dataset.sarprasSummary];
                        const percentage = currentStatistics.recorded_sarpras > 0
                            ? (item.available / currentStatistics.recorded_sarpras * 100).toFixed(1)
                            : '0.0';

                        row.querySelector('[data-summary-available]').textContent = numberFormat(item.available);
                        row.querySelector('[data-summary-unavailable]').textContent = numberFormat(item.unavailable);
                        row.querySelector('[data-summary-percentage]').textContent = `${percentage}%`;
                    });
                }

                districtFilter.addEventListener('change', () => {
                    updateDashboard();
                });
                updateDashboard();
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
                        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">Dashboard Sarpras KDKMP</h1>
                                <p class="mt-1 text-sm text-gray-600">Ringkasan pendataan dan ketersediaan sarana prasarana KDKMP.</p>
                            </div>
                            <div>
                                <label for="district-filter" class="mb-1 block text-sm font-medium text-gray-700">Kecamatan</label>
                                <select id="district-filter" class="w-full rounded-md border-gray-300 shadow-sm sm:w-64">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}">{{ $district->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <article class="mt-5 overflow-hidden rounded-lg bg-white p-5 shadow">
                            <div class="mb-4">
                                <h2 class="text-lg font-semibold text-gray-800">Ringkasan Jumlah Sarpras per Item</h2>
                                <p class="mt-1 text-sm text-gray-500">Jumlah KDKMP terdata yang memiliki atau belum memiliki tiap item pada kecamatan terpilih.</p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                                        <tr>
                                            <th class="px-4 py-3">Jenis Sarpras</th>
                                            <th class="px-4 py-3 text-right">Ada</th>
                                            <th class="px-4 py-3 text-right">Belum Ada</th>
                                            <th class="px-4 py-3 text-right">Persentase Ada</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($sarprasItems as $key => $label)
                                            <tr data-sarpras-summary="{{ $key }}">
                                                <td class="px-4 py-3 text-gray-800">{{ $label }}</td>
                                                <td data-summary-available class="px-4 py-3 text-right font-semibold text-emerald-700">0</td>
                                                <td data-summary-unavailable class="px-4 py-3 text-right font-semibold text-amber-700">0</td>
                                                <td data-summary-percentage class="px-4 py-3 text-right text-gray-700">0%</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>

                    <div class="mb-10 flex flex-wrap gap-3">
                        @can('cooperation-sarpras.create')
                            <a href="{{ route('cooperation-sarpras.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                                + Tambah Sarpras
                            </a>
                            <button type="button" @click="uploadOpen = true" class="rounded bg-emerald-700 px-4 py-3 font-bold text-white shadow-lg hover:bg-emerald-800">
                                Upload Excel
                            </button>
                        @endcan
                        @can('cooperation-sarpras.view')
                            <a href="{{ route('cooperation-sarpras.export') }}" class="rounded bg-blue-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-blue-700">
                                Export Excel
                            </a>
                            <a href="{{ route('cooperation-sarpras.template') }}" class="rounded bg-indigo-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-indigo-700">
                                Download Template
                            </a>
                        @endcan
                    </div>

                    <div x-cloak x-show="uploadOpen" @keydown.escape.window="uploadOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="sarpras-upload-title">
                        <div @click.outside="uploadOpen = false" class="w-full max-w-xl rounded-lg bg-white p-6 shadow-xl">
                            <div class="mb-4 flex items-start justify-between gap-4">
                                <div>
                                    <h2 id="sarpras-upload-title" class="text-xl font-bold text-gray-800">Upload Data Sarpras KDKMP</h2>
                                    <p class="mt-1 text-sm text-gray-600">Cocokkan data menggunakan nama KDKMP sesuai yang terdaftar.</p>
                                </div>
                                <button type="button" @click="uploadOpen = false" class="text-2xl leading-none text-gray-500 hover:text-gray-800" aria-label="Tutup">&times;</button>
                            </div>
                            <p class="mb-4 rounded bg-blue-50 p-3 text-sm text-blue-800">
                                Isi setiap item dengan <strong>Ada</strong> atau <strong>Belum Ada</strong>.
                                Jika ada satu baris tidak valid atau KDKMP tidak ditemukan, seluruh file tidak disimpan.
                            </p>
                            @if ($errors->has('file_excel'))
                                <p class="mb-4 text-sm text-red-700">{{ $errors->first('file_excel') }}</p>
                            @endif
                            <form action="{{ route('cooperation-sarpras.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="sarpras-file-excel" class="mb-2 block text-sm font-semibold text-gray-700">Pilih file Excel</label>
                                <input id="sarpras-file-excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required class="mb-5 block w-full rounded border border-gray-300 p-2 text-sm">
                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="uploadOpen = false" class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">Batal</button>
                                    <button type="submit" class="rounded bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800">Proses Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <div class="mb-3">
                            <h2 class="text-lg font-semibold text-gray-800">Data Sarpras KDKMP</h2>
                            <p class="mt-1 text-sm text-gray-500">Gunakan pencarian dan pengurutan bawaan DataTables.</p>
                        </div>
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama KDKMP</th>
                                    <th>Kecamatan</th>
                                    <th>Item Tersedia</th>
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
