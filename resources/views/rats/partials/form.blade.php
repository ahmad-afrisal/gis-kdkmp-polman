@if ($errors->any())
    <div class="mb-5 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    #cooperative_id + .select2-container,
    .cooperative-search.select2-hidden-accessible + .select2-container {
        width: 100% !important;
    }

    #cooperative_id + .select2-container .select2-selection--single,
    .cooperative-search.select2-hidden-accessible + .select2-container .select2-selection--single {
        height: 42px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
    }

    #cooperative_id + .select2-container .select2-selection__rendered,
    .cooperative-search.select2-hidden-accessible + .select2-container .select2-selection__rendered {
        height: 42px;
        line-height: 42px;
        padding-left: 16px;
        color: #374151;
    }

    #cooperative_id + .select2-container .select2-selection__arrow,
    .cooperative-search.select2-hidden-accessible + .select2-container .select2-selection__arrow {
        height: 40px;
        right: 8px;
    }

    #cooperative_id + .select2-container.select2-container--focus .select2-selection--single,
    #cooperative_id + .select2-container.select2-container--open .select2-selection--single {
        border-color: #22c55e;
        outline: none;
        box-shadow: 0 0 0 1px #22c55e;
    }
</style>

<form action="{{ $action }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="mb-4">
        <label for="cooperative_type" class="block text-gray-700 font-bold mb-2">Jenis Koperasi</label>
        <select id="cooperative_type" name="cooperative_type" required
            class="block w-full border border-gray-300 rounded-lg py-2 px-4"
            onchange="toggleCooperativeOptions(this.value)">
            <option value="">-- Pilih Jenis Koperasi --</option>
            <option value="existing" {{ old('cooperative_type', $rat->cooperative_type ?? '') === 'existing' ? 'selected' : '' }}>
                Koperasi Existing
            </option>
            <option value="merah_putih" {{ old('cooperative_type', $rat->cooperative_type ?? '') === 'merah_putih' ? 'selected' : '' }}>
                Koperasi Merah Putih
            </option>
        </select>
    </div>

    <div class="mb-4">
        <label for="cooperative_id" class="block text-gray-700 font-bold mb-2">Nama Koperasi</label>
        <select id="cooperative_id" name="cooperative_id" required
            class="cooperative-search block w-full border border-gray-300 rounded-lg py-2 px-4">
            <option value="">-- Pilih Nama Koperasi --</option>
            <optgroup label="Koperasi Existing" data-type="existing">
                @foreach ($existingCooperatives as $cooperative)
                    <option value="{{ $cooperative->id }}" data-type="existing"
                        {{ old('cooperative_type') === 'existing' && (string) old('cooperative_id') === (string) $cooperative->id ? 'selected' : '' }}
                        {{ !old('cooperative_type') && ($rat->cooperative_type ?? '') === 'existing' && $rat->cooperative_id === $cooperative->id ? 'selected' : '' }}>
                        {{ $cooperative->name }}
                    </option>
                @endforeach
            </optgroup>
            <optgroup label="Koperasi Merah Putih" data-type="merah_putih">
                @foreach ($cooperations as $cooperative)
                    <option value="{{ $cooperative->id }}" data-type="merah_putih"
                        {{ old('cooperative_type') === 'merah_putih' && (string) old('cooperative_id') === (string) $cooperative->id ? 'selected' : '' }}
                        {{ !old('cooperative_type') && ($rat->cooperative_type ?? '') === 'merah_putih' && $rat->cooperative_id === $cooperative->id ? 'selected' : '' }}>
                        {{ $cooperative->name }}
                    </option>
                @endforeach
            </optgroup>
        </select>
    </div>

    <div class="mb-6">
        <label for="rat_date" class="block text-gray-700 font-bold mb-2">Tanggal RAT</label>
        <input id="rat_date" type="date" name="rat_date"
            value="{{ old('rat_date', isset($rat) ? $rat->rat_date?->format('Y-m-d') : '') }}" required
            class="block w-full border border-gray-300 rounded-lg py-2 px-4">
    </div>

    <div class="flex space-x-2">
        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow-lg">
            Simpan
        </button>
        <a href="{{ route('rats.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow-lg">
            Kembali
        </a>
    </div>
</form>

<script>
    function loadSelect2() {
        if (!window.jQuery || !window.jQuery.fn.select2) {
            return;
        }

        const $cooperative = $('#cooperative_id');
        $cooperative.select2({
            width: '100%',
            placeholder: '-- Cari dan Pilih Nama Koperasi --',
            allowClear: true
        });
    }

    function toggleCooperativeOptions(type) {
        const select = document.getElementById('cooperative_id');
        Array.from(select.querySelectorAll('optgroup')).forEach(group => {
            group.hidden = type !== '' && group.dataset.type !== type;
        });
        Array.from(select.options).forEach(option => {
            if (option.dataset.type) {
                option.hidden = type !== '' && option.dataset.type !== type;
            }
        });

        if (type) {
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption && selectedOption.dataset.type && selectedOption.dataset.type !== type) {
                select.value = '';
                if (window.jQuery) {
                    $(select).trigger('change');
                }
            }
        }

        if (window.jQuery && $(select).hasClass('select2-hidden-accessible')) {
            $(select).trigger('change.select2');
        }
    }

    if (!window.jQuery) {
        const select2Script = document.createElement('script');
        select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        select2Script.onload = loadSelect2;
        document.head.appendChild(select2Script);
    } else if (!window.jQuery.fn.select2) {
        const select2Script = document.createElement('script');
        select2Script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js';
        select2Script.onload = loadSelect2;
        document.head.appendChild(select2Script);
    } else {
        loadSelect2();
    }

    toggleCooperativeOptions(document.getElementById('cooperative_type').value);
</script>
