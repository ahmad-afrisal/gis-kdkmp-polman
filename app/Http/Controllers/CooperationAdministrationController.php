<?php

namespace App\Http\Controllers;

use App\Exports\CooperationAdministrationExport;
use App\Models\Cooperation;
use App\Models\CooperationAdministration;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CooperationAdministrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documentTypes = $this->administrationItems();

        if (request()->ajax()) {
            $query = CooperationAdministration::with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,district_id',
                'cooperation.village.district:id,name',
            ]);

            if (request()->filled('district_id')) {
                $districtId = (int) request()->input('district_id');
                $query->whereHas('cooperation.village', fn ($villageQuery) => $villageQuery->where('district_id', $districtId));
            }

            $documentType = request()->input('document_type');
            if (in_array($documentType, array_keys($documentTypes), true)) {
                $query->where("items->{$documentType}", 1);
            }

            $dataTable = DataTables::of($query)
                ->addColumn('district_name', fn ($item) => $item->cooperation?->village?->district?->name ?? '-')
                ->addColumn('cooperation_name', fn ($item) => $item->cooperation?->name ?? '-')
                ->orderColumn('district_name', function ($query, $order) {
                    $districtName = District::query()
                        ->select('districts.name')
                        ->join('villages', 'districts.id', '=', 'villages.district_id')
                        ->join('cooperations', 'villages.id', '=', 'cooperations.village_id')
                        ->whereColumn('cooperations.id', 'cooperation_administrations.cooperation_id')
                        ->whereNull('villages.deleted_at')
                        ->whereNull('cooperations.deleted_at')
                        ->limit(1);

                    $query->orderBy($districtName, $order);
                })
                ->orderColumn('cooperation_name', function ($query, $order) {
                    $cooperationName = Cooperation::query()
                        ->select('name')
                        ->whereColumn('cooperations.id', 'cooperation_administrations.cooperation_id');

                    $query->orderBy($cooperationName, $order);
                })
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('cooperation-administrations.edit', $item) . '" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">Edit</a>
                    <form action="' . route('cooperation-administrations.destroy', $item) . '" method="POST" class="inline-block" onsubmit="return confirm(\'Hapus data administrasi ini?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded shadow-lg">Hapus</button>
                    </form>';
                });

            foreach ($documentTypes as $key => $label) {
                $dataTable->addColumn($key, fn ($item) => $this->formatDocumentStatus($item->items[$key] ?? false));
                $dataTable->orderColumn($key, function ($query, $order) use ($key) {
                    $query->orderBy("items->{$key}", $order);
                });
            }

            return $dataTable
                ->rawColumns(array_merge(array_keys($documentTypes), ['action']))
                ->make(true);
        }

        $documentStats = array_fill_keys(array_keys($documentTypes), 0);
        $districtStats = District::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->mapWithKeys(fn (District $district) => [
                $district->id => [
                    'id' => $district->id,
                    'name' => $district->name,
                    'documents' => array_fill_keys(array_keys($documentTypes), 0),
                ],
            ])
            ->all();

        $administrations = CooperationAdministration::with([
            'cooperation:id,village_id',
            'cooperation.village:id,district_id',
        ])->get(['cooperation_id', 'items']);

        foreach ($administrations as $administration) {
            $items = $administration->items ?? [];
            $districtId = $administration->cooperation?->village?->district_id;

            foreach ($documentTypes as $key => $label) {
                if ((int) ($items[$key] ?? 0) !== 1) {
                    continue;
                }

                $documentStats[$key]++;
                if ($districtId !== null && isset($districtStats[$districtId])) {
                    $districtStats[$districtId]['documents'][$key]++;
                }
            }
        }

        return view('cooperation-administration.index', [
            'totalCooperations' => Cooperation::count(),
            'documentTypes' => $documentTypes,
            'documentStats' => $documentStats,
            'districtDocumentStats' => array_values($districtStats),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cooperations = Cooperation::whereNotIn(
            'id',
            CooperationAdministration::select('cooperation_id')
        )->orderBy('name')->get(['id', 'name']);

        return view('cooperation-administration.create', [
            'cooperations' => $cooperations,
            'administrationItems' => $this->administrationItems(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        CooperationAdministration::create($data);

        return redirect()->route('cooperation-administrations.index')->with('success', 'Data administrasi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CooperationAdministration $cooperationAdministration)
    {
        return view('cooperation-administration.edit', [
            'administration' => $cooperationAdministration,
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
            'administrationItems' => $this->administrationItems(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CooperationAdministration $cooperationAdministration)
    {
        $cooperationAdministration->update($this->validateData($request, $cooperationAdministration));

        return redirect()->route('cooperation-administrations.index')->with('success', 'Data administrasi berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CooperationAdministration $cooperationAdministration)
    {
        $cooperationAdministration->delete();

        return redirect()->route('cooperation-administrations.index')->with('success', 'Data administrasi berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'document_type' => ['nullable', 'string', Rule::in(array_keys($this->administrationItems()))],
        ]);

        return Excel::download(
            new CooperationAdministrationExport(
                $this->administrationItems(),
                isset($validated['district_id']) ? (int) $validated['district_id'] : null,
                $validated['document_type'] ?? null,
            ),
            'data-administrasi-kdkmp.xlsx'
        );
    }

    private function validateData(Request $request, ?CooperationAdministration $administration = null): array
    {
        $rules = [
            'cooperation_id' => [
                'required',
                'integer',
                'exists:cooperations,id',
                Rule::unique('cooperation_administrations', 'cooperation_id')
                    ->ignore($administration?->id)
                    ->whereNull('deleted_at'),
            ],
        ];

        foreach (array_keys($this->administrationItems()) as $key) {
            $rules["items.{$key}"] = ['required', 'boolean'];
        }

        $validated = $request->validate($rules);

        $items = [];
        foreach (array_keys($this->administrationItems()) as $key) {
            $items[$key] = (bool) ($validated['items'][$key] ?? false);
        }

        return [
            'cooperation_id' => (int) $validated['cooperation_id'],
            'items' => $items,
        ];
    }

    private function formatDocumentStatus(mixed $status): string
    {
        if ((int) $status === 1) {
            return '<span class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Ada</span>';
        }

        return '<span class="rounded bg-red-100 px-2 py-1 text-xs font-semibold text-red-800">Belum</span>';
    }

    private function administrationItems(): array
    {
        return [
            'item_1' => 'Akta Pendirian',
            'item_2' => 'AHU',
            'item_3' => 'NPWP',
            'item_4' => 'NIB',
            'item_5' => 'Rekening Bank',
            'item_6' => 'PBG/SLF',
            'item_7' => 'Surat Keterangan Lahan',
        ];
    }
}
