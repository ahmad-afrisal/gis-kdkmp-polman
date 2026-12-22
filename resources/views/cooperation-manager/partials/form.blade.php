<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    #cooperation_id + .select2-container,
    #cooperation_id.select2-hidden-accessible + .select2-container { width: 100% !important; }
    #cooperation_id + .select2-container .select2-selection--single,
    #cooperation_id.select2-hidden-accessible + .select2-container .select2-selection--single {
        height: 42px; border: 1px solid #d1d5db; border-radius: 8px;
    }
    #cooperation_id + .select2-container .select2-selection__rendered,
    #cooperation_id.select2-hidden-accessible + .select2-container .select2-selection__rendered {
        height: 42px; line-height: 42px; padding-left: 16px; color: #374151;
    }
    #cooperation_id + .select2-container .select2-selection__arrow,
    #cooperation_id.select2-hidden-accessible + .select2-container .select2-selection__arrow {
        height: 40px; right: 8px;
    }
</style>

@if ($errors->any())
    <div class="mb-5 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="mb-4">
        <label for="cooperation_id" class="block text-gray-700 font-bold mb-2">Pilih Koperasi Merah Putih (KDKMP)</label>
        <select id="cooperation_id" name="cooperation_id" required class="block w-full">
            <option value="">-- Cari dan Pilih KDKMP --</option>
            @foreach ($cooperations as $cooperation)
                <option value="{{ $cooperation->id }}"
                    {{ (string) old('cooperation_id', $manager->cooperation_id ?? '') === (string) $cooperation->id ? 'selected' : '' }}>
                    {{ $cooperation->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-bold mb-2">Status Manager</label>
        <div class="flex gap-6">
            <label class="inline-flex items-center">
                <input type="radio" name="has_manager" value="1" class="text-green-600"
                    {{ old('has_manager', $manager->has_manager ?? 1) == 1 ? 'checked' : '' }}>
                <span class="ml-2">Ada</span>
            </label>
            <label class="inline-flex items-center">
                <input type="radio" name="has_manager" value="0" class="text-red-600"
                    {{ old('has_manager', $manager->has_manager ?? 1) == 0 ? 'checked' : '' }}>
                <span class="ml-2">Belum Ada</span>
            </label>
        </div>
    </div>

    <div class="mb-4">
        <label for="name" class="block text-gray-700 font-bold mb-2">Nama Manager <span class="font-normal text-gray-500">(opsional)</span></label>
        <input id="name" type="text" name="name" value="{{ old('name', $manager->name ?? '') }}"
            class="block w-full border border-gray-300 rounded-lg py-2 px-4">
    </div>

    <div class="mb-4">
        <label for="contact" class="block text-gray-700 font-bold mb-2">Kontak Manager <span class="font-normal text-gray-500">(opsional)</span></label>
        <input id="contact" type="text" name="contact" value="{{ old('contact', $manager->contact ?? '') }}"
            class="block w-full border border-gray-300 rounded-lg py-2 px-4">
    </div>

    <div class="mb-4">
        <label for="employee_count" class="block text-gray-700 font-bold mb-2">Jumlah Karyawan <span class="font-normal text-gray-500">(opsional)</span></label>
        <input id="employee_count" type="number" min="0" name="employee_count"
            value="{{ old('employee_count', $manager->employee_count ?? '') }}"
            class="block w-full border border-gray-300 rounded-lg py-2 px-4">
    </div>

    <div class="mb-6">
        <label for="description" class="block text-gray-700 font-bold mb-2">Keterangan <span class="font-normal text-gray-500">(opsional)</span></label>
        <textarea id="description" name="description" rows="4"
            class="block w-full border border-gray-300 rounded-lg py-2 px-4">{{ old('description', $manager->description ?? '') }}</textarea>
    </div>

    <div class="flex space-x-2">
        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-lg">Simpan</button>
        <a href="{{ route('cooperation-managers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow-lg">Kembali</a>
    </div>
</form>

<script>
    function initCooperationSelect2() {
        if (!window.jQuery || !window.jQuery.fn.select2) return;
        $('#cooperation_id').select2({
            width: '100%',
            placeholder: '-- Cari dan Pilih KDKMP --',
            allowClear: true
        });
    }

    if (window.jQuery && window.jQuery.fn.select2) {
        initCooperationSelect2();
    } else {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        script.onload = initCooperationSelect2;
        document.head.appendChild(script);
    }
</script>
