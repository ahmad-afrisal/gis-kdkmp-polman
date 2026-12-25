<?php

namespace App\Http\Controllers;

use App\Exports\CooperationGeraiExport;
use App\Exports\CooperationGeraiTemplateExport;
use App\Imports\CooperationGeraiImport;
use App\Models\Cooperation;
use App\Models\CooperationGerai;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CooperationGeraiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = CooperationGerai::with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,name,district_id',
                'cooperation.village.district:id,name',
            ])->orderByDesc('updated_at');

            $districtId = request()->input('district_id');
            if (is_numeric($districtId) && (int) $districtId > 0) {
                $query->whereHas('cooperation.village', function ($villageQuery) use ($districtId) {
                    $villageQuery->where('district_id', (int) $districtId);
                });
            }

            $developmentStatus = request()->input('development_status');
            if (in_array($developmentStatus, ['belum_terbangun', 'proses_pembangunan', 'telah_terbangun'], true)) {
                $query->where('development_status', $developmentStatus);
            }

            $geraiStatus = request()->input('gerai_status');
            if (in_array($geraiStatus, ['belum_ada', 'belum_buka', 'operasional'], true)) {
                $query->where('gerai_status', $geraiStatus);
            }

            return DataTables::of($query)
                ->addColumn('cooperation_name', fn($item) => $item->cooperation->name ?? '-')
                ->addColumn('district_name', fn($item) => $item->cooperation->village->district->name ?? '-')
                ->addColumn('development_status_label', fn($item) => $this->developmentStatusLabel($item->development_status))
                ->addColumn('gerai_status_label', fn($item) => $this->geraiStatusLabel($item->gerai_status))
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('cooperation-gerais.edit', $item) . '" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">Edit</a>
                    <form action="' . route('cooperation-gerais.destroy', $item) . '" method="POST" class="inline-block" onsubmit="return confirm(\'Hapus data gerai ini?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded shadow-lg">Hapus</button>
                    </form>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $developmentCounts = CooperationGerai::query()
            ->selectRaw('development_status, COUNT(*) as total')
            ->groupBy('development_status')
            ->pluck('total', 'development_status');
        $geraiCounts = CooperationGerai::query()
            ->selectRaw('gerai_status, COUNT(*) as total')
            ->groupBy('gerai_status')
            ->pluck('total', 'gerai_status');
        $progressCounts = CooperationGerai::query()
            ->selectRaw(
                'COUNT(CASE WHEN developer_progress BETWEEN 1 AND 50 THEN 1 END) as progress_1_50,
                COUNT(CASE WHEN developer_progress BETWEEN 51 AND 99 THEN 1 END) as progress_51_99,
                COUNT(CASE WHEN developer_progress = 100 THEN 1 END) as progress_100'
            )
            ->first();
        $withoutGeraiOrProgress = Cooperation::query()
            ->where(function ($query) {
                $query->whereDoesntHave('gerai')
                    ->orWhereHas('gerai', function ($geraiQuery) {
                        $geraiQuery->whereNull('developer_progress')
                            ->orWhere('developer_progress', 0);
                    });
            })
            ->count();

        return view('cooperation-gerai.index', [
            'statistics' => [
                'total_cooperations' => Cooperation::count(),
                'without_gerai_or_progress' => $withoutGeraiOrProgress,
                'progress_1_50' => (int) $progressCounts->progress_1_50,
                'progress_51_99' => (int) $progressCounts->progress_51_99,
                'progress_100' => (int) $progressCounts->progress_100,
            ],
            'developmentStats' => [
                'labels' => ['Belum Terbangun', 'Proses Pembangunan', 'Telah Terbangun'],
                'statuses' => ['belum_terbangun', 'proses_pembangunan', 'telah_terbangun'],
                'data' => [
                    (int) ($developmentCounts['belum_terbangun'] ?? 0),
                    (int) ($developmentCounts['proses_pembangunan'] ?? 0),
                    (int) ($developmentCounts['telah_terbangun'] ?? 0),
                ],
            ],
            'geraiStats' => [
                'labels' => ['Belum Ada', 'Belum Buka', 'Operasional'],
                'statuses' => ['belum_ada', 'belum_buka', 'operasional'],
                'data' => [
                    (int) ($geraiCounts['belum_ada'] ?? 0),
                    (int) ($geraiCounts['belum_buka'] ?? 0),
                    (int) ($geraiCounts['operasional'] ?? 0),
                ],
            ],
            'districts' => District::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cooperations = Cooperation::whereNotIn(
            'id',
            CooperationGerai::select('cooperation_id')
        )->orderBy('name')->get(['id', 'name']);


        return view('cooperation-gerai.create', [
            'cooperations' => $cooperations,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cooperationGerai = CooperationGerai::create($this->validateData($request));

        return redirect()->route('cooperation-gerais.index')->with('success', 'Data gerai berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CooperationGerai $cooperationGerai)
    {
        return view('cooperation-gerai.edit', [
            'gerai' => $cooperationGerai,
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CooperationGerai $cooperationGerai)
    {
        $cooperationGerai->update($this->validateData($request, $cooperationGerai));

        return redirect()->route('cooperation-gerais.index')->with('success', 'Data gerai berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CooperationGerai $cooperationGerai)
    {
        $cooperationGerai->delete();

        return redirect()->route('cooperation-gerais.index')->with('success', 'Data gerai berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new CooperationGeraiExport, 'data-gerai-kdkmp.xlsx');
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new CooperationGeraiTemplateExport(),
            'template-gerai-kdkmp.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:20480'],
        ]);

        $import = new CooperationGeraiImport();
        Excel::import($import, $request->file('file_excel'));

        $rows = $import->rows->filter(function ($row) {
            foreach ($row as $value) {
                if ($value !== null && trim((string) $value) !== '') {
                    return true;
                }
            }

            return false;
        })->values();

        if ($rows->isEmpty()) {
            return $this->importError(['File Excel tidak berisi data gerai.']);
        }

        $requiredHeadings = [
            'nama_kdkmp',
            'status_pembangunan',
            'persentase_pembangunan_pengembang',
            'persentase_pembangunan_lapangan',
            'status_gerai',
            'keterangan',
        ];
        if (array_diff($requiredHeadings, array_keys($rows->first()->toArray()))) {
            return $this->importError([
                'Kolom template tidak lengkap. Gunakan template Gerai KDKMP yang tersedia.',
            ]);
        }

        $names = $rows->map(fn ($row) => trim((string) ($row['nama_kdkmp'] ?? '')))
            ->filter()
            ->unique()
            ->values();
        $cooperations = Cooperation::query()
            ->whereIn('name', $names)
            ->get(['id', 'name'])
            ->groupBy(fn (Cooperation $cooperation) => mb_strtolower(trim($cooperation->name)));
        $developmentStatuses = [
            'belum_terbangun' => 'belum_terbangun',
            'belum terbangun' => 'belum_terbangun',
            'proses_pembangunan' => 'proses_pembangunan',
            'proses pembangunan' => 'proses_pembangunan',
            'telah_terbangun' => 'telah_terbangun',
            'telah terbangun' => 'telah_terbangun',
        ];
        $geraiStatuses = [
            'belum_ada' => 'belum_ada',
            'belum ada' => 'belum_ada',
            'belum_buka' => 'belum_buka',
            'belum buka' => 'belum_buka',
            'operasional' => 'operasional',
        ];
        $seenCooperations = [];
        $validatedRows = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $kdkmpName = trim((string) ($row['nama_kdkmp'] ?? ''));
            $developmentStatus = mb_strtolower(trim((string) ($row['status_pembangunan'] ?? '')));
            $geraiStatus = mb_strtolower(trim((string) ($row['status_gerai'] ?? '')));
            $row['nama_kdkmp'] = $kdkmpName;
            $row['status_pembangunan'] = $developmentStatuses[$developmentStatus] ?? $developmentStatus;
            $row['status_gerai'] = $geraiStatuses[$geraiStatus] ?? $geraiStatus;

            foreach (['persentase_pembangunan_pengembang', 'persentase_pembangunan_lapangan'] as $progressField) {
                $progress = $row[$progressField] ?? null;
                if (is_string($progress)) {
                    $progress = trim(str_replace('%', '', $progress));
                    $row[$progressField] = $progress === '' ? null : $progress;
                }
            }

            $validator = Validator::make($row->toArray(), [
                'nama_kdkmp' => ['required', 'string', 'max:255'],
                'status_pembangunan' => ['required', Rule::in(['belum_terbangun', 'proses_pembangunan', 'telah_terbangun'])],
                'persentase_pembangunan_pengembang' => ['nullable', 'numeric', 'between:0,100'],
                'persentase_pembangunan_lapangan' => ['nullable', 'numeric', 'between:0,100'],
                'status_gerai' => ['required', Rule::in(['belum_ada', 'belum_buka', 'operasional'])],
                'keterangan' => ['nullable', 'string'],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$rowNumber}: {$message}";
                }
                continue;
            }

            $matches = $cooperations->get(mb_strtolower($kdkmpName), collect());
            if ($matches->count() !== 1) {
                $errors[] = $matches->isEmpty()
                    ? "Baris {$rowNumber}: KDKMP \"{$kdkmpName}\" tidak ditemukan."
                    : "Baris {$rowNumber}: Nama KDKMP \"{$kdkmpName}\" tidak unik.";
                continue;
            }

            $cooperation = $matches->first();
            if (isset($seenCooperations[$cooperation->id])) {
                $errors[] = "Baris {$rowNumber}: KDKMP \"{$kdkmpName}\" tercantum lebih dari satu kali.";
                continue;
            }

            $seenCooperations[$cooperation->id] = true;
            $validatedRows[] = [
                'cooperation_id' => $cooperation->id,
                'development_status' => $row['status_pembangunan'],
                'developer_progress' => $this->emptyToNull($row['persentase_pembangunan_pengembang'] ?? null),
                'field_progress' => $this->emptyToNull($row['persentase_pembangunan_lapangan'] ?? null),
                'gerai_status' => $row['status_gerai'],
                'description' => $this->emptyToNull($row['keterangan'] ?? null),
            ];
        }

        if ($errors) {
            return $this->importError($errors);
        }

        DB::transaction(function () use ($validatedRows) {
            foreach ($validatedRows as $data) {
                $gerai = CooperationGerai::withTrashed()
                    ->firstOrNew(['cooperation_id' => $data['cooperation_id']]);
                $gerai->fill($data);
                if ($gerai->trashed()) {
                    $gerai->restore();
                } else {
                    $gerai->save();
                }
            }
        });

        return redirect()->route('cooperation-gerais.index')
            ->with('success', count($validatedRows) . ' data gerai berhasil diimpor.');
    }

    private function importError(array $errors)
    {
        return redirect()->route('cooperation-gerais.index')
            ->with('error', 'Data belum diimpor. Periksa kembali file Excel.')
            ->with('importErrors', $errors);
    }

    private function emptyToNull(mixed $value): mixed
    {
        return $value === null || trim((string) $value) === '' ? null : $value;
    }

    private function validateData(Request $request, ?CooperationGerai $gerai = null): array
    {
        return $request->validate([
            'cooperation_id' => [
                'required',
                'integer',
                'exists:cooperations,id',
                Rule::unique('cooperation_gerais', 'cooperation_id')
                    ->ignore($gerai?->id)
                    ->whereNull('deleted_at'),
            ],
            'development_status' => ['required', Rule::in(['belum_terbangun', 'proses_pembangunan', 'telah_terbangun'])],
            'developer_progress' => ['nullable', 'numeric', 'between:0,100'],
            'field_progress' => ['nullable', 'numeric', 'between:0,100'],
            'gerai_status' => ['required', Rule::in(['belum_ada', 'belum_buka', 'operasional'])],
            'description' => ['nullable', 'string'],
        ]);
    }

    private function developmentStatusLabel(string $status): string
    {
        return match ($status) {
            'belum_terbangun' => 'Belum Terbangun',
            'proses_pembangunan' => 'Proses Pembangunan',
            'telah_terbangun' => 'Telah Terbangun',
            default => '-',
        };
    }

    private function geraiStatusLabel(string $status): string
    {
        return match ($status) {
            'belum_ada' => 'Belum Ada',
            'belum_buka' => 'Belum Buka',
            'operasional' => 'Operasional',
            default => '-',
        };
    }
}
