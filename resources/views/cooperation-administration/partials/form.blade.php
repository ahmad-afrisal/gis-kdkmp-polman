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

    <div class="mb-6">
        <label for="cooperation_id" class="block text-gray-700 font-bold mb-2">Pilih Nama Koperasi Merah Putih (KDKMP)</label>
        <select id="cooperation_id" name="cooperation_id" required class="block w-full">
            <option value="">-- Cari dan Pilih KDKMP --</option>
            @foreach ($cooperations as $cooperation)
                <option value="{{ $cooperation->id }}"
                    {{ (string) old('cooperation_id', $administration->cooperation_id ?? '') === (string) $cooperation->id ? 'selected' : '' }}>
                    {{ $cooperation->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold text-gray-800">Daftar Administrasi</h2>
        <span class="text-sm text-gray-500">Nilai default: Belum Ada</span>
    </div>

    <div class="divide-y divide-gray-100 border-y border-gray-200">
        @foreach ($administrationItems as $key => $label)
            @php
                $currentValue = old("items.{$key}", $administration->items[$key] ?? false);
            @endphp
            <div class="grid gap-3 py-4 sm:grid-cols-[1fr_260px] sm:items-center">
                <div class="font-medium text-gray-800">
                    <span class="mr-2 text-gray-400">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}.</span>
                    {{ $label }}
                </div>
                <div class="flex items-center gap-6">
                    <label class="inline-flex items-center">
                        <input type="radio" name="items[{{ $key }}]" value="1" class="text-green-600"
                            {{ (int) $currentValue === 1 ? 'checked' : '' }}>
                        <span class="ml-2">Ada</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="items[{{ $key }}]" value="0" class="text-red-600"
                            {{ (int) $currentValue === 0 ? 'checked' : '' }}>
                        <span class="ml-2">Belum Ada</span>
                    </label>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 flex space-x-2">
        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-lg">Simpan</button>
        <a href="{{ route('cooperation-administrations.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow-lg">Kembali</a>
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
