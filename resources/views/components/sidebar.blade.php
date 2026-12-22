<aside :class="open ? 'translate-x-0' : '-translate-x-full'"
    class="fixed z-30 inset-y-0 left-0 w-64 bg-green-800 text-white 
           transform transition-transform duration-200 ease-in-out 
           lg:translate-x-0 lg:static lg:inset-0 h-screen flex flex-col">
    <div class="p-6 flex items-center justify-center shrink-0">
        <img src="{{ asset('images/logo.png') }}" alt="CC KDKMP POLMAN" class="h-14 w-auto object-contain">
    </div>

    <nav class="flex-1 overflow-y-auto sidebar-scroll">
        <ul class="py-4">
            @if (auth()->user()->hasRole(config('access.admin_role')) ||
                    auth()->user()->hasAnyPermission([
                            'dashboard.view',
                            'cooperation-members.view',
                            'land-statistics.view',
                            'administrations.view',
                        ]))
                <li x-data="{ open: {{ request()->routeIs('cooperative-statuses.*', 'business-activities.*', 'cooperative-reference-values.*', 'districts.*', 'villages.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-6 py-3 transition focus:outline-none
                {{ request()->routeIs('cooperative-statuses.*', 'business-activities.*', 'cooperative-reference-values.*', 'districts.*', 'villages.*') ? 'bg-green-700 text-white' : 'hover:bg-green-700 text-green-100' }}">
                        <div class="flex items-center">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3"></i>
                            <span class="font-medium">Dashboard</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <ul x-show="open" x-cloak x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" class="bg-green-800/50">

                        @can('dashboard.view')
                            <li>
                                <a href="{{ route('dashboard') }}" {{-- Pastikan route ini benar --}}
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('dashboard') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Tahun 2025
                                </a>
                            </li>
                        @endcan

                        @can('dashboard.view')
                            <li>
                                <a href="{{ route('dashboard.2026') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('dashboard.2026') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Tahun 2026
                                </a>
                            </li>
                        @endcan
                        @can('dashboard.view')
                            <li>
                                <a href="{{ route('rat.2025') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('rat.2025') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> RAT 2026
                                </a>
                            </li>
                        @endcan

                        @can('cooperation-members.view')
                            <li>
                                <a href="{{ route('cooperation-members') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperation-members') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Anggota Koperasi
                                </a>
                            </li>
                        @endcan

                        @can('land-statistics.view')
                            <li>
                                <a href="{{ route('land-statistics.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('land-statistics.index') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Statistik Pembangunan
                                </a>
                            </li>
                        @endcan

                        @can('administrations.view')
                            <li>
                                <a href="{{ route('administrations') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('administrations') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Kelengkapan Administrasi
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif
            @if (auth()->user()->hasRole(config('access.admin_role')) ||
                    auth()->user()->hasAnyPermission([
                            'districts.view',
                            'villages.view',
                            'cooperative-statuses.view',
                            'business-activities.view',
                            'cooperative-reference-values.view',
                        ]))
                <li x-data="{ open: {{ request()->routeIs('dashboard.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-6 py-3 transition focus:outline-none
                {{ request()->routeIs('dashboard.*') ? 'bg-green-700 text-white' : 'hover:bg-green-700 text-green-100' }}">
                        <div class="flex items-center">
                            <i data-lucide="database" class="w-4 h-4 mr-3"></i>
                            <span class="font-medium">Master Data</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <ul x-show="open" x-cloak x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" class="bg-green-800/50">

                        @can('districts.view')
                            <li>
                                <a href="{{ route('districts.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('districts.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="map" class="w-3 h-3 mr-2"></i> Kecamatan
                                </a>
                            </li>
                        @endcan

                        @can('villages.view')
                            <li>
                                <a href="{{ route('villages.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('villages.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="map-pinned" class="w-3 h-3 mr-2"></i> Desa/Kelurahan
                                </a>
                            </li>
                        @endcan

                        @can('cooperative-statuses.view')
                            <li>
                                <a href="{{ route('cooperative-statuses.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperative-statuses.index') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Status Koperasi
                                </a>
                            </li>
                        @endcan

                        @can('business-activities.view')
                            <li>
                                <a href="{{ route('business-activities.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('business-activities.index') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="calendar" class="w-3 h-3 mr-2"></i> Kegiatan Usaha
                                </a>
                            </li>
                        @endcan

                        @can('cooperative-reference-values.view')
                            <li>
                                <a href="{{ route('cooperative-reference-values.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperative-reference-values.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="list-checks" class="w-3 h-3 mr-2"></i> Referensi Koperasi
                                </a>
                            </li>
                        @endcan

                    </ul>
                </li>
            @endif
            @can('existing-cooperatives.view')
                <li>
                    <a href="{{ route('existing-cooperatives.index') }}"
                        class="flex items-center px-6 py-3 transition
                    {{ request()->routeIs('existing-cooperatives.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="earth" class="w-4 h-4 mr-3"></i> Koperasi Existing
                    </a>
                </li>
            @endcan

            @if (auth()->user()->hasRole(config('access.admin_role')) ||
                    auth()->user()->hasAnyPermission([
                            'online-attendances.view',
                            'dashboard.view',
                            'bussiness-assistants.view',
                            'cooperations.view',
                            'polygons.view',
                            'problems.view',
                            'contact-managements.view',
                            'weekly-reports.view',
                            'cooperation-managers.view',
                            'cooperation-sarpras.view',
                            'cooperation-administrations.view',
                            'cooperation-gerais.view',
                        ]))
                <li x-data="{ open: {{ request()->routeIs('online-attendances.*', 'forms.2026', 'bussiness-assistants.*', 'cooperations.*', 'cooperation-managers.*', 'cooperation-gerais.*', 'cooperation-sarpras.*', 'cooperation-administrations.*', 'polygons.*', 'problems.*', 'contact-managements.*', 'weekly-reports.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-6 py-3 transition focus:outline-none
                {{ request()->routeIs('online-attendances.*', 'forms.2026', 'bussiness-assistants.*', 'cooperations.*', 'cooperation-managers.*', 'cooperation-gerais.*', 'cooperation-sarpras.*', 'cooperation-administrations.*', 'polygons.*', 'problems.*', 'contact-managements.*', 'weekly-reports.*') ? 'bg-green-700 text-white' : 'hover:bg-green-700 text-green-100' }}">
                        <div class="flex items-center">
                            <i data-lucide="building-2" class="w-4 h-4 mr-3"></i>
                            <span class="font-medium">KDKMP</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <ul x-show="open" x-cloak x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0" class="bg-green-800/50">
                        {{-- @can('online-attendances.view')
                    <li>
                        <a href="{{ route('online-attendances.index') }}"
                            class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('online-attendances.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                            <i data-lucide="calendar-check" class="w-3 h-3 mr-2"></i> Absen BA
                        </a>
                    </li>
                    @endcan --}}
                        {{-- @can('dashboard.view')
                    <li>
                        <a href="{{ route('forms.2026') }}"
                            class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('forms.2026') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                            <i data-lucide="file-spreadsheet" class="w-3 h-3 mr-2"></i> Form 2026
                        </a>
                    </li>
                    @endcan
                    @can('bussiness-assistants.view')
                    <li>
                        <a href="{{ route('bussiness-assistants.index') }}"
                            class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('bussiness-assistants.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                            <i data-lucide="users" class="w-3 h-3 mr-2"></i> Business Assistant
                        </a>
                    </li>
                    @endcan --}}
                        @can('cooperations.view')
                            <li>
                                <a href="{{ route('cooperations.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperations.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="link" class="w-3 h-3 mr-2"></i> Koperasi
                                </a>
                            </li>
                        @endcan
                        @can('cooperation-gerais.view')
                            <li>
                                <a href="{{ route('cooperation-gerais.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperation-gerais.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="store" class="w-3 h-3 mr-2"></i> Gerai
                                </a>
                            </li>
                        @endcan
                        @can('cooperation-managers.view')
                            <li>
                                <a href="{{ route('cooperation-managers.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperation-managers.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="contact" class="w-3 h-3 mr-2"></i> Manager
                                </a>
                            </li>
                        @endcan
                        @can('cooperation-sarpras.view')
                            <li>
                                <a href="{{ route('cooperation-sarpras.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperation-sarpras.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="boxes" class="w-3 h-3 mr-2"></i> Sarpras
                                </a>
                            </li>
                        @endcan
                        @can('cooperation-administrations.view')
                            <li>
                                <a href="{{ route('cooperation-administrations.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('cooperation-administrations.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="folder-check" class="w-3 h-3 mr-2"></i> Administrasi
                                </a>
                            </li>
                        @endcan
                        @can('polygons.view')
                            {{-- <li>
                        <a href="{{ route('polygons.index') }}"
                            class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('polygons.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                            <i data-lucide="land-plot" class="w-3 h-3 mr-2"></i> Polygon
                        </a>
                    </li> --}}
                        @endcan
                        @can('problems.view')
                            <li>
                                <a href="{{ route('problems.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('problems.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="scan-search" class="w-3 h-3 mr-2"></i> Permasalahan
                                </a>
                            </li>
                        @endcan
                        @can('contact-managements.view')
                            <li>
                                <a href="{{ route('contact-managements.index') }}"
                                    class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('contact-managements.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                                    <i data-lucide="contact" class="w-3 h-3 mr-2"></i> Kontak Pengurus
                                </a>
                            </li>
                        @endcan
                        {{-- @can('weekly-reports.view')
                    <li>
                        <a href="{{ route('weekly-reports.index') }}"
                            class="flex items-center pl-14 py-2.5 text-sm transition hover:text-white
                {{ request()->routeIs('weekly-reports.*') ? 'text-white font-bold bg-green-900/30' : 'text-green-200' }}">
                            <i data-lucide="file-text" class="w-3 h-3 mr-2"></i> Laporan Mingguan
                        </a>
                    </li>
                    @endcan --}}
                    </ul>
                </li>
            @endif
            @can('rats.view')
                <li>
                    <a href="{{ route('rats.index') }}"
                        class="flex items-center px-6 py-3 transition
                    {{ request()->routeIs('rats.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="calendar-check" class="w-4 h-4 mr-3"></i>
                        <span class="font-medium">RAT</span>
                    </a>
                </li>
            @endcan
            @can('link-drives.view')
                <li>
                    <a href="{{ route('link-drives.index') }}"
                        class="flex items-center px-6 py-3 transition
                    {{ request()->routeIs('link-drives.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="link" class="w-4 h-4 mr-3"></i>
                        <span class="font-medium">Link Drive</span>
                    </a>
                </li>
            @endcan
            @can('articles.view')
                <li>
                    <a href="{{ route('articles.index') }}"
                        class="flex items-center px-6 py-3 transition 
                        {{ request()->routeIs('articles.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="newspaper" class="w-4 h-4 mr-1"></i> Artikel
                    </a>
                </li>
            @endcan
            @can('announcements.view')
                <li>
                    <a href="{{ route('announcements.index') }}"
                        class="flex items-center px-6 py-3 transition 
                        {{ request()->routeIs('announcements.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="megaphone" class="w-4 h-4 mr-1"></i> Pengumuman
                    </a>
                </li>
            @endcan
            @can('commodities.view')
                <li>
                    <a href="{{ route('commodities.index') }}"
                        class="flex items-center px-6 py-3 transition 
                        {{ request()->routeIs('commodities.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="book-image" class="w-4 h-4 mr-1"></i> Komoditi
                    </a>
                </li>
            @endcan
            @role(config('access.admin_role'))
                <li class="mt-4 border-t border-green-700 pt-3">
                    <p class="px-6 pb-2 text-xs font-bold uppercase tracking-wider text-green-300">Administrasi</p>
                    <a href="{{ route('roles.index') }}"
                        class="flex items-center px-6 py-3 transition {{ request()->routeIs('roles.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="shield-check" class="mr-2 h-4 w-4"></i> Role & Permission
                    </a>
                    <a href="{{ route('users.index') }}"
                        class="flex items-center px-6 py-3 transition {{ request()->routeIs('users.*') ? 'bg-green-700' : 'hover:bg-green-700' }}">
                        <i data-lucide="users-round" class="mr-2 h-4 w-4"></i> Pengguna
                    </a>
                </li>
            @endrole
        </ul>
    </nav>
</aside>
