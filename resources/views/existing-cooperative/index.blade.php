<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Overlay (mobile only) -->
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>

        {{-- LEAFLET CSS --}}
        <x-slot name="style">
            <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
            <style>
                #map {
                    width: 100%;
                    height: 500px;
                    margin-top: 20px;
                    border-radius: 8px;
                    overflow: hidden;
                }
            </style>
        </x-slot>


        <x-slot name="script">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const breakdowns = @js($breakdowns);
                const districtStats = @js($districtStats);
                const palette = ['#047857', '#0ea5e9', '#f59e0b', '#8b5cf6', '#f43f5e', '#14b8a6', '#6366f1', '#84cc16'];
                const districtFilter = document.getElementById('district-filter');
                const distributionMetric = document.getElementById('distribution-metric');
                const distributionCanvas = document.getElementById('distribution-chart');
                const districtCanvas = document.getElementById('district-chart');

                const datatable = $('#crudTable').DataTable({
                    responsive: true,
                    ajax: {
                        url: '{!! url()->current() !!}',
                        data: request => {
                            request.district_id = districtFilter.value;
                        }
                    },
                    pageLength: 25,
                    order: [[0, 'desc']],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ koperasi',
                        infoEmpty: 'Belum ada data koperasi',
                        zeroRecords: 'Data tidak ditemukan',
                        paginate: {
                            previous: 'Sebelumnya',
                            next: 'Berikutnya'
                        }
                    },
                    columns: [{
                            data: 'id',
                            name: 'id',
                            width: '10%'
                        },
                        {
                            data: 'nik',
                            name: 'nik'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'form_of_cooperative',
                            name: 'form_of_cooperative'
                        },
                        {
                            data: 'type_of_cooperative',
                            name: 'type_of_cooperative'
                        },
                        {
                            data: 'management_model',
                            name: 'management_model'
                        },
                        {
                            data: 'cooperative_group',
                            name: 'cooperative_group'
                        },
                        {
                            data: 'district',
                            name: 'district.name'
                        },
                        {
                            data: 'village',
                            name: 'village.name'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            width: '15%'
                        }
                    ]
                });

                function selectDistrict(districtId) {
                    districtFilter.value = districtId || '';
                    datatable.ajax.reload();

                    const selected = districtStats.find(item => String(item.district_id) === String(districtId));
                    document.getElementById('active-district-filter').textContent = selected ?
                        `Filter: ${selected.district_name}` : 'Menampilkan semua kecamatan';
                    document.getElementById('cooperative-table-section').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }

                function renderDistribution(metric) {
                    const selected = breakdowns[metric];
                    distributionChart.data.labels = selected.items.map(item => item.label);
                    distributionChart.data.datasets[0].data = selected.items.map(item => item.count);
                    distributionChart.data.datasets[0].backgroundColor = selected.items.map((item, index) =>
                        palette[index % palette.length]);
                    distributionChart.update();
                    document.getElementById('distribution-total').textContent =
                        selected.items.reduce((total, item) => total + item.count, 0).toLocaleString('id-ID');
                }

                const distributionChart = new Chart(distributionCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: [],
                        datasets: [{
                            data: [],
                            backgroundColor: [],
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    padding: 18
                                }
                            }
                        }
                    }
                });
                renderDistribution(distributionMetric.value);
                distributionMetric.addEventListener('change', event => renderDistribution(event.target.value));

                const districtChart = new Chart(districtCanvas, {
                    type: 'bar',
                    data: {
                        labels: districtStats.map(item => item.district_name),
                        datasets: [{
                            label: 'Jumlah koperasi',
                            data: districtStats.map(item => item.cooperative_count),
                            backgroundColor: districtStats.map((item, index) => palette[index % palette.length]),
                            borderRadius: 8,
                            maxBarThickness: 26
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        onClick: (event, elements) => {
                            if (elements.length) {
                                const district = districtStats[elements[0].index];
                                if (district.district_id) selectDistrict(district.district_id);
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: context => `${context.raw.toLocaleString('id-ID')} koperasi`
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });

                districtFilter.addEventListener('change', () => selectDistrict(districtFilter.value));
                document.getElementById('clear-district-filter').addEventListener('click', () => selectDistrict(''));
                document.addEventListener('click', event => {
                    const trigger = event.target.closest('[data-filter-district]');
                    if (trigger) selectDistrict(trigger.dataset.filterDistrict);
                });
            </script>




        </x-slot>


        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Breadcrumb -->
                    <nav class="flex items-center text-sm text-gray-600 space-x-2 mb-7">
                        <a href="{{ route('dashboard') }}" class="flex items-center hover:text-green-600">
                            <i data-lucide="home" class="w-4 h-4 mr-1"></i> Home
                        </a>
                        <span>›</span>
                        <span class="text-gray-500">Master Data</span>
                        <span>›</span>
                        <span class="text-gray-500">Koperasi Existing</span>

                    </nav>

                    <div class="mb-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('existing-cooperatives.create') }}"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                            + Tambah Koperasi Existing
                        </a>
                        <a href="{{ route('cooperative-reference-values.index') }}"
                            class="rounded bg-amber-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-amber-700">
                            Kelola Referensi Koperasi
                        </a>
                        <a href="{{ route('existing-cooperatives.template') }}"
                            class="rounded bg-blue-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-blue-700">
                            Download Template Excel
                        </a>
                    </div>

                    @if (session('success'))
                        <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800" role="alert">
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

                    @if ($errors->any())
                        <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800" role="alert">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $maxDistrictCount = max(1, (int) $districtStats->max('cooperative_count'));
                    @endphp

                    <section class="mb-8">
                        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">
                                    Ringkasan Data
                                </p>
                                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                                    Dashboard Koperasi Existing
                                </h1>
                                <p class="mt-1 text-sm text-slate-500">
                                    Pantau profil, keanggotaan, dan persebaran koperasi per kecamatan.
                                </p>
                            </div>
                            <span class="rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                                Data diperbarui langsung
                            </span>
                        </div>

                        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-emerald-50 transition group-hover:scale-125"></div>
                                <div class="relative flex items-start justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-slate-500">Total Koperasi</p>
                                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                                            {{ number_format($totalCooperatives, 0, ',', '.') }}
                                        </p>
                                        <p class="mt-2 text-xs text-slate-500">Koperasi existing terdaftar</p>
                                    </div>
                                    <span class="rounded-xl bg-emerald-100 p-3 text-emerald-700">
                                        <i data-lucide="building-2" class="h-5 w-5"></i>
                                    </span>
                                </div>
                            </article>

                            <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-sky-50 transition group-hover:scale-125"></div>
                                <div class="relative flex items-start justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-slate-500">Total Anggota</p>
                                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                                            {{ number_format($totalMembers, 0, ',', '.') }}
                                        </p>
                                        <p class="mt-2 text-xs text-slate-500">Akumulasi seluruh koperasi</p>
                                    </div>
                                    <span class="rounded-xl bg-sky-100 p-3 text-sky-700">
                                        <i data-lucide="users-round" class="h-5 w-5"></i>
                                    </span>
                                </div>
                            </article>

                            <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-amber-50 transition group-hover:scale-125"></div>
                                <div class="relative flex items-start justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-slate-500">Kecamatan Terdata</p>
                                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                                            {{ number_format($districtStats->count(), 0, ',', '.') }}
                                        </p>
                                        <p class="mt-2 text-xs text-slate-500">Wilayah dengan koperasi</p>
                                    </div>
                                    <span class="rounded-xl bg-amber-100 p-3 text-amber-700">
                                        <i data-lucide="map-pinned" class="h-5 w-5"></i>
                                    </span>
                                </div>
                            </article>

                            <article class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-violet-50 transition group-hover:scale-125"></div>
                                <div class="relative flex items-start justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-slate-500">Memiliki Koordinat</p>
                                        <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                                            {{ number_format($mappedCooperatives, 0, ',', '.') }}
                                        </p>
                                        <p class="mt-2 text-xs text-slate-500">
                                            {{ $totalCooperatives > 0 ? number_format(($mappedCooperatives / $totalCooperatives) * 100, 1, ',', '.') : '0,0' }}%
                                            memiliki titik lokasi
                                        </p>
                                    </div>
                                    <span class="rounded-xl bg-violet-100 p-3 text-violet-700">
                                        <i data-lucide="map" class="h-5 w-5"></i>
                                    </span>
                                </div>
                            </article>
                        </div>

                        <div class="grid grid-cols-1 gap-5 xl:grid-cols-5">
                            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                                <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h2 class="font-bold text-slate-900">Komposisi Koperasi</h2>
                                        <p class="mt-1 text-xs text-slate-500">Pilih dimensi untuk melihat proporsi data.</p>
                                    </div>
                                    <select id="distribution-metric"
                                        class="rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm font-medium text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                        @foreach ($breakdowns as $key => $breakdown)
                                            <option value="{{ $key }}">{{ $breakdown['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="relative mx-auto h-[280px] max-w-md">
                                    <canvas id="distribution-chart" aria-label="Grafik komposisi koperasi"></canvas>
                                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center pb-10">
                                        <span class="text-xs font-medium text-slate-500">Total Data</span>
                                        <strong id="distribution-total" class="mt-1 text-2xl font-extrabold text-slate-900">0</strong>
                                    </div>
                                </div>
                            </article>

                            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-3">
                                <div class="mb-4">
                                    <h2 class="font-bold text-slate-900">Persebaran per Kecamatan</h2>
                                    <p class="mt-1 text-xs text-slate-500">Klik batang grafik untuk memfilter data koperasi.</p>
                                </div>
                                <div class="h-[340px]">
                                    <canvas id="district-chart" aria-label="Jumlah koperasi per kecamatan"></canvas>
                                </div>
                            </article>
                        </div>
                    </section>

                    <section class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                            <div>
                                <h2 class="font-bold text-slate-900">Ringkasan Data per Kecamatan</h2>
                                <p class="mt-1 text-xs text-slate-500">Klik “Lihat data” untuk menampilkan koperasi dari kecamatan tersebut.</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                {{ $districtStats->count() }} kecamatan
                            </span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-sm">
                                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Kecamatan</th>
                                        <th class="px-5 py-3 font-semibold">Jumlah Koperasi</th>
                                        <th class="px-5 py-3 font-semibold">Jumlah Anggota</th>
                                        <th class="px-5 py-3 font-semibold">Koordinat</th>
                                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($districtStats as $district)
                                        <tr class="transition hover:bg-slate-50">
                                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-800">
                                                {{ $district['district_name'] }}
                                            </td>
                                            <td class="min-w-[220px] px-5 py-3.5">
                                                <div class="flex items-center gap-3">
                                                    <span class="w-8 font-bold text-slate-800">
                                                        {{ number_format($district['cooperative_count'], 0, ',', '.') }}
                                                    </span>
                                                    <span class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                                                        <span class="block h-full rounded-full bg-emerald-500"
                                                            style="width: {{ ($district['cooperative_count'] / $maxDistrictCount) * 100 }}%"></span>
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                                {{ number_format($district['member_count'], 0, ',', '.') }} anggota
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                                {{ number_format($district['mapped_count'], 0, ',', '.') }}
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                                <button type="button" data-filter-district="{{ $district['district_id'] }}"
                                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">
                                                    Lihat data
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                                Belum ada data koperasi untuk diringkas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <form action="{{ route('existing-cooperatives.import') }}" method="POST"
                        enctype="multipart/form-data"
                        class="mb-8 flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow">
                        @csrf
                        <div class="min-w-[16rem] flex-1">
                            <label for="file_excel" class="mb-2 block font-semibold text-gray-700">
                                Upload data dari Excel
                            </label>
                            <input id="file_excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                                class="block w-full rounded border border-gray-300 p-2 text-sm">
                            <p class="mt-1 text-xs text-gray-500">
                                Gunakan ID referensi pada semua kolom referensi di sheet Referensi. Isi pasangan
                                latitude/longitude jika koordinat digunakan. Maksimal file 20 MB.
                            </p>
                        </div>
                        <button type="submit"
                            class="rounded bg-indigo-600 px-4 py-2.5 font-bold text-white hover:bg-indigo-700">
                            Upload Excel
                        </button>
                    </form>

                    <section id="cooperative-table-section" class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="font-bold text-slate-900">Data Koperasi Existing</h2>
                                <p id="active-district-filter" class="mt-1 text-xs text-slate-500">
                                    Menampilkan semua kecamatan
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <label for="district-filter" class="text-sm font-medium text-slate-600">Filter kecamatan</label>
                                <select id="district-filter"
                                    class="rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                    <option value="">Semua kecamatan</option>
                                    @foreach ($districtStats as $district)
                                        @if ($district['district_id'])
                                            <option value="{{ $district['district_id'] }}">{{ $district['district_name'] }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                <button id="clear-district-filter" type="button"
                                    class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                    Reset
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table id="crudTable" class="display cell-border w-full">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NIK</th>
                                        <th>Nama Koperasi</th>
                                        <th>Bentuk</th>
                                        <th>Jenis</th>
                                        <th>Model Pengelolaan</th>
                                        <th>Kelompok</th>
                                        <th>Kecamatan</th>
                                        <th>Desa/Kelurahan</th>
                                        <th>Aksi</th>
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
