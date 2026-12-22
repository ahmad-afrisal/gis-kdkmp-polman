<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                    @include('cooperation-sarpras.partials.form', [
                        'action' => route('cooperation-sarpras.update', $sarpras),
                        'method' => 'PUT',
                        'sarpras' => $sarpras,
                    ])
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
