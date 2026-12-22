<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                    @include('cooperation-manager.partials.form', [
                        'action' => route('cooperation-managers.update', $manager),
                        'method' => 'PUT',
                        'manager' => $manager,
                    ])
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
