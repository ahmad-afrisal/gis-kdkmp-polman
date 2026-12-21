@php
    $contact = $data ?? null;
    $sections = [
        [
            'title' => 'Ketua',
            'fields' => [
                ['name' => 'leader_name', 'label' => 'Nama Ketua'],
                ['name' => 'leader_phone_number', 'label' => 'Kontak Ketua', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Wakil Ketua Bidang Anggota',
            'fields' => [
                ['name' => 'name_of_deputy_member', 'label' => 'Nama Wakil Ketua'],
                ['name' => 'deputy_member_phone_number', 'label' => 'Kontak Wakil Ketua', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Wakil Ketua Bidang Usaha',
            'fields' => [
                ['name' => 'name_of_deputy_business', 'label' => 'Nama Wakil Ketua'],
                ['name' => 'deputy_business_phone_number', 'label' => 'Kontak Wakil Ketua', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Sekretaris',
            'fields' => [
                ['name' => 'name_of_secretary', 'label' => 'Nama Sekretaris'],
                ['name' => 'secretary_phone_number', 'label' => 'Kontak Sekretaris', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Bendahara',
            'fields' => [
                ['name' => 'name_of_treasurer', 'label' => 'Nama Bendahara'],
                ['name' => 'treasurer_phone_number', 'label' => 'Kontak Bendahara', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Ketua Pengawas',
            'fields' => [
                ['name' => 'head_supervisory_board_name', 'label' => 'Nama Ketua Pengawas'],
                ['name' => 'head_supervisory_board_phone_number', 'label' => 'No. Telp Ketua Pengawas', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Anggota Pengawas I',
            'fields' => [
                ['name' => 'member_supervisory_board_i_name', 'label' => 'Nama Anggota Pengawas I'],
                ['name' => 'member_supervisory_board_i_phone_number', 'label' => 'No. Telp Anggota Pengawas I', 'type' => 'tel'],
            ],
        ],
        [
            'title' => 'Anggota Pengawas II',
            'fields' => [
                ['name' => 'member_supervisory_board_ii_name', 'label' => 'Nama Anggota Pengawas II'],
                ['name' => 'member_supervisory_board_ii_phone_number', 'label' => 'No. Telp Anggota Pengawas II', 'type' => 'tel'],
            ],
        ],
    ];
@endphp

<form
    action="{{ $editing ? route('contact-managements.update', $contact->id) : route('contact-managements.store') }}"
    method="post"
    class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="space-y-6 p-4 sm:p-6 lg:p-8">
        <section>
            <label for="cooperation_id" class="mb-2 block text-sm font-semibold text-gray-800">Pilih KDMP</label>
            <select
                name="cooperation_id"
                id="cooperation_id"
                class="contact-management-select w-full"
                data-placeholder="Cari nama atau ID KDMP..."
                aria-describedby="cooperation-help">
                <option value=""></option>
                @foreach ($cooperations as $id => $name)
                    <option value="{{ $id }}"
                        {{ old('cooperation_id', $contact->cooperation_id ?? '') == $id ? 'selected' : '' }}>
                        {{ $id }} - {{ $name }}
                    </option>
                @endforeach
            </select>
            <p id="cooperation-help" class="mt-2 text-xs text-gray-500">Ketik nama atau ID untuk mencari KDMP.</p>
            @error('cooperation_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </section>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach ($sections as $section)
                <section class="rounded-xl border border-gray-200 bg-gray-50/70 p-4 sm:p-5">
                    <h2 class="mb-4 border-b border-gray-200 pb-3 text-sm font-bold text-gray-800">
                        {{ $section['title'] }}
                    </h2>
                    <div class="space-y-4">
                        @foreach ($section['fields'] as $field)
                            <div>
                                <label for="{{ $field['name'] }}" class="mb-1.5 block text-sm font-medium text-gray-700">
                                    {{ $field['label'] }}
                                </label>
                                <input
                                    id="{{ $field['name'] }}"
                                    type="{{ $field['type'] ?? 'text' }}"
                                    name="{{ $field['name'] }}"
                                    value="{{ old($field['name'], data_get($contact, $field['name'])) }}"
                                    @if (($field['type'] ?? '') === 'tel') inputmode="tel" autocomplete="tel" @endif
                                    class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-100"
                                    @error($field['name']) aria-invalid="true" @enderror>
                                @error($field['name'])
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-4 py-4 sm:flex-row sm:justify-end sm:px-6 lg:px-8">
        <a
            href="{{ route('contact-managements.index') }}"
            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">
            Kembali
        </a>
        <button
            type="submit"
            class="inline-flex min-h-11 items-center justify-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
            Simpan Kontak
        </button>
    </div>
</form>
