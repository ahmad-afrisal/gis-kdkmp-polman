<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\BussinessAssistant;
use App\Models\Cooperation;
use App\Models\CooperativeStatus;
use App\Models\District;
use App\Models\ExistingCooperative;
use App\Models\Village;
use App\Support\CooperationCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $cooperations = Cooperation::with([
            'images',
            'village:id,name,district_id',
            'village.district:id,name',
            'bussinessAssistant:id,name',
            'contactManagement',
            'formTwo',
            'formThree',
            'formFour',
            'formFives',
            'formSix',
            'formSeven',
            'formEight',
            'formNine',
            'formTen',
            'simkopdesCompletenes',
            'manager',
            'gerai',
            'administration',
            'sarpras',
            'rats',
        ])->get();

        $existingCooperatives = ExistingCooperative::with([
            'images',
            'village:id,name,district_id',
            'district:id,name',
            'cooperativeStatus:id,name',
            'businessActivity:id,name',
        ])->withCount('rats')->get();

        $cooperationPoints = $cooperations->map(fn ($cooperation) => [
            'id' => $cooperation->id,
            'profileUrl' => route('cooperations.profile', $cooperation),
            'name' => $cooperation->name,
            'latitude' => $cooperation->latitude,
            'longitude' => $cooperation->longtitude,
            'address' => $cooperation->full_address,
            'village' => $cooperation->village->name ?? null,
            'district' => $cooperation->village->district->name ?? null,
            'leader' => $cooperation->contactManagement->leader_name ?? null,
            'statusVerval' => $cooperation->status_verval ? 'YA' : 'BELUM',
            'members' => $cooperation->formTen
                && ($cooperation->formTen->initial_membership !== null
                    || $cooperation->formTen->addition_of_members !== null)
                ? (int) ($cooperation->formTen->initial_membership ?? 0)
                    + (int) ($cooperation->formTen->addition_of_members ?? 0)
                : null,
            'photos' => $cooperation->images
                ->map(fn ($image) => asset('storage/' . $image->path))
                ->values(),
        ])->values();

        $existingCooperativePoints = $existingCooperatives->map(fn ($cooperative) => [
            'id' => $cooperative->id,
            'profileUrl' => route('existing-cooperatives.profile', $cooperative),
            'name' => $cooperative->name,
            'latitude' => $cooperative->latitude,
            'longitude' => $cooperative->longitude,
            'photos' => $cooperative->images
                ->map(fn ($image) => asset('storage/' . $image->path))
                ->values(),
            'chairperson' => $cooperative->chairperson_name,
            'status' => $cooperative->cooperativeStatus->name ?? 'Belum diisi',
            'type' => $cooperative->type_of_cooperative,
            'members' => $cooperative->number_of_members,
            'businessActivity' => $cooperative->businessActivity->name ?? 'Belum diisi',
            'address' => $cooperative->address,
            'village' => $cooperative->village->name ?? null,
            'district' => $cooperative->district->name ?? null,
        ])->values();

        $hasCoordinates = static function ($latitude, $longitude): bool {
            return is_numeric($latitude)
                && is_numeric($longitude)
                && $latitude >= -90
                && $latitude <= 90
                && $longitude >= -180
                && $longitude <= 180;
        };

        $cooperationStats = [
            'total' => $cooperations->count(),
            'mapped' => $cooperations->filter(
                fn ($item) => $hasCoordinates($item->latitude, $item->longtitude)
            )->count(),
            'districts' => $cooperations->pluck('village.district_id')->filter()->unique()->count(),
            'villages' => $cooperations->pluck('village_id')->filter()->unique()->count(),
        ];

        $administrationCatalog = CooperationCatalog::administrationItems();
        $sarprasCatalog = CooperationCatalog::sarprasItems();
        $formatFormDetails = static function ($record): array {
            if (! $record) {
                return [];
            }

            $booleanFields = [
                'bh_deed',
                'cooperative_nik',
                'cooperative_bank_account',
                'npwp',
                'nib',
                'business_activity_plan',
                'basic_necessities_exist',
                'basic_necessities_running',
                'savings_and_loan_exist',
                'savings_and_loan_running',
                'pharmacy_exist',
                'pharmacy_running',
                'clinic_exist',
                'clinic_running',
                'logistics_exist',
                'logistics_running',
                'storage_exist',
                'storage_running',
                'other_businesses_exist',
                'other_businesses_running',
                'financing_proposal',
                'proposal_status',
                'capex',
                'opex',
                'other_equipment',
                'land_readiness',
                'vehicle',
                'table_and_chair',
                'display_case',
                'computer',
                'outlet_operations_guide',
                'profile_update',
                'village_potential',
                'grocery_outlet',
                'pharmacy_outlet',
                'warehousing_outlet',
                'clinic_outlet',
                'logistics_outlet',
                'usp_outlet',
                'other_businesses_outlet',
                'rat',
                'is_complete',
            ];

            return collect($record->getAttributes())
                ->except(['id', 'cooperation_id', 'created_at', 'updated_at', 'deleted_at'])
                ->map(fn ($value, $field) => [
                    'label' => Str::headline($field),
                    'value' => in_array($field, $booleanFields, true)
                        ? ($value === null ? 'Belum diisi' : ((bool) $value ? 'Ya' : 'Tidak'))
                        : ($value === null || $value === '' ? 'Belum diisi' : (string) $value),
                ])
                ->values()
                ->all();
        };

        $cooperationDashboardRows = $cooperations
            ->sortByDesc('id')
            ->map(function ($cooperation) use (
                $administrationCatalog,
                $sarprasCatalog,
                $formatFormDetails,
                $hasCoordinates
            ) {
                $administrationItems = collect($administrationCatalog)
                    ->map(fn ($label, $key) => [
                        'key' => $key,
                        'label' => $label,
                        'available' => (int) ($cooperation->administration->items[$key] ?? 0) === 1,
                    ])
                    ->values();
                $sarprasItems = collect($sarprasCatalog)
                    ->map(fn ($label, $key) => [
                        'key' => $key,
                        'label' => $label,
                        'available' => (int) ($cooperation->sarpras->items[$key] ?? 0) === 1,
                    ])
                    ->values();
                $administrationCount = $administrationItems->where('available', true)->count();
                $sarprasCount = $sarprasItems->where('available', true)->count();
                $formTen = $cooperation->formTen;
                $hasFormTenMemberData = $formTen
                    && ($formTen->initial_membership !== null || $formTen->addition_of_members !== null);
                $memberCount = $hasFormTenMemberData
                    ? (int) ($formTen->initial_membership ?? 0) + (int) ($formTen->addition_of_members ?? 0)
                    : (int) ($cooperation->formSeven->number_of_member ?? 0);
                $ratDates = $cooperation->rats
                    ->map(fn ($rat) => $rat->rat_date?->format('d-m-Y'))
                    ->filter()
                    ->values();
                $formTenRat = $formTen?->rat;
                $ratFilter = $ratDates->isNotEmpty() || (string) $formTenRat === '1'
                    ? 'ya'
                    : ((string) $formTenRat === '0' ? 'tidak' : 'belum_diisi');
                $manager = $cooperation->manager;
                $managerFilter = ! $manager
                    ? 'belum_diisi'
                    : ($manager->has_manager ? 'ada' : 'tidak');
                $geraiStatus = $cooperation->gerai?->gerai_status;
                $administrationFilter = $administrationCount === 0
                    ? 'belum'
                    : ($administrationCount === $administrationItems->count() ? 'lengkap' : 'sebagian');
                $statusVerval = $cooperation->status_verval ? 'ya' : 'belum';
                $ratDetails = $ratDates->isNotEmpty()
                    ? $ratDates->map(fn ($date, $index) => [
                        'label' => 'Rapat Anggota Tahunan ' . ($index + 1),
                        'value' => $date,
                    ])->values()
                    : collect([[
                        'label' => 'Status Formulir 10',
                        'value' => match ((string) $formTenRat) {
                            '1' => 'Sudah dilaksanakan, tanggal belum tercatat',
                            '0' => 'Belum dilaksanakan',
                            default => 'Belum tercatat',
                        },
                    ]]);
                $contact = $cooperation->contactManagement;

                $profileDetails = [
                    ['label' => 'Nomor badan hukum', 'value' => $cooperation->legal_entity_number ?: 'Belum diisi'],
                    ['label' => 'Tanggal badan hukum', 'value' => $cooperation->date_legal_entity_number ?: 'Belum diisi'],
                    ['label' => 'Alamat', 'value' => $cooperation->full_address ?: 'Belum diisi'],
                    ['label' => 'Desa/Kelurahan', 'value' => $cooperation->village->name ?? 'Belum diisi'],
                    ['label' => 'Kecamatan', 'value' => $cooperation->village->district->name ?? 'Belum diisi'],
                    ['label' => 'Pendamping', 'value' => $cooperation->bussinessAssistant->name ?? 'Belum diisi'],
                    ['label' => 'Telepon koperasi', 'value' => $cooperation->phone ?: 'Belum diisi'],
                    ['label' => 'Email koperasi', 'value' => $cooperation->email ?: 'Belum diisi'],
                    ['label' => 'Simpanan pokok', 'value' => 'Rp ' . number_format((int) $cooperation->principal_saving, 0, ',', '.')],
                    ['label' => 'Simpanan wajib', 'value' => 'Rp ' . number_format((int) $cooperation->mandatory_saving, 0, ',', '.')],
                    ['label' => 'Potensi desa', 'value' => $cooperation->potential ?: 'Belum diisi'],
                    ['label' => 'Akun microsite', 'value' => $cooperation->microsite_account ? 'Ya' : 'Tidak'],
                    ['label' => 'Rekening bank', 'value' => $cooperation->bank_account ? 'Ya' : 'Tidak'],
                ];
                $outletLabels = [
                    'grocery_outlet' => 'Gerai sembako',
                    'village_pharmacy_outlet' => 'Apotek desa',
                    'coopeative_office_outlet' => 'Kantor koperasi',
                    'savings_and_loan_outlet' => 'Simpan pinjam',
                    'village_clinic_outlet' => 'Klinik desa',
                    'cold_storage_outlet' => 'Cold storage',
                    'logistics_outlet' => 'Logistik',
                    'fertilize_outlet' => 'Pupuk',
                    'lpg_base_outlet' => 'Pangkalan LPG',
                    'postal_agent_outlet' => 'Agen pos',
                    'smart_agent_outlet' => 'Agen layanan',
                ];
                $outletDetails = collect($outletLabels)
                    ->map(fn ($label, $field) => [
                        'label' => $label,
                        'value' => $cooperation->{$field} ? 'Ya' : 'Tidak',
                    ])
                    ->values();
                $boardDetails = collect([
                    'Ketua Pengurus' => $contact?->leader_name,
                    'Wakil Ketua Bidang Keanggotaan' => $contact?->name_of_deputy_member,
                    'Wakil Ketua Bidang Usaha' => $contact?->name_of_deputy_business,
                    'Sekretaris' => $contact?->name_of_secretary,
                    'Bendahara' => $contact?->name_of_treasurer,
                    'Ketua Pengawas' => $contact?->head_supervisory_board_name,
                    'Anggota Pengawas I' => $contact?->member_supervisory_board_i_name,
                    'Anggota Pengawas II' => $contact?->member_supervisory_board_ii_name,
                ])->map(fn ($value, $label) => [
                    'label' => $label,
                    'value' => $value ?: 'Belum diisi',
                ])->values();

                $formDetails = collect([
                    'Formulir 2 - Potensi dan kegiatan' => $cooperation->formTwo,
                    'Formulir 3 - Legalitas dan pembiayaan' => $cooperation->formThree,
                    'Formulir 4 - Usulan pembiayaan' => $cooperation->formFour,
                    'Formulir 6 - Aset' => $cooperation->formSix,
                    'Formulir 7 - Keanggotaan' => $cooperation->formSeven,
                    'Formulir 8 - Kesiapan sarana' => $cooperation->formEight,
                    'Formulir 9 - Operasional gerai' => $cooperation->formNine,
                    'Formulir 10 - Perkembangan koperasi' => $cooperation->formTen,
                    'Kelengkapan SIMKOPDES' => $cooperation->simkopdesCompletenes,
                ])->map(fn ($record, $title) => [
                    'title' => $title,
                    'items' => $formatFormDetails($record),
                ])->filter(fn ($group) => count($group['items']) > 0)->values();

                $businessActivities = $cooperation->formFives
                    ->map(fn ($record, $index) => [
                        'title' => 'Data usaha ' . ($index + 1),
                        'items' => $formatFormDetails($record),
                    ])
                    ->values();

                return [
                    'id' => $cooperation->id,
                    'profile_url' => route('cooperations.profile', $cooperation),
                    'name' => $cooperation->name,
                    'district_id' => $cooperation->village->district_id ?? null,
                    'district' => $cooperation->village->district->name ?? 'Belum ditentukan',
                    'village' => $cooperation->village->name ?? 'Belum diisi',
                    'leader' => $contact?->leader_name ?: $cooperation->leader_name ?: 'Belum diisi',
                    'member_count' => $memberCount,
                    'status_verval' => $statusVerval,
                    'manager_filter' => $managerFilter,
                    'manager_name' => $manager?->has_manager ? ($manager->name ?: 'Nama belum diisi') : 'Belum ada',
                    'gerai_status' => $geraiStatus ?: '__empty',
                    'gerai_status_label' => match ($geraiStatus) {
                        'operasional' => 'Operasional',
                        'belum_buka' => 'Belum buka',
                        'belum_ada' => 'Belum ada',
                        default => 'Belum diisi',
                    },
                    'development_status' => $cooperation->gerai?->development_status ?: '__empty',
                    'development_progress' => $cooperation->gerai?->field_progress
                        ?? $cooperation->gerai?->developer_progress,
                    'administration_count' => $administrationCount,
                    'administration_total' => $administrationItems->count(),
                    'administration_filter' => $administrationFilter,
                    'sarpras_count' => $sarprasCount,
                    'sarpras_total' => $sarprasItems->count(),
                    'sarpras_filter' => $sarprasCount > 0 ? 'ada' : 'belum',
                    'rat_count' => $ratDates->count(),
                    'rat_filter' => $ratFilter,
                    'mapped' => $hasCoordinates($cooperation->latitude, $cooperation->longtitude),
                    'administration_items' => $administrationItems,
                    'sarpras_items' => $sarprasItems,
                    'rat_dates' => $ratDates,
                    'details' => [
                        ['title' => 'Profil koperasi', 'items' => $profileDetails],
                        ['title' => 'Jenis usaha koperasi', 'items' => $outletDetails],
                        ['title' => 'Pengurus dan pengawas', 'items' => $boardDetails],
                        ['title' => 'Manager', 'items' => [
                            ['label' => 'Status', 'value' => $managerFilter === 'ada' ? 'Ada manager' : ($managerFilter === 'tidak' ? 'Tidak ada manager' : 'Data belum tersedia')],
                            ['label' => 'Nama', 'value' => $manager?->name ?: 'Belum diisi'],
                            ['label' => 'Jumlah pegawai', 'value' => $manager?->employee_count !== null ? (string) $manager->employee_count : 'Belum diisi'],
                            ['label' => 'Keterangan', 'value' => $manager?->description ?: 'Belum diisi'],
                        ]],
                        ['title' => 'Pembangunan gerai', 'items' => [
                            ['label' => 'Status pembangunan', 'value' => match ($cooperation->gerai?->development_status) {
                                'belum_terbangun' => 'Belum terbangun',
                                'proses_pembangunan' => 'Dalam proses pembangunan',
                                'telah_terbangun' => 'Telah terbangun',
                                default => 'Belum diisi',
                            }],
                            ['label' => 'Status gerai', 'value' => $cooperation->gerai?->gerai_status
                                ? str_replace('_', ' ', ucfirst($cooperation->gerai->gerai_status))
                                : 'Belum diisi'],
                            ['label' => 'Progres pengembang', 'value' => $cooperation->gerai?->developer_progress !== null
                                ? $cooperation->gerai->developer_progress . '%'
                                : 'Belum diisi'],
                            ['label' => 'Progres lapangan', 'value' => $cooperation->gerai?->field_progress !== null
                                ? $cooperation->gerai->field_progress . '%'
                                : 'Belum diisi'],
                            ['label' => 'Keterangan', 'value' => $cooperation->gerai?->description ?: 'Belum diisi'],
                        ]],
                        ['title' => 'Administrasi', 'items' => $administrationItems
                            ->map(fn ($item) => [
                                'label' => $item['label'],
                                'value' => $item['available'] ? 'Tersedia' : 'Belum tersedia',
                            ])->values()],
                        ['title' => 'Sarana dan prasarana', 'items' => $sarprasItems
                            ->map(fn ($item) => [
                                'label' => $item['label'],
                                'value' => $item['available'] ? 'Tersedia' : 'Belum tersedia',
                            ])->values()],
                        ['title' => 'Riwayat RAT', 'items' => $ratDetails],
                        ...$formDetails,
                        ...$businessActivities,
                    ],
                ];
            })
            ->values();

        $cooperationDashboardStats = [
            'total' => $cooperationDashboardRows->count(),
            'mapped' => $cooperationDashboardRows->where('mapped', true)->count(),
            'districts' => $cooperationDashboardRows->pluck('district_id')->filter()->unique()->count(),
            'members' => (int) $cooperationDashboardRows->sum('member_count'),
            'principal_saving' => (int) $cooperations->sum('principal_saving'),
            'mandatory_saving' => (int) $cooperations->sum('mandatory_saving'),
            'verified' => $cooperationDashboardRows->where('status_verval', 'ya')->count(),
            'managers' => $cooperationDashboardRows->where('manager_filter', 'ada')->count(),
            'operational_outlets' => $cooperationDashboardRows->where('gerai_status', 'operasional')->count(),
            'administration_complete' => $cooperationDashboardRows->where('administration_filter', 'lengkap')->count(),
            'sarpras_recorded' => $cooperationDashboardRows->where('sarpras_filter', 'ada')->count(),
            'rat_recorded' => $cooperationDashboardRows->where('rat_filter', 'ya')->count(),
        ];
        $cooperationVervalStats = collect([
            ['name' => 'Terverifikasi', 'value' => 'ya'],
            ['name' => 'Belum terverifikasi', 'value' => 'belum'],
        ])->map(fn ($status) => [
            ...$status,
            'count' => $cooperationDashboardRows->where('status_verval', $status['value'])->count(),
        ]);
        $cooperationGeraiStats = collect([
            ['name' => 'Operasional', 'value' => 'operasional'],
            ['name' => 'Belum buka', 'value' => 'belum_buka'],
            ['name' => 'Belum ada', 'value' => 'belum_ada'],
            ['name' => 'Belum diisi', 'value' => '__empty'],
        ])->map(fn ($status) => [
            ...$status,
            'count' => $cooperationDashboardRows->where('gerai_status', $status['value'])->count(),
        ]);
        $cooperationAdministrationStats = collect($administrationCatalog)
            ->map(fn ($label, $key) => [
                'key' => $key,
                'name' => $label,
                'count' => $cooperationDashboardRows
                    ->filter(fn ($row) => collect($row['administration_items'])
                        ->contains(fn ($item) => $item['key'] === $key && $item['available']))
                    ->count(),
            ])
            ->values();
        $cooperationSarprasStats = collect($sarprasCatalog)
            ->map(fn ($label, $key) => [
                'key' => $key,
                'name' => $label,
                'count' => $cooperationDashboardRows
                    ->filter(fn ($row) => collect($row['sarpras_items'])
                        ->contains(fn ($item) => $item['key'] === $key && $item['available']))
                    ->count(),
            ])
            ->sortByDesc('count')
            ->values();

        $existingCooperativeStats = [
            'total' => $existingCooperatives->count(),
            'mapped' => $existingCooperatives->filter(
                fn ($item) => $hasCoordinates($item->latitude, $item->longitude)
            )->count(),
            'members' => (int) $existingCooperatives->sum('number_of_members'),
            'districts' => $existingCooperatives->pluck('district_id')->filter()->unique()->count(),
            'villages' => $existingCooperatives->pluck('village_id')->filter()->unique()->count(),
            'rat_recorded' => $existingCooperatives->where('rats_count', '>', 0)->count(),
        ];

        $existingCooperativesByStatus = $existingCooperatives->countBy('cooperative_status_id');
        $existingCooperativeStatusStats = CooperativeStatus::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($status) => [
                'name' => $status->name,
                'count' => $existingCooperativesByStatus->get($status->id, 0),
            ])
            ->values();

        $existingCooperativeBreakdowns = collect([
            'type_of_cooperative' => 'Jenis Koperasi',
            'form_of_cooperative' => 'Bentuk Koperasi',
            'management_model' => 'Model Pengelolaan',
            'cooperative_group' => 'Kelompok Koperasi',
        ])->mapWithKeys(function ($label, $field) use ($existingCooperatives) {
            $items = $existingCooperatives
                ->groupBy(fn ($item) => $item->{$field} ?: '__empty')
                ->map(fn ($items, $name) => [
                    'name' => $name === '__empty' ? 'Belum diisi' : $name,
                    'value' => $name,
                    'count' => $items->count(),
                ])
                ->sortByDesc('count')
                ->values();

            return [$field => [
                'label' => $label,
                'items' => $items,
            ]];
        });

        $existingCooperativeDistrictStats = $existingCooperatives
            ->groupBy(fn ($item) => $item->district_id ?? '__empty')
            ->map(fn ($items, $districtId) => [
                'district_id' => $districtId === '__empty' ? null : $districtId,
                'district_name' => $items->first()->district->name ?? 'Belum ditentukan',
                'cooperative_count' => $items->count(),
                'member_count' => (int) $items->sum('number_of_members'),
                'mapped_count' => $items->filter(
                    fn ($item) => $hasCoordinates($item->latitude, $item->longitude)
                )->count(),
            ])
            ->sortByDesc('cooperative_count')
            ->values();

        $existingCooperativeDistrictBreakdowns = collect([
            'type_of_cooperative',
            'form_of_cooperative',
            'management_model',
            'cooperative_group',
        ])->mapWithKeys(function ($field) use ($existingCooperatives) {
            $rows = $existingCooperatives
                ->groupBy(fn ($item) => json_encode([
                    $item->district_id,
                    $item->{$field} ?: '__empty',
                ]))
                ->map(function ($items) use ($field) {
                    $cooperative = $items->first();

                    return [
                        'district_id' => $cooperative->district_id,
                        'label' => $cooperative->{$field} ?: 'Belum diisi',
                        'count' => $items->count(),
                    ];
                })
                ->values();

            return [$field => $rows];
        });

        $existingCooperativeRows = $existingCooperatives
            ->sortByDesc('id')
            ->map(fn ($cooperative) => [
                'id' => $cooperative->id,
                'profile_url' => route('existing-cooperatives.profile', $cooperative),
                'nik' => $cooperative->nik,
                'name' => $cooperative->name,
                'form_of_cooperative' => $cooperative->form_of_cooperative,
                'type_of_cooperative' => $cooperative->type_of_cooperative,
                'management_model' => $cooperative->management_model,
                'cooperative_group' => $cooperative->cooperative_group,
                'district_id' => $cooperative->district_id,
                'district' => $cooperative->district->name ?? '-',
                'village' => $cooperative->village->name ?? '-',
            ])
            ->values();

        $businessActivityStats = $existingCooperatives
            ->groupBy(fn ($item) => $item->businessActivity->name ?? 'Belum diisi')
            ->map(fn ($items, $name) => ['name' => $name, 'count' => $items->count()])
            ->sortByDesc('count')
            ->take(6)
            ->values();

        $villages = Village::select('id', 'type', 'name', 'geojson')->get();
        $districts = District::select('id', 'name', 'geojson')->get();

        return view('welcome', compact(
            'cooperationPoints',
            'cooperationDashboardRows',
            'cooperationDashboardStats',
            'cooperationVervalStats',
            'cooperationGeraiStats',
            'cooperationAdministrationStats',
            'cooperationSarprasStats',
            'existingCooperativePoints',
            'cooperationStats',
            'existingCooperativeStats',
            'existingCooperativeStatusStats',
            'existingCooperativeBreakdowns',
            'existingCooperativeDistrictStats',
            'existingCooperativeDistrictBreakdowns',
            'existingCooperativeRows',
            'businessActivityStats',
            'villages',
            'districts'
        ));
    }

    public function existingCooperativeProfile(ExistingCooperative $existingCooperative)
    {
        $existingCooperative->load([
            'images',
            'rats',
            'village:id,name,district_id',
            'district:id,name',
            'cooperativeStatus:id,name',
            'businessActivity:id,name',
        ]);

        return view('existing-cooperative.profile', compact('existingCooperative'));
    }

    public function cooperationProfile(Cooperation $cooperation)
    {
        $cooperation->load([
            'images',
            'village:id,name,district_id',
            'village.district:id,name',
            'contactManagement',
            'formTen:id,cooperation_id,initial_membership,addition_of_members',
            'manager',
            'gerai',
            'sarpras',
            'administration',
            'rats',
        ]);

        return view('cooperation.profile', [
            'cooperation' => $cooperation,
            'sarprasCatalog' => CooperationCatalog::sarprasItems(),
            'administrationCatalog' => CooperationCatalog::administrationItems(),
        ]);
    }

    public function filter(Request $request)
    {
        $type = $request->type;
        $id = $request->id;

        $data = [];

        if ($type === 'kecamatan') {
            $district = District::find($id);
            if ($district && $district->geojson) {
                $data = json_decode($district->geojson);
            }
        } elseif ($type === 'desa') {
            $village = Village::find($id);
            if ($village && $village->geojson) {
                $data = json_decode($village->geojson);
            }
        } elseif ($type === 'ba') {
            $villages = Village::where('business_assistant_id', $id)->get();
            $features = [];
            foreach ($villages as $village) {
                if ($village->geojson) {
                    $features[] = json_decode($village->geojson);
                }
            }
            $data = [
                'type' => 'FeatureCollection',
                'features' => $features,
            ];
        }

        return response()->json($data);
    }

    public function articles()
    {
        // Mengambil data artikel dengan relasi koperasi, diurutkan dari yang terbaru
        $articles = Article::with('cooperation')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('articles', compact('articles'));
    }

    public function announcements()
    {
        // Mengambil pengumuman terbaru beserta data koperasi
        $announcements = Announcement::orderBy('created_at', 'desc')
            ->get();

        return view('announcements', compact('announcements'));
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function contact()
    {
        return view('contact');
    }

    public function performance($id)
    {
        $assistant = BussinessAssistant::findOrFail($id);
        return view('performance', compact('assistant'));
    }
}
