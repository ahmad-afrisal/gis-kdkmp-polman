<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>{{ config('app.name', 'KDKMP Polewali Mandar') }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-full bg-slate-50 font-sans antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-6 sm:px-6 sm:py-8">
        <div aria-hidden="true"
            class="pointer-events-none absolute -left-28 -top-28 h-80 w-80 rounded-full bg-emerald-200/70 blur-3xl">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute -bottom-36 -right-24 h-96 w-96 rounded-full bg-rose-100 blur-3xl"></div>

        <section class="relative w-full max-w-md">
            <div class="rounded-[2rem] border border-white bg-white/95 p-6 shadow-2xl shadow-emerald-950/10 sm:p-8">
                <div class="mb-6 flex items-center gap-4">
                    <div
                        class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-white shadow-lg shadow-emerald-900/20">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-emerald-700">Koperasi Polman
                        </p>
                        <p class="mt-1 text-sm font-medium text-slate-500">Pusat informasi koperasi</p>
                    </div>
                </div>

                <div class="mb-6">
                    <p class="text-sm font-bold text-emerald-700">Selamat datang kembali</p>
                    <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">Masuk ke akun Anda
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Akses layanan Koperasi Polewali Mandar.
                    </p>
                </div>

                <x-auth-session-status class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
                    :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-slate-700">Email akun</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 1v6m3-3h-6" />
                                </svg>
                            </div>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="nama@email.com"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-emerald-600">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Kata sandi</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M7 11V7a5 5 0 0110 0v4m-11 0h12a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2zm5 4v2" />
                                </svg>
                            </div>
                            <input id="password" name="password" type="password" required
                                autocomplete="current-password" placeholder="Masukkan kata sandi"
                                class="block w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-600 focus:bg-white focus:ring-emerald-600">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <button type="submit"
                        class="group flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-800 px-4 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-emerald-900/15 transition hover:-translate-y-0.5 hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2">
                        {{ __('LOGIN') }}
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 20 20"
                            fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M3 10a.75.75 0 01.75-.75h10.69L10.72 5.53a.75.75 0 111.06-1.06l5 5a.75.75 0 010 1.06l-5 5a.75.75 0 11-1.06-1.06l3.72-3.72H3.75A.75.75 0 013 10z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </form>

                <div class="mt-6 border-t border-slate-100 pt-4 text-center">
                    <p class="text-xs font-medium text-slate-400">Koperasi kuat, masyarakat sejahtera.</p>
                </div>
            </div>


            </div>
    </main>
</body>

</html>
