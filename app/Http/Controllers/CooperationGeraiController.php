<?php

namespace App\Http\Controllers;

use App\Exports\CooperationGeraiExport;
use App\Models\Cooperation;
use App\Models\CooperationGerai;
use App\Models\District;
use Illuminate\Http\Request;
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
