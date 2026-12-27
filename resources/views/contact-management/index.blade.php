<x-app-layout>

    <div x-data="{ open: false, uploadOpen: {{ session()->has('importErrors') || $errors->has('file_excel') ? 'true' : 'false' }} }" class="flex h-screen bg-gray-100">

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Overlay (mobile only) -->
        <div x-show="open" @click="open=false" class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden"></div>



        <x-slot name="script">
            {{-- DataTable JS --}}
            <script>
                var datatable = $('#crudTable').DataTable({
                    responsive: true,
                    ajax: {
                        url: '{!! url()->current() !!}'
                    },
                    columns: [{
                            data: 'id',
                            name: 'id',
                            width: '10%'
                        },
                        {
                            data: 'cooperation',
                            name: 'cooperation',
                        },
                        {
                            data: 'leader_name',
                            name: 'leader_name',
                            defaultContent: ''
                        },
                        {
                            data: 'leader_phone_number',
                            name: 'leader_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'name_of_deputy_member',
                            name: 'name_of_deputy_member',
                            defaultContent: ''
                        },
                        {
                            data: 'deputy_member_phone_number',
                            name: 'deputy_member_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'name_of_deputy_business',
                            name: 'name_of_deputy_business',
                            defaultContent: ''
                        },
                        {
                            data: 'deputy_business_phone_number',
                            name: 'deputy_business_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'name_of_secretary',
                            name: 'name_of_secretary',
                            defaultContent: ''
                        },
                        {
                            data: 'secretary_phone_number',
                            name: 'secretary_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'name_of_treasurer',
                            name: 'name_of_treasurer',
                            defaultContent: ''
                        },
                        {
                            data: 'treasurer_phone_number',
                            name: 'treasurer_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'head_supervisory_board_name',
                            name: 'head_supervisory_board_name',
                            defaultContent: ''
                        },
                        {
                            data: 'head_supervisory_board_phone_number',
                            name: 'head_supervisory_board_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'member_supervisory_board_i_name',
                            name: 'member_supervisory_board_i_name',
                            defaultContent: ''
                        },
                        {
                            data: 'member_supervisory_board_i_phone_number',
                            name: 'member_supervisory_board_i_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'member_supervisory_board_ii_name',
                            name: 'member_supervisory_board_ii_name',
                            defaultContent: ''
                        },
                        {
                            data: 'member_supervisory_board_ii_phone_number',
                            name: 'member_supervisory_board_ii_phone_number',
                            defaultContent: ''
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            width: '15%'
                        }
                    ]
                })
            </script>

        </x-slot>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">

            @include('components.header')

            <div class="py-12">

                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Breadcrumb -->
                    <nav class="flex items-center text-sm text-gray-600 space-x-2 mb-7">
                        <a href="{{ route('dashboard') }}" class="flex items-center hover:text-green-600">
                            <i data-lucide="home" class="w-4 h-4 mr-1"></i> Home
                        </a>
                        <span>›</span>
                        <span class="text-gray-500">Diagnosis</span>
                    </nav>

                    @if (session('success'))
                        <div class="mb-5 rounded bg-green-100 px-4 py-3 text-green-700" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-5 rounded bg-red-100 px-4 py-3 text-red-800" role="alert">
                            <p>{{ session('error') }}</p>
                            @if (session('importErrors'))
                                <ul class="mt-2 list-disc pl-5">
                                    @foreach (session('importErrors') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif

                    <div class="mb-10 flex flex-wrap gap-3">
                        @can('contact-managements.create')
                            <a href="{{ route('contact-managements.create') }}"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-4 rounded shadow-lg">
                                + Tambah Kontak Pengurus
                            </a>
                            <button type="button" @click="uploadOpen = true"
                                class="rounded bg-emerald-700 px-4 py-3 font-bold text-white shadow-lg hover:bg-emerald-800">
                                Upload Excel
                            </button>
                        @endcan
                        @can('contact-managements.view')
                            <a href="{{ route('contact-managements.export') }}"
                                class="rounded bg-blue-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-blue-700">
                                Export Excel
                            </a>
                            <a href="{{ route('contact-managements.template') }}"
                                class="rounded bg-indigo-600 px-4 py-3 font-bold text-white shadow-lg hover:bg-indigo-700">
                                Download Template
                            </a>
                        @endcan
                    </div>

                    <div x-cloak x-show="uploadOpen" @keydown.escape.window="uploadOpen = false"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                        role="dialog" aria-modal="true" aria-labelledby="contact-upload-title">
                        <div @click.outside="uploadOpen = false" class="w-full max-w-xl rounded-lg bg-white p-6 shadow-xl">
                            <div class="mb-4 flex items-start justify-between gap-4">
                                <div>
                                    <h2 id="contact-upload-title" class="text-xl font-bold text-gray-800">Upload Kontak Pengurus KDKMP</h2>
                                    <p class="mt-1 text-sm text-gray-600">Data dicocokkan menggunakan nama KDKMP yang terdaftar.</p>
                                </div>
                                <button type="button" @click="uploadOpen = false"
                                    class="text-2xl leading-none text-gray-500 hover:text-gray-800" aria-label="Tutup">&times;</button>
                            </div>
                            <p class="mb-4 rounded bg-blue-50 p-3 text-sm text-blue-800">
                                Gunakan template yang tersedia. Jika KDKMP tidak ditemukan atau tercantum lebih dari sekali,
                                seluruh file ditolak. Nomor kontak dipertahankan sebagai teks.
                            </p>
                            @if ($errors->has('file_excel'))
                                <p class="mb-4 text-sm text-red-700">{{ $errors->first('file_excel') }}</p>
                            @endif
                            <form action="{{ route('contact-managements.import') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <label for="contact-file-excel" class="mb-2 block text-sm font-semibold text-gray-700">Pilih file Excel</label>
                                <input id="contact-file-excel" type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                                    class="mb-5 block w-full rounded border border-gray-300 p-2 text-sm">
                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="uploadOpen = false"
                                        class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">Batal</button>
                                    <button type="submit"
                                        class="rounded bg-emerald-700 px-4 py-2 font-semibold text-white hover:bg-emerald-800">Proses Upload</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- DATA TABLE --}}
                    <div class="shadow overflow-hidden sm-rounded-md bg-white p-4">
                        <table id="crudTable" class="display cell-border">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama KDKMP</th>
                                    <th>Ketua</th>
                                    <th>Nomor Ketua</th>
                                    <th>Wakil Bidang Anggota</th>
                                    <th>Nomor Wakil Bidang Anggota</th>
                                    <th>Wakil Bidang Usaha</th>
                                    <th>Nomor Wakil Bidang Usaha</th>
                                    <th>Sekretaris</th>
                                    <th>Nomor Sekretaris</th>
                                    <th>Bendahara</th>
                                    <th>Nomor Bendahara</th>
                                    <th>Ketua Pengawas</th>
                                    <th>Nomor Ketua Pengawas</th>
                                    <th>Anggota Pengawas I</th>
                                    <th>Nomor Anggota Pengawas I</th>
                                    <th>Anggota Pengawas II</th>
                                    <th>Nomor Anggota Pengawas II</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

    </div>
</x-app-layout>
