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
            <script>
                $('#crudTable').DataTable({
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    pageLength: 10,
                    order: [[0, 'desc']],
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ koperasi',
                        infoEmpty: 'Belum ada data koperasi',
                        zeroRecords: 'Koperasi tidak ditemukan',
                        emptyTable: 'Belum ada data koperasi',
                        processing: 'Memuat data...',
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
                            data: 'id',
                            name: 'id',
                            width: '64px'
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
                            data: 'location',
                            name: 'location',
                            orderable: false
                        },
                        {
                            data: 'number_of_member',
                            name: 'number_of_member',
                            className: 'text-right',
                            orderable: false
                        },
                        {
                            data: 'principal_saving',
                            name: 'principal_saving',
                            className: 'text-right',
                            orderable: false
                        },
                        {
                            data: 'mandatory_saving',
                            name: 'mandatory_saving',
                            className: 'text-right',
                            orderable: false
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
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <script>
                // ==== INISIALISASI PETA ====
                var map = L.map('map').setView([-3.4126, 119.3435], 10);

                // ==== BASEMAPS ====
                var googleHybrid = L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                    maxZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                }).addTo(map);

                var googleStreets = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                    maxZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
                });

                var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                });

                var baseMaps = {
                    "OpenStreetMap": osm,
                    "Google Streets": googleStreets,
                    "Google Hybrid": googleHybrid,
                };

                // ==== DATA DARI BACKEND ====
                var cooperations = @json($locations);
                var villages = @json($villages);
                var districts = @json($districts);

                // ==== LAYER SEBARAN KOPERASI ====
                var coopLayer = L.layerGroup();

                var customIcon = L.icon({
                    iconUrl: '/images/icon-marker.png',
                    iconSize: [80, 60],
                    iconAnchor: [40, 60],
                    popupAnchor: [0, -32]
                });

                var escapeHtml = function(value) {
                    return String(value ?? '-').replace(/[&<>"']/g, function(character) {
                        return {
                            '&': '&amp;',
                            '<': '&lt;',
                            '>': '&gt;',
                            '"': '&quot;',
                            "'": '&#039;'
                        }[character];
                    });
                };

                cooperations.forEach(function(coop) {
                    if (coop.latitude && coop.longtitude) {
                        var lat = parseFloat(coop.latitude);
                        var lng = parseFloat(coop.longtitude);
                        var mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
                        var imageUrl = 'https://placehold.co/600x400.png';
                        var safeSubdomain = /^https?:\/\//i.test(coop.subdomain || '') ?
                            escapeHtml(coop.subdomain) :
                            '#';

                        var popupContent = `
                <div class="max-w-[260px] bg-white shadow-lg rounded-xl overflow-hidden">
                    <img src="${imageUrl}" alt="${escapeHtml(coop.name)}" class="w-full h-32 object-cover">
                    <div class="p-3 max-h-48 overflow-y-auto">
                        <h3 class="text-lg font-semibold mb-1">${escapeHtml(coop.name)}</h3>
                        <p class="text-sm text-gray-600 mb-1"><b>Ketua:</b> ${escapeHtml(coop.leader_name)}</p>
                        <p class="text-sm text-gray-600 mb-1"><b>Alamat:</b> ${escapeHtml(coop.full_address)}</p>
                        <p class="text-sm text-gray-600 mb-1"><b>Telepon:</b> ${escapeHtml(coop.phone)}</p>
                        <p class="text-sm text-gray-600 mb-1"><b>Email:</b> ${escapeHtml(coop.email)}</p>
                        <p class="text-sm text-gray-600 mb-1"><b>NIB:</b> ${coop.nib ? 'Ada' : 'Tidak Ada'}</p>
                        <div class="mt-2 flex justify-between">
                            <a href="${safeSubdomain}" target="_blank" rel="noopener noreferrer" class="text-blue-600 text-xs font-semibold hover:underline">Detail</a>
                            <a href="${mapsUrl}" target="_blank" class="text-green-600 text-xs font-semibold hover:underline">Kunjungi di Maps</a>
                        </div>
                    </div>
                </div>`;

                        L.marker([lat, lng], {
                                icon: customIcon
                            })
                            .bindPopup(popupContent)
                            .addTo(coopLayer);
                    }
                });

                // ==== LAYER GEOJSON DESA ====
                var villageLayer = L.layerGroup();

                villages.forEach(function(v) {
                    if (v.geojson) {
                        try {
                            var gj = JSON.parse(v.geojson);
                            var layer = L.geoJSON(gj, {
                                style: {
                                    color: '#1E90FF',
                                    weight: 1,
                                    fillColor: '#ADD8E6',
                                    fillOpacity: 0.3
                                }
                            }).bindPopup(`<strong>${v.type} ${v.name}</strong>`);
                            layer.addTo(villageLayer);
                        } catch (e) {
                            console.error("GeoJSON tidak valid untuk desa:", v.name);
                        }
                    }
                });

                // ==== LAYER GEOJSON KECAMATAN ====
                var districtLayer = L.layerGroup();

                districts.forEach(function(d) {
                    if (d.geojson) {
                        try {
                            var gj = JSON.parse(d.geojson);
                            var layer = L.geoJSON(gj, {
                                style: {
                                    color: '#FF6600',
                                    weight: 2,
                                    fillColor: '#FFA500',
                                    fillOpacity: 0.1
                                }
                            }).bindPopup(`<strong>Kecamatan ${d.name}</strong>`);
                            layer.addTo(districtLayer);
                        } catch (e) {
                            console.error("GeoJSON tidak valid untuk kecamatan:", d.name);
                        }
                    }
                });

                // ==== TAMBAHKAN KE PETA ====
                coopLayer.addTo(map);
                // villageLayer.addTo(map);
                // districtLayer.addTo(map);

                // ==== CONTROL LAYERS ====
                var overlayMaps = {
                    "Sebaran Koperasi": coopLayer,
                    "Batas Desa": villageLayer,
                    "Batas Kecamatan": districtLayer
                };

                L.control.layers(baseMaps, overlayMaps, {
                    collapsed: false
                }).addTo(map);

                // ==== FIT BOUNDS ====
                var validCoords = cooperations
                    .filter(c => c.latitude && c.longtitude)
                    .map(c => [parseFloat(c.latitude), parseFloat(c.longtitude)]);

                if (validCoords.length > 0) {
                    map.fitBounds(L.latLngBounds(validCoords));
                } else {
                    map.setView([-3.4126, 119.3435], 10);
                }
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
                                    <th class="px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">ID</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Nama Koperasi</th>
                                    <th class="px-3 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Wilayah</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Anggota</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Simpanan Pokok</th>
                                    <th class="px-3 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Simpanan Wajib</th>
                                    <th class="px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Status Verval</th>
                                    <th class="px-3 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Aksi</th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </section>

                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                        <div class="mb-4">
                            <h2 class="text-lg font-bold text-slate-900">Peta Sebaran Koperasi</h2>
                            <p class="mt-1 text-sm text-slate-500">Sebanyak {{ number_format($mappedCooperations, 0, ',', '.') }} koperasi memiliki koordinat.</p>
                        </div>
                        <div id="map"></div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
