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
        <label for="cooperation_id" class="block text-gray-700 font-bold mb-2">Pilih Nama Koperasi Merah Putih (KDKMP)</label>
        <select id="cooperation_id" name="cooperation_id" required class="block w-full">
            <option value="">-- Cari dan Pilih KDKMP --</option>
            @foreach ($cooperations as $cooperation)
                <option value="{{ $cooperation->id }}"
                    {{ (string) old('cooperation_id', $gerai->cooperation_id ?? '') === (string) $cooperation->id ? 'selected' : '' }}>
                    {{ $cooperation->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label for="development_status" class="block text-gray-700 font-bold mb-2">Status Pembangunan</label>
        <select id="development_status" name="development_status" required class="block w-full border border-gray-300 rounded-lg py-2 px-4">
            <option value="belum_terbangun" {{ old('development_status', $gerai->development_status ?? 'belum_terbangun') === 'belum_terbangun' ? 'selected' : '' }}>Belum Terbangun</option>
            <option value="proses_pembangunan" {{ old('development_status', $gerai->development_status ?? '') === 'proses_pembangunan' ? 'selected' : '' }}>Proses Pembangunan</option>
            <option value="telah_terbangun" {{ old('development_status', $gerai->development_status ?? '') === 'telah_terbangun' ? 'selected' : '' }}>Telah Terbangun</option>
        </select>
    </div>

    <div class="mb-4 grid gap-4 sm:grid-cols-2">
        <div>
            <label for="developer_progress" class="block text-gray-700 font-bold mb-2">Persentase Pembangunan Pengembang <span class="font-normal text-gray-500">(opsional)</span></label>
            <input id="developer_progress" type="number" min="0" max="100" step="0.01" name="developer_progress"
                value="{{ old('developer_progress', $gerai->developer_progress ?? '') }}"
                class="block w-full border border-gray-300 rounded-lg py-2 px-4" placeholder="0-100%">
        </div>
        <div>
            <label for="field_progress" class="block text-gray-700 font-bold mb-2">Persentase Pembangunan Lapangan <span class="font-normal text-gray-500">(opsional)</span></label>
            <input id="field_progress" type="number" min="0" max="100" step="0.01" name="field_progress"
                value="{{ old('field_progress', $gerai->field_progress ?? '') }}"
                class="block w-full border border-gray-300 rounded-lg py-2 px-4" placeholder="0-100%">
        </div>
    </div>

    <div class="mb-4">
        <label for="gerai_status" class="block text-gray-700 font-bold mb-2">Status Gerai</label>
        <select id="gerai_status" name="gerai_status" required class="block w-full border border-gray-300 rounded-lg py-2 px-4">
            <option value="belum_ada" {{ old('gerai_status', $gerai->gerai_status ?? 'belum_ada') === 'belum_ada' ? 'selected' : '' }}>Belum Ada</option>
            <option value="belum_buka" {{ old('gerai_status', $gerai->gerai_status ?? '') === 'belum_buka' ? 'selected' : '' }}>Belum Buka</option>
            <option value="operasional" {{ old('gerai_status', $gerai->gerai_status ?? '') === 'operasional' ? 'selected' : '' }}>Operasional</option>
        </select>
    </div>

    <div class="mb-6">
        <label for="description" class="block text-gray-700 font-bold mb-2">Keterangan <span class="font-normal text-gray-500">(opsional)</span></label>
        <textarea id="description" name="description" rows="4" class="block w-full border border-gray-300 rounded-lg py-2 px-4">{{ old('description', $gerai->description ?? '') }}</textarea>
    </div>

    <div class="flex space-x-2">
        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-lg">Simpan</button>
        <a href="{{ route('cooperation-gerais.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow-lg">Kembali</a>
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
