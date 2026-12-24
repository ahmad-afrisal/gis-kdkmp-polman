<x-guest-layout>
    @php
        $contact = $cooperation->contactManagement;
        $manager = $cooperation->manager;
        $gerai = $cooperation->gerai;
        $hasMemberData = $cooperation->formTen
            && ($cooperation->formTen->initial_membership !== null
                || $cooperation->formTen->addition_of_members !== null);
        $memberCount = $hasMemberData
            ? (int) ($cooperation->formTen->initial_membership ?? 0)
                + (int) ($cooperation->formTen->addition_of_members ?? 0)
            : null;
        $location = collect([
            $cooperation->village->name ?? null,
            $cooperation->village->district->name ?? null,
        ])->filter()->implode(', ');
        $hasCoordinates = is_numeric($cooperation->latitude)
            && is_numeric($cooperation->longtitude)
            && $cooperation->latitude >= -90
            && $cooperation->latitude <= 90
            && $cooperation->longtitude >= -180
            && $cooperation->longtitude <= 180;
        $mapQuery = $hasCoordinates
            ? $cooperation->latitude . ',' . $cooperation->longtitude
            : collect([$cooperation->full_address, $location, 'Polewali Mandar'])->filter()->implode(', ');
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);
        $availableSarpras = collect($sarprasCatalog)
            ->filter(fn ($label, $key) => (int) ($cooperation->sarpras->items[$key] ?? 0) === 1);
        $availableAdministrations = collect($administrationCatalog)
            ->filter(fn ($label, $key) => (int) ($cooperation->administration->items[$key] ?? 0) === 1);
        $developmentStatusLabels = [
            'belum_terbangun' => 'Belum terbangun',
            'proses_pembangunan' => 'Dalam proses pembangunan',
            'telah_terbangun' => 'Telah terbangun',
        ];
        $geraiStatusLabels = [
            'belum_ada' => 'Belum ada',
            'belum_buka' => 'Belum buka',
            'operasional' => 'Operasional',
        ];
        $supervisors = [
            ['Ketua Pengawas', $contact?->head_supervisory_board_name],
            [
                'Anggota Pengawas',
                collect([
                    $contact?->member_supervisory_board_i_name,
                    $contact?->member_supervisory_board_ii_name,
                ])->filter()->implode(', '),
            ],
        ];
        $boardMembers = [
            ['Ketua Pengurus', $contact?->leader_name],
            ['Wakil Ketua Bidang Keanggotaan', $contact?->name_of_deputy_member],
            ['Wakil Ketua Bidang Usaha', $contact?->name_of_deputy_business],
            ['Sekretaris', $contact?->name_of_secretary],
            ['Bendahara', $contact?->name_of_treasurer],
        ];
    @endphp

    <main class="min-h-screen bg-slate-50 pb-16">
        <section class="relative isolate overflow-hidden bg-slate-950">
            @if ($cooperation->images->isNotEmpty())
                <img src="{{ asset('storage/' . $cooperation->images->first()->path) }}"
                    alt="Foto {{ $cooperation->name }}"
                    class="absolute inset-0 -z-20 h-full w-full object-cover opacity-35">
            @endif
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-rose-950 via-slate-950/90 to-emerald-950"></div>
            <div class="absolute -right-24 -top-32 -z-10 h-96 w-96 rounded-full bg-rose-400/20 blur-3xl"></div>

            <div class="mx-auto max-w-7xl px-4 pb-14 pt-8 sm:px-6 sm:pb-20 lg:px-8">
                <a href="{{ route('welcome') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke peta koperasi
                </a>

                <div class="mt-14 max-w-4xl sm:mt-20">
                    <span class="inline-flex items-center gap-2 rounded-full border border-rose-200/30 bg-rose-200/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-rose-100">
                        <span class="h-2 w-2 rounded-full bg-rose-300"></span>
                        Koperasi Merah Putih
                    </span>
                    <h1 class="mt-5 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                        {{ $cooperation->name }}
                    </h1>
                    <p class="mt-5 max-w-2xl text-base leading-7 text-slate-200 sm:text-lg">
                        {{ $location ?: 'Koperasi di Kabupaten Polewali Mandar' }}
                        @if ($cooperation->full_address)
                            <span class="block text-sm text-slate-300">{{ $cooperation->full_address }}</span>
                        @endif
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#profil-data"
                            class="inline-flex items-center gap-2 rounded-xl bg-rose-400 px-5 py-3 text-sm font-extrabold text-rose-950 transition hover:bg-rose-300">
                            Jelajahi profil <span aria-hidden="true">&darr;</span>
                        </a>
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                            Buka lokasi <span aria-hidden="true">↗</span>
                        </a>
                        @if ($cooperation->phone)
                            <a href="tel:{{ $cooperation->phone }}"
                                class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                                Hubungi koperasi
                            </a>
                        @endif
                    </div>
                </div>

                <div class="mt-12 grid max-w-4xl grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Anggota</p>
                        <p class="mt-2 text-2xl font-black text-white">
                            {{ $memberCount !== null ? number_format($memberCount, 0, ',', '.') : 'Belum diisi' }}
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Status verval</p>
                        <p class="mt-2 text-lg font-extrabold text-white">
                            {{ $cooperation->status_verval ? 'Terverifikasi' : 'Belum terverifikasi' }}
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Status pembangunan</p>
                        <p class="mt-2 text-sm font-extrabold text-white">
                            {{ $developmentStatusLabels[$gerai?->development_status ?? ''] ?? 'Belum diisi' }}
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Status gerai</p>
                        <p class="mt-2 text-sm font-extrabold text-white">
                            {{ $geraiStatusLabels[$gerai?->gerai_status ?? ''] ?? 'Belum diisi' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <div id="profil-data" class="mx-auto mt-8 grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.1fr_.9fr] lg:px-8">
            <div class="space-y-6">
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="cooperative-data-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Profil koperasi</p>
                    <h2 id="cooperative-data-heading" class="mt-2 text-2xl font-black text-slate-900">Data koperasi</h2>
                    <dl class="mt-6 grid gap-x-8 gap-y-5 border-t border-slate-100 pt-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Nama koperasi</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Nomor badan hukum</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->legal_entity_number ?: 'Belum diisi' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Tanggal badan hukum</dt>
                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ $cooperation->date_legal_entity_number ? \Illuminate\Support\Carbon::parse($cooperation->date_legal_entity_number)->format('d-m-Y') : 'Belum diisi' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Desa / kelurahan</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->village->name ?? 'Belum diisi' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Kecamatan</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->village->district->name ?? 'Belum diisi' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Simpanan pokok</dt>
                            <dd class="mt-1 font-semibold text-slate-800">Rp {{ number_format((int) $cooperation->principal_saving, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Simpanan wajib</dt>
                            <dd class="mt-1 font-semibold text-slate-800">Rp {{ number_format((int) $cooperation->mandatory_saving, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Status verifikasi</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->status_verval ? 'Terverifikasi' : 'Belum terverifikasi' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="gerai-heading">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Perkembangan usaha</p>
                            <h2 id="gerai-heading" class="mt-2 text-2xl font-black text-slate-900">Pembangunan gerai</h2>
                        </div>
                        <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                            {{ $geraiStatusLabels[$gerai?->gerai_status ?? ''] ?? 'Belum diisi' }}
                        </span>
                    </div>
                    @if ($gerai)
                        <div class="mt-6">
                            <div class="mb-2 flex justify-between text-sm">
                                <span class="font-semibold text-slate-600">Progres pengembang</span>
                                <span class="font-extrabold text-slate-800">
                                    {{ $gerai->developer_progress !== null ? number_format((float) $gerai->developer_progress, 0, ',', '.') . '%' : 'Belum diisi' }}
                                </span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-rose-500"
                                    style="width: {{ min(100, max(0, (float) ($gerai->developer_progress ?? 0))) }}%"></div>
                            </div>
                        </div>
                        <p class="mt-5 text-sm font-semibold text-slate-700">
                            Status pembangunan:
                            {{ $developmentStatusLabels[$gerai->development_status] ?? 'Belum diisi' }}
                        </p>
                        @if ($gerai->description)
                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $gerai->description }}</p>
                        @endif
                    @else
                        <p class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-sm text-slate-500">
                            Data pembangunan gerai belum tersedia.
                        </p>
                    @endif
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="rat-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Rapat anggota tahunan</p>
                    <h2 id="rat-heading" class="mt-2 text-2xl font-black text-slate-900">Riwayat RAT</h2>
                    @if ($cooperation->rats->isNotEmpty())
                        <div class="mt-5 space-y-3">
                            @foreach ($cooperation->rats as $rat)
                                <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                    <span class="text-sm font-bold text-slate-700">Rapat Anggota Tahunan</span>
                                    <time datetime="{{ $rat->rat_date->format('Y-m-d') }}"
                                        class="shrink-0 rounded-lg bg-rose-100 px-3 py-2 text-sm font-extrabold text-rose-800">
                                        {{ $rat->rat_date->format('d-m-Y') }}
                                    </time>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-sm text-slate-500">
                            Belum ada riwayat RAT yang tercatat.
                        </p>
                    @endif
                </section>
            </div>

            <aside class="space-y-6">
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="structure-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Pengelola koperasi</p>
                    <h2 id="structure-heading" class="mt-2 text-2xl font-black text-slate-900">Struktur kepengurusan</h2>

                    @foreach ([
                        'Pengawas' => $supervisors,
                        'Pengurus' => $boardMembers,
                    ] as $group => $members)
                        <div class="mt-6">
                            <h3 class="mb-3 text-sm font-extrabold uppercase tracking-wide text-slate-500">{{ $group }}</h3>
                            <dl class="space-y-3">
                                @foreach ($members as [$role, $name])
                                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                        <dt class="text-sm text-slate-500">{{ $role }}</dt>
                                        <dd class="text-right text-sm font-bold text-slate-800">
                                            {{ $name ?: 'Belum diisi' }}
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endforeach

                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <h3 class="mb-3 text-sm font-extrabold uppercase tracking-wide text-slate-500">Manager</h3>
                        @if ($manager?->has_manager)
                            <dl class="space-y-3">
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="text-sm text-slate-500">Nama</dt>
                                    <dd class="text-right text-sm font-bold text-slate-800">{{ $manager->name ?: 'Belum diisi' }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="text-sm text-slate-500">Jumlah pegawai</dt>
                                    <dd class="text-right text-sm font-bold text-slate-800">
                                        {{ $manager->employee_count !== null ? number_format($manager->employee_count, 0, ',', '.') : 'Belum diisi' }}
                                    </dd>
                                </div>
                                @if ($manager->description)
                                    <p class="rounded-xl bg-slate-50 p-3 text-sm leading-6 text-slate-600">{{ $manager->description }}</p>
                                @endif
                            </dl>
                        @elseif ($manager)
                            <p class="text-sm text-slate-500">Koperasi belum memiliki manager.</p>
                        @else
                            <p class="text-sm text-slate-500">Data manager belum tersedia.</p>
                        @endif
                    </div>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="sarpras-heading">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Fasilitas</p>
                            <h2 id="sarpras-heading" class="mt-2 text-xl font-black text-slate-900">Sarpras tersedia</h2>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">
                            {{ $availableSarpras->count() }} item
                        </span>
                    </div>
                    @if ($availableSarpras->isNotEmpty())
                        <ul class="mt-5 space-y-2">
                            @foreach ($availableSarpras as $item)
                                <li class="flex items-start gap-2 text-sm text-slate-700">
                                    <span class="mt-0.5 text-emerald-600" aria-hidden="true">✓</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-5 text-sm text-slate-500">Belum ada sarana dan prasarana yang tercatat tersedia.</p>
                    @endif
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="administration-heading">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Dokumen</p>
                            <h2 id="administration-heading" class="mt-2 text-xl font-black text-slate-900">Administrasi tersedia</h2>
                        </div>
                        <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-extrabold text-sky-700">
                            {{ $availableAdministrations->count() }} dokumen
                        </span>
                    </div>
                    @if ($availableAdministrations->isNotEmpty())
                        <ul class="mt-5 space-y-2">
                            @foreach ($availableAdministrations as $item)
                                <li class="flex items-start gap-2 text-sm text-slate-700">
                                    <span class="mt-0.5 text-sky-600" aria-hidden="true">✓</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-5 text-sm text-slate-500">Belum ada administrasi yang tercatat tersedia.</p>
                    @endif
                </section>
            </aside>
        </div>

        <section class="mx-auto mt-8 max-w-7xl px-4 sm:px-6 lg:px-8" aria-labelledby="map-heading">
            <div class="mb-5">
                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Kunjungi koperasi</p>
                <h2 id="map-heading" class="mt-2 text-2xl font-black text-slate-900">Alamat dan lokasi</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $cooperation->full_address ?: 'Alamat belum diisi' }}</p>
                @if ($location)
                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ $location }}</p>
                @endif
            </div>
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-lg shadow-slate-900/5">
                <iframe src="https://maps.google.com/maps?q={{ urlencode($mapQuery) }}&amp;output=embed"
                    title="Peta lokasi {{ $cooperation->name }}"
                    class="h-[320px] w-full sm:h-[420px]" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </section>

        <section class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8" aria-labelledby="photos-heading">
            <div class="mb-5">
                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-rose-700">Dokumentasi</p>
                <h2 id="photos-heading" class="mt-2 text-2xl font-black text-slate-900">Foto koperasi</h2>
            </div>
            @if ($cooperation->images->isNotEmpty())
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cooperation->images as $image)
                        <figure class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <a href="{{ asset('storage/' . $image->path) }}" target="_blank" rel="noopener noreferrer"
                                aria-label="Buka foto {{ $loop->iteration }} koperasi {{ $cooperation->name }}">
                                <img src="{{ asset('storage/' . $image->path) }}"
                                    alt="Foto {{ $loop->iteration }} {{ $cooperation->name }}" loading="lazy"
                                    class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                            </a>
                            <figcaption class="px-4 py-3 text-sm font-semibold text-slate-600">
                                Dokumentasi {{ $loop->iteration }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                    <p class="font-semibold text-slate-700">Foto koperasi belum tersedia.</p>
                    <p class="mt-1 text-sm text-slate-500">Dokumentasi akan tampil di sini setelah diunggah.</p>
                </div>
            @endif
        </section>
    </main>
</x-guest-layout>
