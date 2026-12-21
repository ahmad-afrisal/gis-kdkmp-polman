<x-app-layout>
    <div x-data="{ open: false }" class="flex min-h-screen bg-gray-100">
        @include('components.sidebar')

        <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

        <x-slot name="style">
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            <style>
                .contact-management-select + .select2-container {
                    width: 100% !important;
                }

                .contact-management-select + .select2-container .select2-selection--single {
                    height: 44px;
                    border: 1px solid #d1d5db;
                    border-radius: 0.5rem;
                    background-color: #fff;
                }

                .contact-management-select + .select2-container .select2-selection__rendered {
                    line-height: 42px;
                    padding-left: 0.75rem;
                    color: #111827;
                }

                .contact-management-select + .select2-container .select2-selection__arrow {
                    height: 42px;
                    right: 0.5rem;
                }

                .contact-management-select + .select2-container.select2-container--focus .select2-selection--single {
                    border-color: #22c55e;
                    box-shadow: 0 0 0 2px rgb(220 252 231);
                    outline: none;
                }
            </style>
        </x-slot>

        <x-slot name="script">
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            <script>
                $(function() {
                    $('#cooperation_id').select2({
                        width: '100%',
                        placeholder: 'Cari nama atau ID KDMP...',
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });
                });
            </script>
        </x-slot>

        <main class="min-w-0 flex-1 overflow-y-auto">
            @include('components.header')

            <div class="px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
                <div class="mx-auto max-w-5xl">
                    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-gray-500" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 hover:text-green-700">
                            <i data-lucide="home" class="h-4 w-4"></i>
                            Home
                        </a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('contact-managements.index') }}" class="hover:text-green-700">Kontak Pengurus</a>
                        <span aria-hidden="true">/</span>
                        <span class="font-medium text-gray-700">Tambah</span>
                    </nav>

                    <div class="mb-6">
                        <p class="text-sm font-semibold text-green-700">MANAJEMEN KONTAK</p>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Tambah Kontak Pengurus</h1>
                        <p class="mt-2 text-sm text-gray-600">Lengkapi data pengurus dan kontak untuk KDMP yang dipilih.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($cooperations->isEmpty())
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800" role="status">
                            Semua koperasi sudah memiliki data kontak pengurus.
                        </div>
                    @else
                        @include('contact-management._form', ['editing' => false])
                    @endif
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
