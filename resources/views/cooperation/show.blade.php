<x-app-layout>
    <div x-data="{ open: false }" class="flex min-h-screen bg-slate-50">
        @include('components.sidebar')
        <div x-show="open" @click="open = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

        <main class="min-w-0 flex-1 overflow-y-auto">
            @include('components.header')

            <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('dashboard') }}" class="hover:text-emerald-700">Home</a>
                    <span>›</span>
                    <a href="{{ route('cooperations.index') }}" class="hover:text-emerald-700">Koperasi Merah Putih</a>
                    <span>›</span>
                    <span class="font-semibold text-slate-700">Detail</span>
                </nav>

                <section class="rounded-3xl bg-gradient-to-r from-emerald-800 to-teal-700 p-6 text-white shadow-lg sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-100">Profil Koperasi</p>
                    <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">{{ $cooperation->name }}</h1>
                    <p class="mt-2 text-sm text-emerald-50">
                        {{ $cooperation->village?->name ?? 'Desa belum diisi' }},
                        {{ $cooperation->village?->district?->name ?? 'Kecamatan belum diisi' }}
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        @can('cooperations.edit')
                            <a href="{{ route('cooperations.edit', $cooperation) }}"
                                class="rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-emerald-800 hover:bg-emerald-50">Edit Data</a>
                        @endcan
                        <a href="{{ route('cooperations.index') }}"
                            class="rounded-xl border border-white/40 px-4 py-2.5 text-sm font-bold text-white hover:bg-white/10">Kembali ke Daftar</a>
                    </div>
                </section>

                @php
                    $details = [
                        'Informasi Umum' => [
                            'Nomor SK AHU' => $cooperation->legal_entity_number ?: '-',
                            'Tanggal SK AHU' => $cooperation->date_legal_entity_number
                                ? \Illuminate\Support\Carbon::parse($cooperation->date_legal_entity_number)->format('d-m-Y')
                                : '-',
                            'Alamat' => $cooperation->full_address ?: '-',
                            'Business Assistant' => $cooperation->bussinessAssistant?->name ?: '-',
                            'Subdomain' => $cooperation->subdomain ?: '-',
                        ],
                        'Kontak dan Keanggotaan' => [
                            'Nama Ketua' => $cooperation->leader_name ?: '-',
                            'Nomor Telepon' => $cooperation->phone ?: '-',
                            'Email' => $cooperation->email ?: '-',
                            'Jumlah Anggota' => $cooperation->formSeven?->number_of_member === null
                                ? 'Belum diisi'
                                : number_format((int) $cooperation->formSeven->number_of_member, 0, ',', '.'),
                            'Simpanan Pokok' => $cooperation->principal_saving === null
                                ? 'Belum diisi'
                                : 'Rp ' . number_format((int) $cooperation->principal_saving, 0, ',', '.'),
                            'Simpanan Wajib' => $cooperation->mandatory_saving === null
                                ? 'Belum diisi'
                                : 'Rp ' . number_format((int) $cooperation->mandatory_saving, 0, ',', '.'),
                        ],
                        'Status' => [
                            'Status Verval' => $cooperation->status_verval ? 'Terverifikasi' : 'Belum',
                            'NIB' => $cooperation->nib ? 'Ada' : 'Tidak ada',
                            'Akun Microsite' => $cooperation->microsite_account ? 'Ada' : 'Tidak ada',
                        ],
                    ];

                    $outlets = [
                        'Gerai Sembako' => $cooperation->grocery_outlet,
                        'Gerai Apotek' => $cooperation->village_pharmacy_outlet,
                        'Kantor Koperasi' => $cooperation->coopeative_office_outlet,
                        'Simpan Pinjam' => $cooperation->savings_and_loan_outlet,
                        'Gerai Klinik' => $cooperation->village_clinic_outlet,
                        'Cold Storage' => $cooperation->cold_storage_outlet,
                        'Gerai Logistik' => $cooperation->logistics_outlet,
                        'Gerai Pupuk' => $cooperation->fertilize_outlet,
                        'Pangkalan LPG' => $cooperation->lpg_base_outlet,
                        'Agen POS' => $cooperation->postal_agent_outlet,
                        'Laku Pandai' => $cooperation->smart_agent_outlet,
                    ];
                @endphp

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    @foreach ($details as $title => $items)
                        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <h2 class="text-lg font-bold text-slate-900">{{ $title }}</h2>
                            <dl class="mt-4 divide-y divide-slate-100">
                                @foreach ($items as $label => $value)
                                    <div class="flex items-start justify-between gap-4 py-3">
                                        <dt class="text-sm text-slate-500">{{ $label }}</dt>
                                        <dd class="text-right text-sm font-semibold text-slate-800">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </section>
                    @endforeach
                </div>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Ketersediaan Gerai</h2>
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($outlets as $label => $available)
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                                <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $available ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $available ? 'Ada' : 'Tidak ada' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Koordinat</h2>
                    <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm text-slate-500">Latitude</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->latitude ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-slate-500">Longitude</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $cooperation->longtitude ?: '-' }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </main>
    </div>
</x-app-layout>
