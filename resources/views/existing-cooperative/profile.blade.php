<x-guest-layout>
    @php
        $cooperative = $existingCooperative;
        $coverImage = $cooperative->images->first();
        $location = collect([$cooperative->village->name ?? null, $cooperative->district->name ?? null])
            ->filter()
            ->implode(', ');
        $hasCoordinates = is_numeric($cooperative->latitude)
            && is_numeric($cooperative->longitude)
            && $cooperative->latitude >= -90
            && $cooperative->latitude <= 90
            && $cooperative->longitude >= -180
            && $cooperative->longitude <= 180;
        $mapQuery = $hasCoordinates
            ? $cooperative->latitude . ',' . $cooperative->longitude
            : collect([$cooperative->name, $cooperative->address, $location, 'Polewali Mandar'])
                ->filter()
                ->implode(', ');
    @endphp

    <main class="min-h-screen bg-slate-50 pb-16">
        <section class="relative isolate overflow-hidden bg-slate-950">
            @if ($coverImage)
                <img src="{{ asset('storage/' . $coverImage->path) }}" alt="Foto {{ $cooperative->name }}"
                    class="absolute inset-0 -z-20 h-full w-full object-cover opacity-35">
            @endif
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-emerald-950 via-slate-950/90 to-slate-900"></div>
            <div class="absolute -right-24 -top-32 -z-10 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl"></div>

            <div class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 sm:pb-24 lg:px-8">
                <a href="{{ route('welcome') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/20">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke peta koperasi
                </a>

                <div class="mt-14 max-w-3xl sm:mt-20">
                    <p
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-emerald-300/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                        Profil Koperasi Existing
                    </p>
                    <h1 class="mt-5 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                        {{ $cooperative->name }}
                    </h1>
                    <p class="mt-5 max-w-2xl text-base leading-7 text-slate-200 sm:text-lg">
                        {{ $cooperative->businessActivity->name ?? 'Koperasi lokal' }}
                        @if ($location)
                            <span class="text-emerald-200">· {{ $location }}</span>
                        @endif
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @if ($cooperative->phone_number)
                            <a href="tel:{{ $cooperative->phone_number }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-400 px-5 py-3 text-sm font-extrabold text-emerald-950 transition hover:bg-emerald-300">
                                Hubungi koperasi <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                            Lihat lokasi <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </div>

                <div class="mt-12 grid max-w-3xl grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Anggota</p>
                        <p class="mt-2 text-2xl font-black text-white">
                            {{ number_format((int) $cooperative->number_of_members, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Status</p>
                        <p class="mt-2 text-lg font-extrabold text-white">
                            {{ $cooperative->cooperativeStatus->name ?? 'Belum diisi' }}
                        </p>
                    </div>
                    <div
                        class="col-span-2 rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur sm:col-span-1">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Ketua</p>
                        <p class="mt-2 truncate text-lg font-extrabold text-white">
                            {{ $cooperative->chairperson_name ?: 'Belum diisi' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto mt-7 grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.15fr_.85fr] lg:px-8">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                aria-labelledby="about-heading">
                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-emerald-700">Tentang koperasi</p>
                <h2 id="about-heading" class="mt-2 text-2xl font-black text-slate-900">Mengenal lebih dekat</h2>
                <p class="mt-4 leading-7 text-slate-600">
                    {{ $cooperative->name }} merupakan koperasi
                    {{ strtolower($cooperative->type_of_cooperative ?: 'lokal') }} yang berlokasi di
                    {{ $location ?: 'wilayah Polewali Mandar' }}.
                    Koperasi ini memiliki {{ number_format((int) $cooperative->number_of_members, 0, ',', '.') }}
                    anggota dan menjalankan kegiatan usaha
                    {{ strtolower($cooperative->businessActivity->name ?? 'yang tercatat pada basis data') }}.
                </p>

                <dl class="mt-7 grid gap-x-8 gap-y-5 border-t border-slate-100 pt-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Bentuk koperasi</dt>
                        <dd class="mt-1 font-semibold text-slate-800">
                            {{ $cooperative->form_of_cooperative ?: 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Jenis koperasi</dt>
                        <dd class="mt-1 font-semibold text-slate-800">
                            {{ $cooperative->type_of_cooperative ?: 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Model pengelolaan</dt>
                        <dd class="mt-1 font-semibold text-slate-800">
                            {{ $cooperative->management_model ?: 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Kelompok koperasi</dt>
                        <dd class="mt-1 font-semibold text-slate-800">
                            {{ $cooperative->cooperative_group ?: 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Nomor badan hukum</dt>
                        <dd class="mt-1 font-semibold text-slate-800">
                            {{ $cooperative->legal_entity_number ?: 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Kode pos</dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $cooperative->postal_code ?: 'Belum diisi' }}
                        </dd>
                    </div>
                </dl>
            </section>

            <aside class="space-y-6">
                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="contact-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-emerald-700">Kunjungi kami</p>
                    <h2 id="contact-heading" class="mt-2 text-xl font-black text-slate-900">Alamat & kontak</h2>
                    <p class="mt-4 leading-6 text-slate-600">{{ $cooperative->address ?: 'Alamat belum diisi' }}</p>
                    @if ($location)
                        <p class="mt-2 text-sm font-semibold text-slate-500">{{ $location }}</p>
                    @endif
                    <div class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-sm">
                        @if ($cooperative->phone_number)
                            <p><span class="font-bold text-slate-500">Telepon:</span>
                                <a class="font-semibold text-emerald-700 hover:underline"
                                    href="tel:{{ $cooperative->phone_number }}">{{ $cooperative->phone_number }}</a>
                            </p>
                        @endif
                        @if ($cooperative->email)
                            <p><span class="font-bold text-slate-500">Email:</span>
                                <a class="break-all font-semibold text-emerald-700 hover:underline"
                                    href="mailto:{{ $cooperative->email }}">{{ $cooperative->email }}</a>
                            </p>
                        @endif
                    </div>
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="rat-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-emerald-700">Rapat Anggota Tahunan</p>
                    <h2 id="rat-heading" class="mt-2 text-xl font-black text-slate-900">Riwayat RAT</h2>

                    @if ($cooperative->rats->isNotEmpty())
                        <div class="mt-5 max-h-64 space-y-3 overflow-y-auto pr-2" role="list">
                            @foreach ($cooperative->rats as $rat)
                                <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3"
                                    role="listitem">
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">RAT Koperasi</p>
                                        <p class="mt-1 text-xs text-slate-500">Tanggal pelaksanaan</p>
                                    </div>
                                    <time datetime="{{ $rat->rat_date->format('Y-m-d') }}"
                                        class="shrink-0 rounded-lg bg-emerald-100 px-3 py-2 text-sm font-extrabold text-emerald-800">
                                        {{ $rat->rat_date->format('d-m-Y') }}
                                    </time>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                            <p class="font-semibold text-slate-700">Belum ada riwayat RAT.</p>
                            <p class="mt-1 text-sm text-slate-500">Tanggal RAT akan tampil setelah data ditambahkan.</p>
                        </div>
                    @endif
                </section>

                <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5 sm:p-8"
                    aria-labelledby="management-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-emerald-700">Pengurus</p>
                    <h2 id="management-heading" class="mt-2 text-xl font-black text-slate-900">Struktur pengurus</h2>
                    <dl class="mt-5 space-y-4">
                        @foreach ([
        'Ketua' => $cooperative->chairperson_name,
        'Wakil ketua keanggotaan' => $cooperative->vice_chairperson_membership_name,
        'Wakil ketua bidang usaha' => $cooperative->vice_chairperson_business_operations_name,
        'Sekretaris' => $cooperative->secretary_name,
        'Bendahara' => $cooperative->treasurer_name,
        'Ketua pengawas' => $cooperative->head_supervisory_board_name,
        'Anggota pengawas I' => $cooperative->member_supervisory_board_i_name,
        'Anggota pengawas II' => $cooperative->member_supervisory_board_ii_name,
    ] as $role => $name)
                            @if ($name)
                                <div
                                    class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                    <dt class="text-sm text-slate-500">{{ $role }}</dt>
                                    <dd class="text-right text-sm font-bold text-slate-800">{{ $name }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </section>
            </aside>
        </div>

        <section class="mx-auto mt-8 max-w-7xl px-4 sm:px-6 lg:px-8" aria-labelledby="map-heading">
            <div class="mb-5">
                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-emerald-700">Temukan lokasi</p>
                <h2 id="map-heading" class="mt-2 text-2xl font-black text-slate-900">Lokasi koperasi di peta</h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $hasCoordinates ? 'Peta menggunakan titik koordinat koperasi.' : 'Peta menampilkan pencarian berdasarkan alamat koperasi.' }}
                </p>
            </div>
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-lg shadow-slate-900/5">
                <iframe
                    src="https://maps.google.com/maps?q={{ urlencode($mapQuery) }}&amp;output=embed"
                    title="Peta lokasi {{ $cooperative->name }}"
                    class="h-[320px] w-full sm:h-[420px]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </section>

        <section class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8" aria-labelledby="gallery-heading">
            <div class="mb-5">
                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-emerald-700">Dokumentasi</p>
                <h2 id="gallery-heading" class="mt-2 text-2xl font-black text-slate-900">Foto-foto koperasi</h2>
                <p class="mt-1 text-sm text-slate-600">Lihat dokumentasi kegiatan dan fasilitas koperasi.</p>
            </div>
            @if ($cooperative->images->isNotEmpty())
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cooperative->images as $image)
                        <figure class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <a href="{{ asset('storage/' . $image->path) }}" target="_blank" rel="noopener noreferrer"
                                aria-label="Buka foto {{ $loop->iteration }} koperasi {{ $cooperative->name }}">
                                <img src="{{ asset('storage/' . $image->path) }}"
                                    alt="Foto {{ $loop->iteration }} {{ $cooperative->name }}" loading="lazy"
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
