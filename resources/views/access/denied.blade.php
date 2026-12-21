<x-app-layout>
    <main class="flex min-h-screen items-center justify-center bg-slate-50 px-4">
        <section class="max-w-lg rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <p class="text-sm font-bold uppercase tracking-widest text-emerald-700">Akses terbatas</p>
            <h1 class="mt-3 text-2xl font-black text-slate-900">Belum ada modul yang dapat dibuka</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Minta admin menetapkan permission pada role akun Anda agar dapat menggunakan menu aplikasi.
            </p>
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">
                    Keluar
                </button>
            </form>
        </section>
    </main>
</x-app-layout>
