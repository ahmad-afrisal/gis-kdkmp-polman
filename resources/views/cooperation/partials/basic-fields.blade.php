@php
    $formCooperation = $cooperation ?? null;
    $value = fn (string $field, mixed $default = null) => old(
        $field,
        data_get($formCooperation, $field, $default),
    );
@endphp

<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
    <div class="mb-5">
        <h2 class="text-lg font-bold text-slate-900">Profil Koperasi</h2>
        <p class="mt-1 text-sm text-slate-500">Lengkapi identitas, wilayah, kontak, dan data dasar koperasi.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="md:col-span-2">
            <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Koperasi <span class="text-rose-600">*</span></label>
            <input id="name" type="text" name="name" value="{{ $value('name') }}" required maxlength="255"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="legal_entity_number" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor SK AHU</label>
            <input id="legal_entity_number" type="text" name="legal_entity_number" value="{{ $value('legal_entity_number') }}"
                maxlength="255" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('legal_entity_number') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_legal_entity_number" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal SK AHU</label>
            <input id="date_legal_entity_number" type="date" name="date_legal_entity_number"
                value="{{ $value('date_legal_entity_number') }}"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('date_legal_entity_number') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label for="full_address" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-600">*</span></label>
            <textarea id="full_address" name="full_address" rows="3" required
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ $value('full_address') }}</textarea>
            @error('full_address') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="village_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Desa/Kelurahan <span class="text-rose-600">*</span></label>
            <select id="village_id" name="village_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">-- Pilih Desa/Kelurahan --</option>
                @foreach ($villages as $id => $name)
                    <option value="{{ $id }}" @selected($value('village_id') == $id)>{{ $id }} - {{ $name }}</option>
                @endforeach
            </select>
            @error('village_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="bussiness_assistant_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Business Assistant <span class="text-rose-600">*</span></label>
            <select id="bussiness_assistant_id" name="bussiness_assistant_id" required
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">-- Pilih Business Assistant --</option>
                @foreach ($bussinessAssistants as $id => $name)
                    <option value="{{ $id }}" @selected($value('bussiness_assistant_id') == $id)>{{ $id }} - {{ $name }}</option>
                @endforeach
            </select>
            @error('bussiness_assistant_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor Telepon</label>
            <input id="phone" type="text" name="phone" value="{{ $value('phone') }}" maxlength="20"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('phone') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ $value('email') }}" maxlength="255"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="principal_saving" class="mb-1.5 block text-sm font-semibold text-slate-700">Simpanan Pokok (Rp)</label>
            <input id="principal_saving" type="number" name="principal_saving" value="{{ $value('principal_saving') }}" min="0" step="1"
                placeholder="Opsional"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('principal_saving') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="mandatory_saving" class="mb-1.5 block text-sm font-semibold text-slate-700">Simpanan Wajib (Rp)</label>
            <input id="mandatory_saving" type="number" name="mandatory_saving" value="{{ $value('mandatory_saving') }}" min="0" step="1"
                placeholder="Opsional"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('mandatory_saving') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="number_of_member" class="mb-1.5 block text-sm font-semibold text-slate-700">Jumlah Anggota</label>
            <input id="number_of_member" type="number" name="number_of_member"
                value="{{ old('number_of_member', data_get($formCooperation, 'formSeven.number_of_member')) }}"
                min="0" step="1" placeholder="Opsional"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('number_of_member') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="subdomain" class="mb-1.5 block text-sm font-semibold text-slate-700">Subdomain <span class="text-rose-600">*</span></label>
            <input id="subdomain" type="text" name="subdomain" value="{{ $value('subdomain') }}" required
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('subdomain') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="leader_name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Ketua</label>
            <input id="leader_name" type="text" name="leader_name" value="{{ $value('leader_name') }}" maxlength="255"
                class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('leader_name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>
</section>
