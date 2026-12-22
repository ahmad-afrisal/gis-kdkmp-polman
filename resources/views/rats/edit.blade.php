<x-app-layout>
    <div x-data="{ open: false }" class="flex h-screen bg-gray-100">
        @include('components.sidebar')
        <main class="flex-1 overflow-y-auto">
            @include('components.header')
            <div class="py-12">
                <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                    <nav class="flex items-center text-sm text-gray-600 space-x-2 mb-7">
                        <a href="{{ route('rats.index') }}" class="hover:text-green-600">RAT</a>
                        <span>›</span>
                        <span>Edit</span>
                    </nav>

                    @include('rats.partials.form', [
                        'action' => route('rats.update', $rat),
                        'method' => 'PUT',
                        'rat' => $rat,
                    ])
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
