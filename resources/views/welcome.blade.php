<x-guest-layout>
    <x-slot name="style">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            #command-map {
                height: min(68vh, 680px);
                min-height: 420px;
                border-radius: 1rem;
                z-index: 0;
            }

            #command-map:fullscreen {
                width: 100vw;
                height: 100vh !important;
                max-height: 100vh;
                border-radius: 0;
            }

            .leaflet-bar[aria-label*="layar penuh"] {
                display: grid;
                place-items: center;
                padding: 0;
                border: 0;
                color: #0f172a;
                box-shadow: 0 1px 5px rgba(15, 23, 42, .45);
            }

            .leaflet-popup-content {
                margin: 12px;
            }

            #cooperative-cards-track {
                scrollbar-width: none;
            }

            #cooperative-cards-track::-webkit-scrollbar {
                display: none;
            }

            @media (max-width: 640px) {
                #command-map {
                    height: 58vh;
                    min-height: 360px;
                }

                #cooperation-table,
                #cooperation-table tbody {
                    display: block;
                    width: 100%;
                }

                #cooperation-table thead {
                    display: none;
                }

                #cooperation-table tbody > tr {
                    display: block;
                }

                #cooperation-table tbody > tr > td {
                    display: block;
                }

                #cooperation-table tbody > tr[hidden] {
                    display: none !important;
                }

                #cooperation-table tbody > tr[data-cooperation-row] {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: .75rem;
                    margin-bottom: .75rem;
                    padding: .75rem;
                    border: 1px solid #e2e8f0;
                    border-radius: .75rem;
                    background: white;
                }

                #cooperation-table tbody > tr[data-cooperation-row] > td {
                    display: flex;
                    min-width: 0;
                    flex-direction: column;
                    gap: .25rem;
                    padding: 0;
                    overflow-wrap: anywhere;
                    white-space: normal;
                }

                #cooperation-table tbody > tr[data-cooperation-row] > td::before {
                    color: #64748b;
                    font-size: .7rem;
                    font-weight: 700;
                    text-transform: uppercase;
                }

                #cooperation-table tbody > tr[data-cooperation-row] > td[data-label]::before {
                    content: attr(data-label);
                }

                #cooperation-table tbody > tr[data-cooperation-row] > td:nth-child(1),
                #cooperation-table tbody > tr[data-cooperation-row] > td:nth-child(2),
                #cooperation-table tbody > tr[data-cooperation-row] > td:nth-child(5) {
                    grid-column: 1 / -1;
                }

                #cooperation-table tbody > tr[data-cooperation-detail] > td {
                    display: block;
                    padding: .75rem;
                }
            }
        </style>
    </x-slot>

    <x-slot name="script">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            (() => {
                const cooperationPoints = @js($cooperationPoints);
                const existingPoints = @js($existingCooperativePoints);
                const cooperativeCards = [
                    ...cooperationPoints.map(point => ({
                        ...point,
                        type: 'Koperasi Merah Putih',
                        leader: point.leader
                    })),
                    ...existingPoints.map(point => ({
                        ...point,
                        type: 'Koperasi Existing',
                        leader: point.chairperson
                    }))
                ];
                const cooperationStats = @js($cooperationStats);
                const cooperationDashboardRows = @js($cooperationDashboardRows);
                const cooperationDashboardStats = @js($cooperationDashboardStats);
                const cooperationVervalStats = @js($cooperationVervalStats);
                const cooperationGeraiStats = @js($cooperationGeraiStats);
                const cooperationAdministrationStats = @js($cooperationAdministrationStats);
                const cooperationSarprasStats = @js($cooperationSarprasStats);
                const existingStats = @js($existingCooperativeStats);
                const existingStatusStats = @js($existingCooperativeStatusStats);
                const existingBreakdowns = @js($existingCooperativeBreakdowns);
                const existingDistrictStats = @js($existingCooperativeDistrictStats);
                const existingDistrictBreakdowns = @js($existingCooperativeDistrictBreakdowns);
                const existingRows = @js($existingCooperativeRows);
                const existingStatusOrder = ['Aktif & Sehat', 'Aktif', 'Tidak Aktif'];
                const activityStats = @js($businessActivityStats);
                const chartPalette = ['#047857', '#0ea5e9', '#f59e0b', '#8b5cf6', '#f43f5e', '#14b8a6', '#6366f1', '#84cc16'];
                const cooperationChartPalette = ['#e11d48', '#0ea5e9', '#f59e0b', '#8b5cf6', '#14b8a6', '#6366f1', '#84cc16', '#f97316'];
                const villageBoundaries = @js($villages);
                const districtBoundaries = @js($districts);
                const cooperationMarkerUrl = @js(asset('images/icon-marker.png'));
                const cooperativeLogoUrl = @js(asset('images/logo.png'));
                const existingLogoUrl = @js(asset('images/icon-existing-cooperative.png'));
                const center = [-3.4126, 119.3435];
                const map = L.map('command-map', {
                    zoomControl: true,
                    scrollWheelZoom: true
                }).setView(center, 10);

                const googleHybrid = L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                    maxZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                    attribution: '&copy; Google'
                });
                const googleStreets = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                    maxZoom: 20,
                    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                    attribution: '&copy; Google'
                });
                const openStreetMap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                });
                const baseLayers = {
                    'Google Hybrid': googleHybrid,
                    'Google Streets': googleStreets,
                    'OpenStreetMap': openStreetMap
                };
                googleHybrid.addTo(map);

                const cooperationLayer = L.layerGroup();
                const existingLayer = L.layerGroup();
                const villageLayer = L.layerGroup();
                const districtLayer = L.layerGroup();
                const searchablePoints = [];
                const cooperationIcon = L.icon({
                    iconUrl: cooperationMarkerUrl,
                    iconSize: [42, 48],
                    iconAnchor: [21, 46],
                    popupAnchor: [0, -42]
                });
                const existingIcon = L.icon({
                    iconUrl: existingLogoUrl,
                    iconSize: [32, 40],
                    iconAnchor: [16, 40],
                    popupAnchor: [0, -40]
                });

                const FullscreenControl = L.Control.extend({
                    options: {
                        position: 'topleft'
                    },
                    onAdd() {
                        const button = L.DomUtil.create('button', 'leaflet-bar');
                        button.type = 'button';
                        button.setAttribute('aria-label', 'Tampilkan peta layar penuh');
                        button.title = 'Tampilkan peta layar penuh';
                        button.style.width = '34px';
                        button.style.height = '34px';
                        button.style.backgroundColor = '#fff';
                        button.style.cursor = 'pointer';
                        button.style.borderRadius = '4px';
                        button.innerHTML =
                            '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

                        L.DomEvent.disableClickPropagation(button);
                        L.DomEvent.on(button, 'click', event => {
                            L.DomEvent.preventDefault(event);
                            const mapElement = map.getContainer();

                            if (document.fullscreenElement === mapElement) {
                                document.exitFullscreen().catch(error => {
                                    console.error('Gagal keluar dari mode layar penuh peta.',
                                        error);
                                });
                            } else if (document.fullscreenEnabled && mapElement.requestFullscreen) {
                                mapElement.requestFullscreen().catch(error => {
                                    console.error('Gagal menampilkan peta layar penuh.', error);
                                });
                            } else {
                                console.error('Mode layar penuh tidak didukung oleh browser ini.');
                            }
                        });

                        document.addEventListener('fullscreenchange', () => {
                            const isFullscreen = document.fullscreenElement === map.getContainer();
                            button.setAttribute(
                                'aria-label',
                                isFullscreen ? 'Keluar dari layar penuh' : 'Tampilkan peta layar penuh'
                            );
                            button.title = isFullscreen ? 'Keluar dari layar penuh' :
                                'Tampilkan peta layar penuh';
                            window.setTimeout(() => map.invalidateSize(), 100);
                        });

                        return button;
                    }
                });
                new FullscreenControl().addTo(map);

                function validCoordinates(point) {
                    if (
                        point.latitude === null || point.latitude === '' ||
                        point.longitude === null || point.longitude === ''
                    ) {
                        return null;
                    }

                    const latitude = Number(point.latitude);
                    const longitude = Number(point.longitude);

                    if (
                        !Number.isFinite(latitude) || !Number.isFinite(longitude) ||
                        latitude < -90 || latitude > 90 ||
                        longitude < -180 || longitude > 180
                    ) {
                        return null;
                    }

                    return [latitude, longitude];
                }

                function createPopup(point, rows, coordinates, profileUrl = null) {
                    const popup = document.createElement('div');
                    popup.className = 'w-64 overflow-hidden rounded-xl bg-white';

                    const photos = Array.isArray(point.photos) && point.photos.length ?
                        point.photos : [cooperativeLogoUrl];
                    const imageFrame = document.createElement('div');
                    imageFrame.className = 'relative h-36 bg-gray-100';
                    const image = document.createElement('img');
                    image.className = 'h-full w-full object-cover';
                    image.addEventListener('error', () => {
                        image.src = cooperativeLogoUrl;
                    }, {
                        once: true
                    });
                    imageFrame.appendChild(image);

                    if (photos.length > 1) {
                        let activePhoto = 0;
                        const photoCount = document.createElement('span');
                        photoCount.className =
                            'absolute bottom-2 right-2 rounded-full bg-black/60 px-2 py-1 text-xs font-semibold text-white';

                        const showPhoto = () => {
                            image.src = photos[activePhoto];
                            image.alt = `Foto ${point.name || 'koperasi'} ${activePhoto + 1} dari ${photos.length}`;
                            photoCount.textContent = `${activePhoto + 1} / ${photos.length}`;
                        };

                        const createPhotoButton = (label, symbol, position, step) => {
                            const button = document.createElement('button');
                            button.type = 'button';
                            button.setAttribute('aria-label', label);
                            button.className =
                                'absolute top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-lg font-bold text-slate-800 shadow hover:bg-white';
                            button.style[position] = '0.5rem';
                            button.textContent = symbol;
                            button.addEventListener('click', () => {
                                activePhoto = (activePhoto + step + photos.length) % photos.length;
                                showPhoto();
                            });
                            imageFrame.appendChild(button);
                        };

                        createPhotoButton('Gambar sebelumnya', '‹', 'left', -1);
                        createPhotoButton('Gambar berikutnya', '›', 'right', 1);
                        imageFrame.appendChild(photoCount);
                        showPhoto();
                    } else {
                        image.src = photos[0];
                        image.alt = `Foto ${point.name || 'koperasi'}`;
                    }

                    popup.appendChild(imageFrame);

                    const content = document.createElement('div');
                    content.className = 'p-3';
                    const title = document.createElement('h3');
                    title.className = 'mb-2 text-base font-bold text-gray-900';
                    title.textContent = point.name || 'Nama koperasi belum diisi';
                    content.appendChild(title);

                    rows.forEach(([label, value]) => {
                        const row = document.createElement('p');
                        row.className = 'mb-1 text-xs leading-relaxed text-gray-600';
                        const strong = document.createElement('strong');
                        strong.textContent = `${label}: `;
                        const displayValue = value === null || value === undefined || value === '' ?
                            '-' :
                            String(value);
                        row.append(strong, document.createTextNode(displayValue));
                        content.appendChild(row);
                    });

                    if (profileUrl) {
                        const profileLink = document.createElement('a');
                        profileLink.href = profileUrl;
                        profileLink.className =
                            'mt-3 inline-flex text-xs font-semibold text-green-700 hover:underline';
                        profileLink.textContent = 'Lihat Profil Koperasi';
                        content.appendChild(profileLink);
                    }

                    const mapsLink = document.createElement('a');
                    mapsLink.href = `https://www.google.com/maps?q=${coordinates[0]},${coordinates[1]}`;
                    mapsLink.target = '_blank';
                    mapsLink.rel = 'noopener noreferrer';
                    mapsLink.className = 'mt-3 inline-flex text-xs font-semibold text-green-700 hover:underline';
                    mapsLink.textContent = 'Buka lokasi di Google Maps';
                    content.appendChild(mapsLink);
                    popup.appendChild(content);

                    return popup;
                }

                function addCooperationMarkers() {
                    cooperationPoints.forEach(point => {
                        const coordinates = validCoordinates(point);
                        if (!coordinates) return;

                        const popup = createPopup(point, [
                            ['Ketua Pengurus', point.leader],
                            ['Status Verval', point.statusVerval],
                            ['Desa', point.village],
                            ['Kecamatan', point.district],
                            ['Alamat', point.address]
                        ], coordinates, point.profileUrl);

                        const marker = L.marker(coordinates, {
                                icon: cooperationIcon
                            })
                            .bindPopup(popup)
                            .addTo(cooperationLayer);
                        searchablePoints.push({
                            mode: 'cooperation',
                            marker,
                            coordinates,
                            name: point.name,
                            details: [point.village, point.district, point.address, point.leader]
                        });
                    });
                }

                function addExistingMarkers() {
                    existingPoints.forEach(point => {
                        const coordinates = validCoordinates(point);
                        if (!coordinates) return;

                        const popup = createPopup(point, [
                            ['Ketua Pengurus', point.chairperson],
                            ['Status Koperasi', point.status],
                            ['Jenis Koperasi', point.type],
                            ['Jumlah Anggota', point.members],
                            ['Kegiatan Usaha', point.businessActivity],
                            ['Alamat', point.address],
                            ['Desa / Kecamatan', [point.village, point.district].filter(Boolean).join(
                                ' / ')]
                        ], coordinates);

                        const marker = L.marker(coordinates, {
                                icon: existingIcon
                            })
                            .bindPopup(popup)
                            .addTo(existingLayer);
                        searchablePoints.push({
                            mode: 'existing',
                            marker,
                            coordinates,
                            name: point.name,
                            details: [
                                point.village,
                                point.district,
                                point.address,
                                point.chairperson,
                                point.status,
                                point.type,
                                point.businessActivity
                            ]
                        });
                    });
                }

                function addBoundaryLayer(records, targetLayer, style, getLabel) {
                    records.forEach(record => {
                        if (!record.geojson) return;

                        try {
                            const geojson = typeof record.geojson === 'string' ?
                                JSON.parse(record.geojson) :
                                record.geojson;
                            const popup = document.createElement('span');
                            popup.textContent = getLabel(record);

                            L.geoJSON(geojson, {
                                    style
                                })
                                .bindPopup(popup)
                                .addTo(targetLayer);
                        } catch (error) {
                            console.error(`GeoJSON batas wilayah ${record.name} tidak valid.`, error);
                        }
                    });
                }

                addBoundaryLayer(
                    villageBoundaries,
                    villageLayer, {
                        color: '#2563eb',
                        weight: 1,
                        fillColor: '#93c5fd',
                        fillOpacity: 0.16
                    },
                    village => `${village.type || 'Desa/Kelurahan'} ${village.name}`
                );
                addBoundaryLayer(
                    districtBoundaries,
                    districtLayer, {
                        color: '#f97316',
                        weight: 2,
                        fillColor: '#fdba74',
                        fillOpacity: 0.08
                    },
                    district => `Kecamatan ${district.name}`
                );

                L.control.layers(baseLayers, {
                    'Batas Desa / Kelurahan': villageLayer,
                    'Batas Kecamatan': districtLayer
                }, {
                    collapsed: false
                }).addTo(map);

                function escapeHtml(value) {
                    return String(value).replace(/[&<>"']/g, character => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    })[character]);
                }

                function statisticCard(label, value, icon, color, format = 'number') {
                    const displayValue = format === 'currency' ?
                        `Rp ${Number(value || 0).toLocaleString('id-ID')}` :
                        Number(value || 0).toLocaleString('id-ID');
                    const valueSize = format === 'currency' ? 'text-xl sm:text-2xl' : 'text-3xl';

                    return `
                        <article class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">${escapeHtml(label)}</p>
                                    <p class="mt-2 ${valueSize} break-words font-extrabold tracking-tight text-slate-900">${escapeHtml(displayValue)}</p>
                                </div>
                                <span class="grid h-11 w-11 place-items-center rounded-xl ${color} text-lg">${icon}</span>
                            </div>
                        </article>`;
                }

                const statsContainer = document.getElementById('statistics-grid');
                const cooperationDashboardSection = document.getElementById('cooperation-dashboard');
                const activitySection = document.getElementById('activity-breakdown');
                const existingDashboardSection = document.getElementById('existing-dashboard');
                const activeModeLabel = document.getElementById('active-mode-label');
                const activeModeLabelCopy = document.getElementById('active-mode-label-copy');
                const statisticsDescription = document.getElementById('statistics-description');
                const mapCount = document.getElementById('map-count');
                const toggleButtons = document.querySelectorAll('[data-map-mode]');
                let compositionChart = null;
                let districtChart = null;
                let cooperationDistrictChart = null;
                let cooperationDistrictChartStats = [];
                let existingTableInitialized = false;
                let cooperationTableInitialized = false;

                function getCooperationDistrictStats(filters = {}) {
                    const districtStats = new Map();

                    cooperationDashboardRows.forEach(cooperative => {
                        if ((filters.sarpras && cooperative.sarpras_filter !== filters.sarpras) ||
                            (filters.verval && cooperative.status_verval !== filters.verval) ||
                            (filters.gerai && cooperative.gerai_status !== filters.gerai) ||
                            (filters.administration &&
                                cooperative.administration_filter !== filters.administration)) {
                            return;
                        }

                        const districtId = String(cooperative.district_id ?? '__empty');
                        if (!districtStats.has(districtId)) {
                            districtStats.set(districtId, {
                                id: districtId,
                                name: cooperative.district,
                                count: 0
                            });
                        }
                        districtStats.get(districtId).count += 1;
                    });

                    return Array.from(districtStats.values())
                        .sort((first, second) => first.name.localeCompare(second.name, 'id-ID'));
                }

                function applyCooperationFilters() {
                    const filters = {
                        district: document.getElementById('cooperation-filter-district').value,
                        verval: document.getElementById('cooperation-filter-verval').value,
                        manager: document.getElementById('cooperation-filter-manager').value,
                        gerai: document.getElementById('cooperation-filter-gerai').value,
                        rat: document.getElementById('cooperation-filter-rat').value,
                        administration: document.getElementById('cooperation-filter-administration').value,
                        sarpras: document.getElementById('cooperation-filter-sarpras').value,
                        administrationItem: document.getElementById('cooperation-filter-administration-item').value,
                        sarprasItem: document.getElementById('cooperation-filter-sarpras-item').value,
                        search: document.getElementById('cooperation-table-search').value.trim().toLocaleLowerCase('id-ID')
                    };
                    let visibleCount = 0;

                    document.querySelectorAll('#cooperation-table-body tr[data-cooperation-row]').forEach(row => {
                        const cooperative = row.cooperativeDashboardData;
                        const matches = (!filters.district ||
                                String(cooperative.district_id ?? '__empty') === filters.district) &&
                            (!filters.verval || cooperative.status_verval === filters.verval) &&
                            (!filters.manager || cooperative.manager_filter === filters.manager) &&
                            (!filters.gerai || cooperative.gerai_status === filters.gerai) &&
                            (!filters.rat || cooperative.rat_filter === filters.rat) &&
                            (!filters.administration || cooperative.administration_filter === filters.administration) &&
                            (!filters.sarpras || cooperative.sarpras_filter === filters.sarpras) &&
                            (!filters.administrationItem || cooperative.administration_items.some(item =>
                                item.key === filters.administrationItem && item.available)) &&
                            (!filters.sarprasItem || cooperative.sarpras_items.some(item =>
                                item.key === filters.sarprasItem && item.available)) &&
                            (!filters.search || JSON.stringify(cooperative).toLocaleLowerCase('id-ID')
                                .includes(filters.search));

                        row.hidden = !matches;
                        row.cooperativeDetailRow.hidden = !matches || !row.cooperativeDetailsExpanded;
                        if (matches) visibleCount += 1;
                    });

                    document.getElementById('cooperation-table-count').textContent =
                        `${visibleCount.toLocaleString('id-ID')} dari ${cooperationDashboardRows.length.toLocaleString('id-ID')} koperasi`;
                    updateCooperationDistrictChart(filters);
                }

                function updateCooperationDistrictChart(filters) {
                    if (!cooperationDistrictChart) return;

                    cooperationDistrictChartStats = getCooperationDistrictStats(filters);
                    cooperationDistrictChart.data.labels = cooperationDistrictChartStats.map(item => item.name);
                    cooperationDistrictChart.data.datasets[0].data =
                        cooperationDistrictChartStats.map(item => item.count);
                    document.getElementById('cooperation-district-chart-empty').style.display =
                        cooperationDistrictChartStats.length > 0 ? 'none' : 'flex';
                    cooperationDistrictChart.update();
                }

                const persistentCountLabelsPlugin = {
                    id: 'persistentCountLabels',
                    afterDatasetsDraw(chart) {
                        const context = chart.ctx;
                        context.save();
                        context.font = '600 12px sans-serif';
                        context.textBaseline = 'middle';

                        chart.data.datasets.forEach((dataset, datasetIndex) => {
                            chart.getDatasetMeta(datasetIndex).data.forEach((element, index) => {
                                const rawValue = dataset.data[index];
                                if (rawValue === null || rawValue === undefined) return;

                                const label = Number(rawValue).toLocaleString('id-ID');
                                if (chart.config.type === 'bar' && chart.options.indexAxis === 'y') {
                                    const bar = element.getProps(['x', 'y', 'base'], true);
                                    const barWidth = Math.abs(bar.x - bar.base);
                                    const textWidth = context.measureText(label).width;
                                    context.textAlign = barWidth > textWidth + 12 ? 'right' : 'left';
                                    context.fillStyle = barWidth > textWidth + 12 ? '#ffffff' : '#334155';
                                    context.fillText(
                                        label,
                                        barWidth > textWidth + 12 ? bar.x - 6 : bar.x + 6,
                                        bar.y
                                    );
                                }
                            });
                        });

                        context.restore();
                    }
                };

                function appendCooperationDetails(container, groups) {
                    const grid = document.createElement('div');
                    grid.className = 'grid gap-4 sm:grid-cols-2 xl:grid-cols-3';

                    groups.forEach(group => {
                        const section = document.createElement('section');
                        section.className = 'rounded-xl border border-slate-200 bg-white p-4';
                        const heading = document.createElement('h4');
                        heading.className = 'mb-3 text-sm font-extrabold text-slate-800';
                        heading.textContent = group.title;
                        section.appendChild(heading);

                        if (!group.items.length) {
                            const empty = document.createElement('p');
                            empty.className = 'text-xs text-slate-500';
                            empty.textContent = 'Belum ada data.';
                            section.appendChild(empty);
                        } else {
                            const list = document.createElement('dl');
                            list.className = 'space-y-2';
                            group.items.forEach(item => {
                                const entry = document.createElement('div');
                                entry.className = 'flex items-start justify-between gap-3 border-b border-slate-100 pb-2 last:border-0 last:pb-0';
                                const label = document.createElement('dt');
                                label.className = 'text-xs text-slate-500';
                                label.textContent = item.label;
                                const value = document.createElement('dd');
                                value.className = 'max-w-[60%] break-words text-right text-xs font-semibold text-slate-700';
                                value.textContent = item.value;
                                entry.append(label, value);
                                list.appendChild(entry);
                            });
                            section.appendChild(list);
                        }

                        grid.appendChild(section);
                    });

                    container.replaceChildren(grid);
                }

                function createCooperationTableRow(cooperative, rowNumber) {
                    const row = document.createElement('tr');
                    row.dataset.cooperationRow = 'true';
                    row.className = 'border-b border-slate-100 align-top hover:bg-rose-50/40';
                    row.cooperativeDashboardData = cooperative;
                    const values = [
                        rowNumber,
                        cooperative.name,
                        cooperative.leader,
                        cooperative.manager_name,
                    ];
                    const labels = ['Nomor Urut', 'Nama Koperasi', 'Ketua', 'Manager'];

                    values.forEach((value, index) => {
                        const cell = document.createElement('td');
                        cell.className = 'px-3 py-3 text-xs text-slate-700';
                        cell.dataset.label = labels[index];
                        if (index === 1 && cooperative.profile_url) {
                            const link = document.createElement('a');
                            link.href = cooperative.profile_url;
                            link.className = 'break-words font-bold text-rose-700 hover:text-rose-900';
                            link.textContent = value || 'Nama belum diisi';
                            cell.appendChild(link);
                        } else {
                            cell.textContent = value;
                        }
                        row.appendChild(cell);
                    });

                    const detailCell = document.createElement('td');
                    detailCell.className = 'px-3 py-3 text-xs';
                    detailCell.dataset.label = 'Aksi';
                    const toggle = document.createElement('button');
                    toggle.type = 'button';
                    toggle.className = 'whitespace-nowrap rounded-lg border border-rose-200 px-3 py-2 font-bold text-rose-700 transition hover:bg-rose-50';
                    toggle.textContent = 'Lihat detail';
                    toggle.setAttribute('aria-expanded', 'false');

                    const detailRow = document.createElement('tr');
                    detailRow.dataset.cooperationDetail = 'true';
                    detailRow.hidden = true;
                    const detailCellContent = document.createElement('td');
                    detailCellContent.colSpan = 5;
                    detailCellContent.className = 'bg-slate-50 p-4';
                    detailRow.appendChild(detailCellContent);
                    row.cooperativeDetailRow = detailRow;
                    row.cooperativeDetailsExpanded = false;

                    toggle.addEventListener('click', () => {
                        row.cooperativeDetailsExpanded = !row.cooperativeDetailsExpanded;
                        toggle.setAttribute('aria-expanded', String(row.cooperativeDetailsExpanded));
                        toggle.textContent = row.cooperativeDetailsExpanded ? 'Tutup detail' : 'Lihat detail';
                        detailRow.hidden = !row.cooperativeDetailsExpanded;
                        if (row.cooperativeDetailsExpanded && !detailCellContent.childElementCount) {
                            appendCooperationDetails(detailCellContent, cooperative.details);
                        }
                    });
                    detailCell.appendChild(toggle);
                    row.appendChild(detailCell);
                    return [row, detailRow];
                }

                function initializeCooperationTable() {
                    if (cooperationTableInitialized) return;

                    const filters = [
                        ['cooperation-filter-district', 'Semua kecamatan'],
                        ['cooperation-filter-administration-item', 'Semua dokumen'],
                        ['cooperation-filter-sarpras-item', 'Semua sarpras']
                    ];
                    const addOption = (select, value, label) => {
                        const option = document.createElement('option');
                        option.value = value;
                        option.textContent = label;
                        select.appendChild(option);
                    };
                    const seenDistricts = new Set();
                    cooperationDashboardRows.forEach(cooperative => {
                        const districtId = String(cooperative.district_id ?? '__empty');
                        if (!seenDistricts.has(districtId)) {
                            addOption(document.getElementById('cooperation-filter-district'), districtId, cooperative.district);
                            seenDistricts.add(districtId);
                        }
                    });
                    cooperationAdministrationStats.forEach(item => {
                        addOption(document.getElementById('cooperation-filter-administration-item'), item.key, item.name);
                    });
                    cooperationSarprasStats.forEach(item => {
                        addOption(document.getElementById('cooperation-filter-sarpras-item'), item.key, item.name);
                    });
                    cooperationDashboardRows.forEach((cooperative, index) => {
                        const [row, detailsRow] = createCooperationTableRow(cooperative, index + 1);
                        row.cooperativeDetailRow = detailsRow;
                        document.getElementById('cooperation-table-body').append(row, detailsRow);
                    });
                    if (!cooperationDashboardRows.length) {
                        const emptyRow = document.createElement('tr');
                        const emptyCell = document.createElement('td');
                        emptyCell.colSpan = 5;
                        emptyCell.className = 'px-4 py-8 text-center text-sm text-slate-500';
                        emptyCell.textContent = 'Belum ada data Koperasi Merah Putih.';
                        emptyRow.appendChild(emptyCell);
                        document.getElementById('cooperation-table-body').appendChild(emptyRow);
                    }
                    document.querySelectorAll('#cooperation-dashboard select, #cooperation-table-search')
                        .forEach(input => {
                            input.addEventListener('input', applyCooperationFilters);
                            input.addEventListener('change', applyCooperationFilters);
                        });
                    document.getElementById('cooperation-filter-reset').addEventListener('click', () => {
                        filters.forEach(([id]) => {
                            document.getElementById(id).value = '';
                        });
                        [
                            'cooperation-filter-verval',
                            'cooperation-filter-manager',
                            'cooperation-filter-gerai',
                            'cooperation-filter-rat',
                            'cooperation-filter-administration',
                            'cooperation-filter-sarpras'
                        ].forEach(id => {
                            document.getElementById(id).value = '';
                        });
                        document.getElementById('cooperation-table-search').value = '';
                        applyCooperationFilters();
                    });

                    document.getElementById('cooperation-statistics-grid').innerHTML = [
                        ['Jumlah Anggota', cooperationDashboardStats.members, '♟', 'bg-sky-50 text-sky-700'],
                        ['Memiliki Manager', cooperationDashboardStats.managers, '♙', 'bg-violet-50 text-violet-700'],
                        ['Gerai Operasional', cooperationDashboardStats.operational_outlets, '⌂', 'bg-amber-50 text-amber-700'],
                        ['Administrasi Lengkap', cooperationDashboardStats.administration_complete, '▤', 'bg-cyan-50 text-cyan-700'],
                        ['Sarpras Tercatat', cooperationDashboardStats.sarpras_recorded, '⚙', 'bg-indigo-50 text-indigo-700'],
                        ['RAT Tercatat', cooperationDashboardStats.rat_recorded, '◷', 'bg-orange-50 text-orange-700']
                    ].map(card => statisticCard(...card)).join('');

                    initializeCooperationCharts();
                    cooperationTableInitialized = true;
                    applyCooperationFilters();
                }

                function initializeCooperationCharts() {
                    const createDoughnut = (canvasId, stats, colors, onSelect) => new Chart(
                        document.getElementById(canvasId), {
                            type: 'doughnut',
                            data: {
                                labels: stats.map(item => item.name),
                                datasets: [{
                                    data: stats.map(item => item.count),
                                    backgroundColor: colors,
                                    borderColor: '#ffffff',
                                    borderWidth: 3,
                                    hoverOffset: 8
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '62%',
                                onClick: (event, elements) => {
                                    if (elements.length) onSelect(stats[elements[0].index]);
                                },
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            usePointStyle: true,
                                            pointStyle: 'circle',
                                            padding: 14
                                        }
                                    }
                                }
                            }
                        }
                    );

                    createDoughnut('cooperation-verval-chart', cooperationVervalStats, [
                        '#10b981', '#f43f5e'
                    ], item => {
                        document.getElementById('cooperation-filter-verval').value = item.value;
                        applyCooperationFilters();
                    });
                    createDoughnut('cooperation-gerai-chart', cooperationGeraiStats, [
                        '#10b981', '#f59e0b', '#f43f5e', '#94a3b8'
                    ], item => {
                        document.getElementById('cooperation-filter-gerai').value = item.value;
                        applyCooperationFilters();
                    });
                    cooperationDistrictChartStats = getCooperationDistrictStats();
                    cooperationDistrictChart = new Chart(
                        document.getElementById('cooperation-district-chart'), {
                            plugins: [persistentCountLabelsPlugin],
                            type: 'bar',
                            data: {
                                labels: cooperationDistrictChartStats.map(item => item.name),
                                datasets: [{
                                    label: 'Jumlah koperasi',
                                    data: cooperationDistrictChartStats.map(item => item.count),
                                    backgroundColor: '#e11d48',
                                    borderRadius: 5,
                                    maxBarThickness: 26
                                }]
                            },
                            options: {
                                indexAxis: 'y',
                                responsive: true,
                                maintainAspectRatio: false,
                                layout: {
                                    padding: {
                                        right: 32
                                    }
                                },
                                onClick: (event, elements) => {
                                    if (!elements.length) return;
                                    const district = cooperationDistrictChartStats[elements[0].index];
                                    const districtFilter = document.getElementById('cooperation-filter-district');
                                    districtFilter.value = districtFilter.value === district.id ? '' : district.id;
                                    applyCooperationFilters();
                                },
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    x: {
                                        beginAtZero: true,
                                        ticks: {
                                            precision: 0
                                        }
                                    },
                                    y: {
                                        ticks: {
                                            autoSkip: false
                                        }
                                    }
                                }
                            }
                        }
                    );
                    new Chart(document.getElementById('cooperation-administration-chart'), {
                        type: 'bar',
                        data: {
                            labels: cooperationAdministrationStats.map(item => item.name),
                            datasets: [{
                                label: 'Koperasi memiliki dokumen',
                                data: cooperationAdministrationStats.map(item => item.count),
                                backgroundColor: '#0ea5e9',
                                borderRadius: 5,
                                maxBarThickness: 30
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            onClick: (event, elements) => {
                                if (!elements.length) return;
                                document.getElementById('cooperation-filter-administration-item').value =
                                    cooperationAdministrationStats[elements[0].index].key;
                                applyCooperationFilters();
                            },
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                }
                            }
                        }
                    });
                    const topSarprasStats = cooperationSarprasStats.slice(0, 10);
                    new Chart(document.getElementById('cooperation-sarpras-chart'), {
                        type: 'bar',
                        data: {
                            labels: topSarprasStats.map(item => item.name),
                            datasets: [{
                                label: 'Koperasi memiliki sarpras',
                                data: topSarprasStats.map(item => item.count),
                                backgroundColor: '#8b5cf6',
                                borderRadius: 5,
                                maxBarThickness: 30
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            onClick: (event, elements) => {
                                if (!elements.length) return;
                                document.getElementById('cooperation-filter-sarpras-item').value =
                                    topSarprasStats[elements[0].index].key;
                                applyCooperationFilters();
                            },
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                }
                            }
                        }
                    });
                }

                function applyExistingFilters() {
                    const districtFilter = document.getElementById('existing-filter-district').value;
                    const categoryFilters = [
                        ['type_of_cooperative', document.getElementById('existing-filter-type').value],
                        ['form_of_cooperative', document.getElementById('existing-filter-form').value],
                        ['management_model', document.getElementById('existing-filter-management').value],
                        ['cooperative_group', document.getElementById('existing-filter-group').value]
                    ];
                    const search = document.getElementById('existing-table-search').value.trim().toLocaleLowerCase('id-ID');
                    let visibleCount = 0;

                    document.querySelectorAll('#existing-table-body tr').forEach(row => {
                        const matchesDistrict = !districtFilter || row.dataset.districtId === districtFilter;
                        const matchesCategories = categoryFilters.every(([field, value]) =>
                            !value || row.dataset[field] === value
                        );
                        const matchesSearch = !search || row.textContent.toLocaleLowerCase('id-ID').includes(search);
                        const visible = matchesDistrict && matchesCategories && matchesSearch;

                        row.hidden = !visible;
                        if (visible) visibleCount += 1;
                    });

                    document.getElementById('existing-table-count').textContent =
                        `${visibleCount.toLocaleString('id-ID')} dari ${existingRows.length.toLocaleString('id-ID')} koperasi`;
                }

                function initializeExistingTable() {
                    if (existingTableInitialized) return;

                    const districtFilter = document.getElementById('existing-filter-district');
                    const categoryFilterIds = {
                        type_of_cooperative: 'existing-filter-type',
                        form_of_cooperative: 'existing-filter-form',
                        management_model: 'existing-filter-management',
                        cooperative_group: 'existing-filter-group'
                    };
                    const districtOption = (value, label) => {
                        const option = document.createElement('option');
                        option.value = value;
                        option.textContent = label;
                        districtFilter.appendChild(option);
                    };

                    existingDistrictStats.forEach(district => {
                        districtOption(district.district_id ?? '__empty', district.district_name);
                    });

                    Object.entries(categoryFilterIds).forEach(([field, elementId]) => {
                        const select = document.getElementById(elementId);
                        existingBreakdowns[field].items.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.value;
                            option.textContent = item.name;
                            select.appendChild(option);
                        });
                    });

                    const tableBody = document.getElementById('existing-table-body');
                    existingRows.forEach(cooperative => {
                        const row = document.createElement('tr');
                        row.className = 'border-b border-slate-100 hover:bg-slate-50';
                        row.dataset.districtId = cooperative.district_id ?? '__empty';
                        [
                            ['type_of_cooperative', cooperative.type_of_cooperative],
                            ['form_of_cooperative', cooperative.form_of_cooperative],
                            ['management_model', cooperative.management_model],
                            ['cooperative_group', cooperative.cooperative_group]
                        ].forEach(([field, value]) => {
                            row.dataset[field] = value || '__empty';
                        });

                        const values = [
                            cooperative.id,
                            cooperative.nik || '-',
                            cooperative.name,
                            cooperative.form_of_cooperative || 'Belum diisi',
                            cooperative.type_of_cooperative || 'Belum diisi',
                            cooperative.management_model || 'Belum diisi',
                            cooperative.cooperative_group || 'Belum diisi',
                            cooperative.district,
                            cooperative.village
                        ];
                        values.forEach((value, index) => {
                            const cell = document.createElement('td');
                            cell.className = 'whitespace-nowrap px-3 py-3 text-sm text-slate-700';
                            if (index === 2 && cooperative.profile_url) {
                                const link = document.createElement('a');
                                link.href = cooperative.profile_url;
                                link.className = 'font-semibold text-emerald-700 hover:text-emerald-900';
                                link.textContent = value || '-';
                                cell.appendChild(link);
                            } else {
                                cell.textContent = value || '-';
                            }
                            row.appendChild(cell);
                        });
                        tableBody.appendChild(row);
                    });

                    [
                        'existing-filter-district',
                        ...Object.values(categoryFilterIds),
                        'existing-table-search'
                    ].forEach(id => {
                        document.getElementById(id).addEventListener('input', applyExistingFilters);
                        document.getElementById(id).addEventListener('change', applyExistingFilters);
                    });
                    document.getElementById('existing-filter-reset').addEventListener('click', () => {
                        document.getElementById('existing-filter-district').value = '';
                        Object.values(categoryFilterIds).forEach(id => {
                            document.getElementById(id).value = '';
                        });
                        document.getElementById('existing-table-search').value = '';
                        applyExistingFilters();
                    });
                    existingTableInitialized = true;
                    applyExistingFilters();
                }

                function renderExistingCharts(metric) {
                    const breakdown = existingBreakdowns[metric];
                    if (!breakdown) return;

                    const labels = breakdown.items.map(item => item.name);
                    const values = breakdown.items.map(item => item.count);
                    const colors = labels.map((_, index) => chartPalette[index % chartPalette.length]);
                    const compositionCanvas = document.getElementById('existing-composition-chart');

                    if (!compositionChart) {
                        compositionChart = new Chart(compositionCanvas, {
                            type: 'doughnut',
                            data: {
                                labels,
                                datasets: [{
                                    data: values,
                                    backgroundColor: colors,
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
                    } else {
                        compositionChart.data.labels = labels;
                        compositionChart.data.datasets[0].data = values;
                        compositionChart.data.datasets[0].backgroundColor = colors;
                        compositionChart.update();
                    }

                    const districtRows = existingDistrictBreakdowns[metric];
                    const datasets = labels.map((label, index) => ({
                        label,
                        data: existingDistrictStats.map(district => districtRows
                            .filter(row => String(row.district_id ?? '') === String(district.district_id ?? '')
                                && row.label === label)
                            .reduce((total, row) => total + row.count, 0)),
                        backgroundColor: colors[index],
                        borderRadius: 4,
                        maxBarThickness: 28
                    }));
                    const districtCanvas = document.getElementById('existing-district-chart');

                    if (!districtChart) {
                        districtChart = new Chart(districtCanvas, {
                            type: 'bar',
                            data: {
                                labels: existingDistrictStats.map(item => item.district_name),
                                datasets
                            },
                            options: {
                                indexAxis: 'y',
                                responsive: true,
                                maintainAspectRatio: false,
                                onClick: (event, elements) => {
                                    if (!elements.length) return;
                                    const district = existingDistrictStats[elements[0].index];
                                    if (district.district_id) {
                                        document.getElementById('existing-filter-district').value =
                                            String(district.district_id);
                                        applyExistingFilters();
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
                                        stacked: true,
                                        beginAtZero: true,
                                        ticks: {
                                            precision: 0
                                        },
                                        grid: {
                                            color: '#f1f5f9'
                                        }
                                    },
                                    y: {
                                        stacked: true,
                                        grid: {
                                            display: false
                                        }
                                    }
                                }
                            }
                        });
                    } else {
                        districtChart.data.datasets = datasets;
                        districtChart.update();
                    }

                    document.getElementById('existing-distribution-total').textContent =
                        values.reduce((total, value) => total + value, 0).toLocaleString('id-ID');
                }

                function renderStatistics(mode) {
                    const isExisting = mode === 'existing';
                    const stats = isExisting ? existingStats : cooperationStats;
                    const cards = isExisting ? [
                        ['Total Koperasi Existing', stats.total, '▦', 'bg-emerald-50 text-emerald-700'],
                        ['Total Anggota', stats.members, '♟', 'bg-sky-50 text-sky-700'],
                        ['Kecamatan Terdata', stats.districts, '⌂', 'bg-amber-50 text-amber-700'],
                        ['Memiliki Koordinat', stats.mapped, '⌖', 'bg-violet-50 text-violet-700'],
                        ['RAT Tercatat', stats.rat_recorded, '◷', 'bg-orange-50 text-orange-700'],
                        ...existingStatusStats.slice().sort((a, b) => {
                            const aOrder = existingStatusOrder.indexOf(a.name);
                            const bOrder = existingStatusOrder.indexOf(b.name);
                            return (aOrder === -1 ? existingStatusOrder.length : aOrder) -
                                (bOrder === -1 ? existingStatusOrder.length : bOrder);
                        }).map(status => [
                            `Status: ${status.name}`,
                            status.count,
                            '▦',
                            'bg-blue-50 text-blue-700'
                        ])
                    ] : [
                        ['Total Koperasi Merah Putih', stats.total, '▦', 'bg-rose-50 text-rose-700'],
                        ['Titik Terpetakan', stats.mapped, '⌖', 'bg-blue-50 text-blue-700'],
                        ['Kecamatan', stats.districts, '⌂', 'bg-amber-50 text-amber-700'],
                        ['Desa / Kelurahan', stats.villages, '◫', 'bg-violet-50 text-violet-700']
                    ];

                    statsContainer.innerHTML = cards
                        .map(card => statisticCard(...card))
                        .join('');
                    activeModeLabel.textContent = isExisting ?
                        'Koperasi Existing' :
                        'Koperasi Merah Putih';
                    activeModeLabelCopy.textContent = activeModeLabel.textContent;
                    statisticsDescription.textContent = isExisting ?
                        'Total Koperasi Existing dan jumlah koperasi menurut setiap status aktif pada master data.' :
                        'Dihitung dari data koperasi tersimpan.';
                    mapCount.textContent = `${Number(stats.mapped || 0).toLocaleString('id-ID')} titik`;
                    cooperationDashboardSection.classList.toggle('hidden', isExisting);
                    activitySection.classList.toggle('hidden', !isExisting);
                    existingDashboardSection.classList.toggle('hidden', !isExisting);

                    if (isExisting) {
                        const activityList = document.getElementById('activity-list');
                        activityList.replaceChildren();

                        if (activityStats.length) {
                            activityStats.forEach(activity => {
                                const item = document.createElement('li');
                                item.className = 'flex items-center justify-between gap-3 py-2';
                                const name = document.createElement('span');
                                name.className = 'truncate text-sm text-slate-600';
                                name.textContent = activity.name;
                                const count = document.createElement('span');
                                count.className =
                                    'rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700';
                                count.textContent = Number(activity.count).toLocaleString('id-ID');
                                item.append(name, count);
                                activityList.appendChild(item);
                            });
                        } else {
                            const emptyMessage = document.createElement('li');
                            emptyMessage.className = 'py-2 text-sm text-slate-500';
                            emptyMessage.textContent = 'Belum ada data kegiatan usaha.';
                            activityList.appendChild(emptyMessage);
                        }

                        initializeExistingTable();
                        const breakdownSelect = document.getElementById('existing-breakdown-metric');
                        if (!breakdownSelect.dataset.loaded) {
                            Object.entries(existingBreakdowns).forEach(([key, breakdown]) => {
                                const option = document.createElement('option');
                                option.value = key;
                                option.textContent = breakdown.label;
                                breakdownSelect.appendChild(option);
                            });
                            if (breakdownSelect.options.length) {
                                breakdownSelect.value = breakdownSelect.options[0].value;
                            }
                            breakdownSelect.dataset.loaded = 'true';
                            breakdownSelect.addEventListener('change', () => {
                                renderExistingCharts(breakdownSelect.value);
                            });
                        }
                        renderExistingCharts(breakdownSelect.value);
                    } else {
                        initializeCooperationTable();
                    }
                }

                function showMode(mode) {
                    toggleButtons.forEach(button => {
                        const selected = button.dataset.mapMode === mode;
                        button.setAttribute('aria-pressed', String(selected));
                        button.classList.toggle('bg-slate-900', selected);
                        button.classList.toggle('text-white', selected);
                        button.classList.toggle('shadow', selected);
                        button.classList.toggle('text-slate-600', !selected);
                    });

                    const activeLayer = mode === 'existing' ? existingLayer : cooperationLayer;
                    const inactiveLayer = mode === 'existing' ? cooperationLayer : existingLayer;
                    if (map.hasLayer(inactiveLayer)) map.removeLayer(inactiveLayer);
                    if (!map.hasLayer(activeLayer)) map.addLayer(activeLayer);

                    const coordinates = (mode === 'existing' ? existingPoints : cooperationPoints)
                        .map(validCoordinates)
                        .filter(Boolean);

                    if (coordinates.length) {
                        map.fitBounds(L.latLngBounds(coordinates), {
                            padding: [32, 32],
                            maxZoom: 12
                        });
                    } else {
                        map.setView(center, 10);
                    }

                    renderStatistics(mode);
                    window.setTimeout(() => map.invalidateSize(), 50);
                }

                const mapSearchInput = document.getElementById('map-search');
                const mapSearchResults = document.getElementById('map-search-results');
                const mapSearchSummary = document.getElementById('map-search-summary');

                function renderSearchResults() {
                    const query = mapSearchInput.value.trim().toLocaleLowerCase('id-ID');
                    mapSearchResults.replaceChildren();

                    if (!query) {
                        mapSearchResults.classList.add('hidden');
                        mapSearchSummary.textContent = '';
                        return;
                    }

                    const matches = searchablePoints.filter(point => [
                        point.name,
                        ...point.details
                    ].filter(Boolean).join(' ').toLocaleLowerCase('id-ID').includes(query));
                    mapSearchSummary.textContent = matches.length ?
                        `${matches.length.toLocaleString('id-ID')} titik ditemukan` :
                        'Tidak ada titik yang cocok.';
                    mapSearchResults.classList.remove('hidden');

                    matches.slice(0, 8).forEach(point => {
                        const result = document.createElement('button');
                        result.type = 'button';
                        result.className =
                            'flex w-full items-start justify-between gap-3 border-b border-slate-100 px-4 py-3 text-left last:border-0 hover:bg-emerald-50 focus:bg-emerald-50 focus:outline-none';

                        const details = document.createElement('span');
                        details.className = 'min-w-0';
                        const name = document.createElement('span');
                        name.className = 'block truncate text-sm font-bold text-slate-800';
                        name.textContent = point.name || 'Nama koperasi belum diisi';
                        const location = document.createElement('span');
                        location.className = 'mt-1 block truncate text-xs text-slate-500';
                        location.textContent = point.details.filter(Boolean).slice(0, 3).join(' · ');
                        details.append(name, location);

                        const dataset = document.createElement('span');
                        dataset.className =
                            'shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600';
                        dataset.textContent = point.mode === 'existing' ? 'Existing' : 'Merah Putih';
                        result.append(details, dataset);
                        result.addEventListener('click', () => {
                            mapSearchInput.value = point.name || '';
                            mapSearchResults.classList.add('hidden');
                            showMode(point.mode);
                            map.setView(point.coordinates, 16);
                            point.marker.openPopup();
                        });
                        mapSearchResults.appendChild(result);
                    });

                    if (matches.length > 8) {
                        const moreResults = document.createElement('p');
                        moreResults.className = 'px-4 py-2 text-xs text-slate-500';
                        moreResults.textContent =
                            `Menampilkan 8 dari ${matches.length.toLocaleString('id-ID')} hasil. Perjelas kata kunci untuk hasil lainnya.`;
                        mapSearchResults.appendChild(moreResults);
                    }
                }

                mapSearchInput.addEventListener('input', renderSearchResults);
                mapSearchInput.addEventListener('keydown', event => {
                    if (event.key === 'Escape') {
                        mapSearchInput.value = '';
                        renderSearchResults();
                    }
                });

                const cooperativeCardsTrack = document.getElementById('cooperative-cards-track');
                const cooperativeCardsSearch = document.getElementById('cooperative-cards-search');
                const cooperativeCardsCount = document.getElementById('cooperative-cards-count');
                const previousCardsButton = document.getElementById('previous-cooperative-cards');
                const nextCardsButton = document.getElementById('next-cooperative-cards');

                function renderCooperativeCards() {
                    const query = cooperativeCardsSearch.value.trim().toLocaleLowerCase('id-ID');
                    const matches = cooperativeCards.filter(cooperative => [
                        cooperative.name,
                        cooperative.type,
                        cooperative.leader,
                        cooperative.village,
                        cooperative.district
                    ].filter(Boolean).join(' ').toLocaleLowerCase('id-ID').includes(query));
                    cooperativeCardsTrack.replaceChildren();
                    cooperativeCardsCount.textContent =
                        `${matches.length.toLocaleString('id-ID')} koperasi`;

                    if (!matches.length) {
                        const emptyMessage = document.createElement('p');
                        emptyMessage.className =
                            'w-full rounded-xl bg-slate-50 px-4 py-8 text-center text-sm text-slate-500';
                        emptyMessage.textContent = query ?
                            'Tidak ada koperasi yang cocok dengan pencarian.' :
                            'Belum ada data koperasi.';
                        cooperativeCardsTrack.appendChild(emptyMessage);
                        updateCardNavigation();
                        return;
                    }

                    matches.forEach(cooperative => {
                        const card = document.createElement('article');
                        card.setAttribute('role', 'listitem');
                        card.className =
                            'flex min-w-[260px] max-w-[320px] flex-[0_0_82%] snap-start flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-[0_0_300px]';

                        const type = document.createElement('span');
                        type.className = cooperative.type === 'Koperasi Existing' ?
                            'mb-3 w-fit rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700' :
                            'mb-3 w-fit rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700';
                        type.textContent = cooperative.type;

                        const name = document.createElement('h3');
                        name.className = 'min-h-12 text-base font-extrabold leading-6 text-slate-900';
                        name.textContent = cooperative.name || 'Nama koperasi belum diisi';

                        const memberLabel = document.createElement('p');
                        memberLabel.className = 'mt-4 text-xs font-semibold uppercase tracking-wide text-slate-400';
                        memberLabel.textContent = 'Jumlah anggota';

                        const members = document.createElement('p');
                        members.className = 'mt-1 text-xl font-extrabold text-slate-800';
                        members.textContent = cooperative.members === null ||
                            cooperative.members === undefined ?
                            'Belum diisi' :
                            Number(cooperative.members).toLocaleString('id-ID');

                        const leaderLabel = document.createElement('p');
                        leaderLabel.className = 'mt-4 text-xs font-semibold uppercase tracking-wide text-slate-400';
                        leaderLabel.textContent = 'Nama ketua';

                        const leader = document.createElement('p');
                        leader.className = 'mt-1 truncate text-sm font-semibold text-slate-700';
                        leader.textContent = cooperative.leader || 'Belum diisi';

                        card.append(type, name, memberLabel, members, leaderLabel, leader);

                        if (cooperative.type === 'Koperasi Merah Putih') {
                            const statusVervalLabel = document.createElement('p');
                            statusVervalLabel.className =
                                'mt-4 text-xs font-semibold uppercase tracking-wide text-slate-400';
                            statusVervalLabel.textContent = 'Status Verval';

                            const statusVerval = document.createElement('p');
                            statusVerval.className = 'mt-1 text-sm font-bold text-slate-700';
                            statusVerval.textContent = cooperative.statusVerval;

                            card.append(statusVervalLabel, statusVerval);

                        }

                        const profileUrl = cooperative.profileUrl;
                        if (profileUrl) {
                            const profileLink = document.createElement('a');
                            profileLink.href = profileUrl;
                            profileLink.className =
                                'mt-auto inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2';
                            profileLink.textContent = 'Lihat Profil Koperasi';

                            const arrow = document.createElement('span');
                            arrow.setAttribute('aria-hidden', 'true');
                            arrow.textContent = '↗';
                            profileLink.appendChild(arrow);
                            card.appendChild(profileLink);
                        }

                        cooperativeCardsTrack.appendChild(card);
                    });

                    cooperativeCardsTrack.scrollLeft = 0;
                    updateCardNavigation();
                }

                function updateCardNavigation() {
                    const canScroll = cooperativeCardsTrack.scrollWidth >
                        cooperativeCardsTrack.clientWidth + 1;
                    previousCardsButton.hidden = !canScroll;
                    nextCardsButton.hidden = !canScroll;
                    previousCardsButton.disabled = cooperativeCardsTrack.scrollLeft <= 0;
                    nextCardsButton.disabled =
                        cooperativeCardsTrack.scrollLeft + cooperativeCardsTrack.clientWidth >=
                        cooperativeCardsTrack.scrollWidth - 1;
                }

                if (cooperativeCardsTrack && cooperativeCardsSearch && cooperativeCardsCount &&
                    previousCardsButton && nextCardsButton) {
                    cooperativeCardsSearch.addEventListener('input', renderCooperativeCards);
                    cooperativeCardsTrack.addEventListener('scroll', updateCardNavigation);
                    previousCardsButton.addEventListener('click', () => {
                        cooperativeCardsTrack.scrollBy({
                            left: -cooperativeCardsTrack.clientWidth * 0.8,
                            behavior: 'smooth'
                        });
                    });
                    nextCardsButton.addEventListener('click', () => {
                        cooperativeCardsTrack.scrollBy({
                            left: cooperativeCardsTrack.clientWidth * 0.8,
                            behavior: 'smooth'
                        });
                    });
                    window.addEventListener('resize', updateCardNavigation);

                    renderCooperativeCards();
                }
                addCooperationMarkers();
                addExistingMarkers();
                toggleButtons.forEach(button => {
                    button.addEventListener('click', () => showMode(button.dataset.mapMode));
                });
                showMode('cooperation');
            })();
        </script>
    </x-slot>

    <main class="min-h-screen bg-slate-50">
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <div
                class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-emerald-700/40 via-slate-950 to-slate-950">
            </div>
            <div class="relative mx-auto max-w-7xl px-5 py-10 sm:px-8 lg:py-14">
                <div class="flex flex-col gap-7 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-3xl">
                        <div
                            class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-200">
                            <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                            Dari, oleh, dan untuk anggota
                        </div>
                        <h1 class="text-3xl font-black tracking-tight sm:text-5xl">
                            Pusat Informasi
                            <span class="block text-emerald-300">Koperasi Polewali Mandar</span>
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">
                            Pantau sebaran, status, dan perkembangan Koperasi Merah Putih serta Koperasi Existing dalam
                            satu peta interaktif.
                        </p>
                    </div>
                    <div
                        class="flex shrink-0 items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3 backdrop-blur">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Command Center KDKMP"
                            class="h-12 w-12 rounded-xl bg-emerald-800 object-contain p-1">
                        <div>
                            <p class="text-sm font-bold">Koperasi Polman</p>
                            <p class="text-xs text-slate-300">Dashboard pemantauan wilayah</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
            <section class="relative -mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg sm:p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-slate-400">Pilih dataset</p>
                        <p class="mt-1 text-sm text-slate-600">Statistik dan titik peta mengikuti pilihan koperasi.</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 rounded-xl bg-slate-100 p-1.5" role="group"
                        aria-label="Pilih jenis koperasi">
                        <button type="button" data-map-mode="cooperation" aria-pressed="true"
                            class="rounded-lg bg-slate-900 px-4 py-3 text-sm font-bold text-white shadow transition">
                            Koperasi Merah Putih
                        </button>
                        <button type="button" data-map-mode="existing" aria-pressed="false"
                            class="rounded-lg px-4 py-3 text-sm font-bold text-slate-600 transition hover:bg-white">
                            Koperasi Existing
                        </button>
                    </div>
                </div>
            </section>



            <section class="mt-7" aria-labelledby="statistics-heading">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-emerald-700">Ringkasan statistik
                        </p>
                        <h2 id="statistics-heading" class="mt-1 text-xl font-extrabold text-slate-900">
                            Statistik <span id="active-mode-label">Koperasi Merah Putih</span>
                        </h2>
                    </div>
                    <p id="statistics-description" class="text-xs text-slate-500">
                        Dihitung dari data koperasi tersimpan.
                    </p>
                </div>
                <div id="statistics-grid" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4"></div>
            </section>

            <section id="cooperation-dashboard"
                class="mt-7 space-y-5 rounded-2xl border border-rose-100 bg-rose-50/40 p-4 sm:p-5"
                aria-labelledby="cooperation-dashboard-heading">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-rose-700">Ringkasan Data</p>
                        <h2 id="cooperation-dashboard-heading" class="mt-1 text-xl font-extrabold text-slate-900">
                            Dashboard Koperasi Merah Putih
                        </h2>
                    </div>
                    <span class="text-xs font-medium text-slate-500">Klik grafik untuk memfilter daftar koperasi</span>
                </div>
                <div id="cooperation-statistics-grid" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4"></div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-3">
                            <h3 class="font-bold text-slate-900">Status Verval</h3>
                            <p class="mt-1 text-xs text-slate-500">Klik segmen untuk melihat daftar sesuai status.</p>
                        </div>
                        <div class="mx-auto h-[260px] max-w-md">
                            <canvas id="cooperation-verval-chart" aria-label="Grafik status verval koperasi"></canvas>
                        </div>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-3">
                            <h3 class="font-bold text-slate-900">Status Gerai</h3>
                            <p class="mt-1 text-xs text-slate-500">Status pembangunan dan operasional gerai.</p>
                        </div>
                        <div class="mx-auto h-[260px] max-w-md">
                            <canvas id="cooperation-gerai-chart" aria-label="Grafik status gerai koperasi"></canvas>
                        </div>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-3">
                            <h3 class="font-bold text-slate-900">Kelengkapan Administrasi</h3>
                            <p class="mt-1 text-xs text-slate-500">Klik dokumen untuk memfilter koperasi yang memilikinya.</p>
                        </div>
                        <div class="h-[300px]">
                            <canvas id="cooperation-administration-chart" aria-label="Grafik administrasi koperasi"></canvas>
                        </div>
                    </article>
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-3">
                            <h3 class="font-bold text-slate-900">Sarana dan Prasarana</h3>
                            <p class="mt-1 text-xs text-slate-500">Sepuluh item sarpras dengan jumlah kepemilikan tertinggi.</p>
                        </div>
                        <div class="h-[360px]">
                            <canvas id="cooperation-sarpras-chart" aria-label="Grafik sarana dan prasarana koperasi"></canvas>
                        </div>
                    </article>
                </div>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    aria-labelledby="cooperation-district-chart-heading">
                    <div class="mb-3 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h3 id="cooperation-district-chart-heading" class="font-bold text-slate-900">
                                Sebaran per Kecamatan
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Gunakan filter untuk melihat sebaran sesuai kondisi koperasi. Klik batang untuk menyaring daftar per kecamatan.
                            </p>
                        </div>
                    </div>
                    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Sarana/prasarana
                            <select id="cooperation-filter-sarpras" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua</option>
                                <option value="ada">Ada data sarpras</option>
                                <option value="belum">Belum tersedia</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Status verval
                            <select id="cooperation-filter-verval" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua status</option>
                                <option value="ya">Terverifikasi</option>
                                <option value="belum">Belum terverifikasi</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Status gerai
                            <select id="cooperation-filter-gerai" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua status</option>
                                <option value="operasional">Operasional</option>
                                <option value="belum_buka">Belum buka</option>
                                <option value="belum_ada">Belum ada</option>
                                <option value="__empty">Belum diisi</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Kelengkapan administrasi
                            <select id="cooperation-filter-administration" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua</option>
                                <option value="lengkap">Lengkap</option>
                                <option value="sebagian">Sebagian</option>
                                <option value="belum">Belum tersedia</option>
                            </select>
                        </label>
                    </div>
                    <div class="relative h-[420px]">
                        <canvas id="cooperation-district-chart"
                            aria-label="Grafik horizontal jumlah Koperasi Merah Putih per kecamatan"></canvas>
                        <p id="cooperation-district-chart-empty" style="display: none"
                            class="pointer-events-none absolute inset-0 items-center justify-center bg-white/80 text-center text-sm text-slate-500">
                            Tidak ada koperasi yang sesuai dengan filter.
                        </p>
                    </div>
                </article>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    aria-labelledby="cooperation-table-heading">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 id="cooperation-table-heading" class="font-bold text-slate-900">
                                Daftar Koperasi Merah Putih
                            </h3>
                            <p id="cooperation-table-count" class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                        </div>
                        <label for="cooperation-table-search" class="sr-only">Cari koperasi Merah Putih</label>
                        <input id="cooperation-table-search" type="search" autocomplete="off"
                            placeholder="Cari koperasi, ketua, wilayah, atau data terkait..."
                            class="w-full rounded-lg border-slate-200 text-sm focus:border-rose-500 focus:ring-rose-500 sm:max-w-md">
                    </div>

                    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Kecamatan
                            <select id="cooperation-filter-district" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua kecamatan</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Manager
                            <select id="cooperation-filter-manager" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua</option>
                                <option value="ada">Memiliki manager</option>
                                <option value="tidak">Tidak memiliki manager</option>
                                <option value="belum_diisi">Data belum tersedia</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            RAT
                            <select id="cooperation-filter-rat" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua</option>
                                <option value="ya">Sudah tercatat</option>
                                <option value="tidak">Belum dilaksanakan</option>
                                <option value="belum_diisi">Belum diisi</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Dokumen tertentu
                            <select id="cooperation-filter-administration-item" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua dokumen</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Sarpras tertentu
                            <select id="cooperation-filter-sarpras-item" class="rounded-lg border-slate-200 py-2 text-sm">
                                <option value="">Semua sarpras</option>
                            </select>
                        </label>
                        <div class="flex items-end">
                            <button id="cooperation-filter-reset" type="button"
                                class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Reset filter
                            </button>
                        </div>
                    </div>

                    <div class="max-h-[700px] overflow-x-hidden overflow-y-auto rounded-lg border border-slate-100">
                        <table id="cooperation-table" class="w-full table-fixed border-collapse text-left">
                            <thead class="sticky top-0 z-10 bg-slate-100">
                                <tr class="text-xs uppercase tracking-wide text-slate-600">
                                    <th class="px-3 py-3">Nomor Urut</th>
                                    <th class="px-3 py-3">Nama Koperasi</th>
                                    <th class="px-3 py-3">Ketua</th>
                                    <th class="px-3 py-3">Manager</th>
                                    <th class="px-3 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cooperation-table-body"></tbody>
                        </table>
                    </div>
                </section>
            </section>

            <section id="existing-dashboard"
                class="mt-7 hidden space-y-5 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5"
                aria-labelledby="existing-dashboard-heading">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-emerald-700">Ringkasan Data</p>
                        <h2 id="existing-dashboard-heading" class="mt-1 text-xl font-extrabold text-slate-900">
                            Dashboard Koperasi Existing
                        </h2>
                    </div>
                    <span class="text-xs font-medium text-slate-500">Grafik dan tabel mengikuti data tersimpan</span>
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-5">
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-slate-900">Komposisi Koperasi</h3>
                                <p class="mt-1 text-xs text-slate-500">Pilih dimensi untuk melihat proporsi data.</p>
                            </div>
                            <label for="existing-breakdown-metric" class="sr-only">Dimensi komposisi koperasi</label>
                            <select id="existing-breakdown-metric"
                                class="rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm font-medium text-slate-700 focus:border-emerald-500 focus:ring-emerald-500"></select>
                        </div>
                        <div class="relative mx-auto h-[280px] max-w-md">
                            <canvas id="existing-composition-chart" aria-label="Grafik komposisi koperasi existing"></canvas>
                            <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center pb-10">
                                <span class="text-xs font-medium text-slate-500">Total Data</span>
                                <strong id="existing-distribution-total" class="mt-1 text-2xl font-extrabold text-slate-900">0</strong>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-3">
                        <div class="mb-4">
                            <h3 class="font-bold text-slate-900">Persebaran per Kecamatan</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Grafik mengikuti dimensi komposisi yang dipilih. Klik batang untuk memfilter tabel.
                            </p>
                        </div>
                        <div class="h-[340px]">
                            <canvas id="existing-district-chart" aria-label="Jumlah koperasi existing per kecamatan"></canvas>
                        </div>
                    </article>
                </div>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    aria-labelledby="existing-table-heading">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 id="existing-table-heading" class="font-bold text-slate-900">Data Koperasi Existing</h3>
                            <p id="existing-table-count" class="mt-1 text-xs text-slate-500" aria-live="polite"></p>
                        </div>
                        <label for="existing-table-search" class="sr-only">Cari data koperasi existing</label>
                        <input id="existing-table-search" type="search" autocomplete="off"
                            placeholder="Cari nama, NIK, atau wilayah..."
                            class="w-full rounded-lg border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-500 sm:max-w-xs">
                    </div>

                    <div class="mb-4 flex flex-wrap items-end gap-3">
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Kecamatan
                            <select id="existing-filter-district"
                                class="min-w-40 rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua kecamatan</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Jenis Koperasi
                            <select id="existing-filter-type"
                                class="min-w-40 rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Bentuk Koperasi
                            <select id="existing-filter-form"
                                class="min-w-40 rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Model Pengelolaan
                            <select id="existing-filter-management"
                                class="min-w-40 rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua</option>
                            </select>
                        </label>
                        <label class="flex flex-col gap-1 text-xs font-medium text-slate-600">
                            Kelompok Koperasi
                            <select id="existing-filter-group"
                                class="min-w-40 rounded-lg border-slate-200 py-2 pl-3 pr-8 text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua</option>
                            </select>
                        </label>
                        <button id="existing-filter-reset" type="button"
                            class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </button>
                    </div>

                    <div class="max-h-[600px] overflow-auto rounded-lg border border-slate-100">
                        <table class="w-full min-w-[1050px] border-collapse text-left">
                            <thead class="sticky top-0 z-10 bg-slate-100">
                                <tr class="text-xs uppercase tracking-wide text-slate-600">
                                    <th class="px-3 py-3">ID</th>
                                    <th class="px-3 py-3">NIK</th>
                                    <th class="px-3 py-3">Nama Koperasi</th>
                                    <th class="px-3 py-3">Bentuk</th>
                                    <th class="px-3 py-3">Jenis</th>
                                    <th class="px-3 py-3">Model Pengelolaan</th>
                                    <th class="px-3 py-3">Kelompok</th>
                                    <th class="px-3 py-3">Kecamatan</th>
                                    <th class="px-3 py-3">Desa/Kelurahan</th>
                                </tr>
                            </thead>
                            <tbody id="existing-table-body"></tbody>
                        </table>
                    </div>
                </section>
            </section>

            <section class="mt-7 grid grid-cols-1 gap-6 xl:grid-cols-12">
                <div class="xl:col-span-8">
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div
                            class="flex flex-col gap-4 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900">Peta Sebaran Koperasi</h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Menampilkan <span id="map-count" class="font-bold text-slate-700">0 titik</span>
                                    untuk <span id="active-mode-label-copy" class="font-semibold">dataset
                                        terpilih</span>
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-2 text-rose-800">
                                    <img src="{{ asset('images/icon-marker.png') }}" alt=""
                                        class="h-5 w-5 object-contain">
                                    Merah Putih
                                </span>
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-2 text-emerald-800">
                                    <img src="{{ asset('images/icon-existing-cooperative.png') }}" alt=""
                                        class="h-5 w-5 rounded-full object-contain">
                                    Existing
                                </span>
                            </div>
                        </div>
                        <div class="border-b border-slate-100 px-5 py-4">
                            <label for="map-search" class="mb-2 block text-sm font-semibold text-slate-700">
                                Cari titik koperasi
                            </label>
                            <div class="relative">
                                <input id="map-search" type="search" autocomplete="off"
                                    placeholder="Nama koperasi, desa, kecamatan, atau alamat..."
                                    class="w-full rounded-xl border-slate-300 pr-4 text-sm shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500">
                                <div id="map-search-results"
                                    class="absolute left-0 right-0 top-full z-[1000] mt-1 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-xl"
                                    role="group" aria-label="Hasil pencarian titik koperasi"></div>
                            </div>
                            <p id="map-search-summary" class="mt-2 text-xs text-slate-500" aria-live="polite"></p>
                        </div>
                        <div class="p-3 sm:p-4">
                            <div id="command-map" role="application" aria-label="Peta interaktif sebaran koperasi">
                            </div>
                        </div>
                        <div
                            class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 px-5 py-3 text-xs text-slate-500">
                            <span>Klik penanda untuk melihat detail koperasi.</span>
                            <span>Data tanpa koordinat tidak ditampilkan pada peta.</span>
                        </div>
                    </div>
                </div>

                <aside class="space-y-6 xl:col-span-4">
                    <section id="activity-breakdown"
                        class="hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-3">
                            <p class="text-xs font-bold uppercase tracking-[0.15em] text-emerald-700">Komposisi data
                            </p>
                            <h3 class="mt-1 text-lg font-extrabold text-slate-900">Kegiatan Usaha Teratas</h3>
                        </div>
                        <ul id="activity-list" class="divide-y divide-slate-100"></ul>
                    </section>

                    <section class="rounded-2xl bg-slate-900 p-5 text-white shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-emerald-300">Petunjuk peta</p>
                        <h3 class="mt-2 text-lg font-extrabold">Jelajahi sebaran</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-300">
                            Gunakan tombol dataset untuk mengganti sebaran dan ringkasan. Zoom peta untuk melihat titik
                            yang berdekatan, lalu pilih penanda untuk membuka detail.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-slate-300">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            <span>Data statistik mengikuti seluruh data tersimpan.</span>
                        </div>
                    </section>
                </aside>
            </section>

            {{-- <section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                aria-labelledby="cooperative-cards-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.15em] text-emerald-700">Direktori koperasi
                        </p>
                        <h2 id="cooperative-cards-heading" class="mt-1 text-xl font-extrabold text-slate-900">
                            Daftar Koperasi
                        </h2>
                    </div>
                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                        <span id="cooperative-cards-count" class="text-xs text-slate-500" aria-live="polite"></span>
                        <div class="flex gap-2" role="group" aria-label="Navigasi daftar koperasi">
                            <button id="previous-cooperative-cards" type="button"
                                aria-label="Geser ke koperasi sebelumnya"
                                class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                                <span aria-hidden="true">&lsaquo;</span>
                            </button>
                            <button id="next-cooperative-cards" type="button"
                                aria-label="Geser ke koperasi berikutnya"
                                class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                                <span aria-hidden="true">&rsaquo;</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <label for="cooperative-cards-search" class="mb-2 block text-sm font-semibold text-slate-700">
                        Cari koperasi
                    </label>
                    <input id="cooperative-cards-search" type="search" autocomplete="off"
                        placeholder="Cari nama koperasi, jenis, ketua, atau wilayah..."
                        class="w-full rounded-xl border-slate-300 text-sm shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div id="cooperative-cards-track"
                    class="mt-4 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-2" role="list"
                    aria-label="Kartu informasi koperasi" tabindex="0"></div>
            </section> --}}

            <footer class="mt-8 border-t border-slate-200 py-5 text-center text-xs text-slate-500">
                Pusat Informasi Koperasi Kabupaten Polewali Mandar
            </footer>
        </div>
    </main>
</x-guest-layout>
