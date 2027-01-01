<?php

namespace App\Http\Controllers;

use App\Exports\CooperationSarprasExport;
use App\Exports\CooperationSarprasTemplateExport;
use App\Imports\CooperationSarprasImport;
use App\Models\Cooperation;
use App\Models\CooperationSarpras;
use App\Models\District;
use App\Support\CooperationCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CooperationSarprasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sarprasItems = $this->sarprasItems();

        if (request()->ajax()) {
            $query = CooperationSarpras::with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,district_id',
                'cooperation.village.district:id,name',
            ]);

            return DataTables::of($query)
                ->addColumn('cooperation_name', fn ($item) => $item->cooperation?->name ?? '-')
                ->addColumn('district_name', fn ($item) => $item->cooperation?->village?->district?->name ?? '-')
                ->addColumn('available_count', function ($item) use ($sarprasItems) {
                    $items = $item->items ?? [];
                    $count = collect($items)->filter(fn ($status) => (int) $status === 1)->count();

                    return sprintf(
                        '<span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">%d dari %d</span>',
                        $count,
                        count($sarprasItems)
                    );
                })
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('cooperation-sarpras.edit', $item) . '" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">Edit</a>
                    <form action="' . route('cooperation-sarpras.destroy', $item) . '" method="POST" class="inline-block" onsubmit="return confirm(\'Hapus data sarpras ini?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded shadow-lg">Hapus</button>
                    </form>';
                })
                ->rawColumns(['available_count', 'action'])
                ->make(true);
        }

        $districts = District::query()->orderBy('name')->get(['id', 'name']);
        $makeStatistics = fn () => [
            'total_cooperations' => 0,
            'recorded_sarpras' => 0,
            'available_count' => 0,
            'item_stats' => array_fill_keys(array_keys($sarprasItems), ['available' => 0, 'unavailable' => 0]),
        ];
        $districtStatistics = $districts->mapWithKeys(fn (District $district) => [
            $district->id => array_merge($makeStatistics(), ['id' => $district->id, 'name' => $district->name]),
        ])->all();
        $allStatistics = array_merge($makeStatistics(), ['id' => null, 'name' => 'Semua Kecamatan']);

        $cooperations = Cooperation::query()
            ->with('village:id,district_id')
            ->get(['id', 'village_id']);

        foreach ($cooperations as $cooperation) {
            $allStatistics['total_cooperations']++;
            $districtId = $cooperation->village?->district_id;
            if ($districtId !== null && isset($districtStatistics[$districtId])) {
                $districtStatistics[$districtId]['total_cooperations']++;
            }
        }

        $sarprasRecords = CooperationSarpras::query()
            ->with('cooperation:id,village_id', 'cooperation.village:id,district_id')
            ->get(['cooperation_id', 'items']);

        foreach ($sarprasRecords as $record) {
            $items = $record->items ?? [];
            $districtId = $record->cooperation?->village?->district_id;
            $allStatistics['recorded_sarpras']++;
            if ($districtId !== null && isset($districtStatistics[$districtId])) {
                $districtStatistics[$districtId]['recorded_sarpras']++;
            }

            foreach ($sarprasItems as $key => $label) {
                $available = (int) ($items[$key] ?? false) === 1;
                $statKey = $available ? 'available' : 'unavailable';
                if ($available) {
                    $allStatistics['available_count']++;
                }
                $allStatistics['item_stats'][$key][$statKey]++;

                if ($districtId !== null && isset($districtStatistics[$districtId])) {
                    if ($available) {
                        $districtStatistics[$districtId]['available_count']++;
                    }
                    $districtStatistics[$districtId]['item_stats'][$key][$statKey]++;
                }
            }
        }

        $allStatistics['unrecorded_sarpras'] = max(
            0,
            $allStatistics['total_cooperations'] - $allStatistics['recorded_sarpras']
        );
        $allStatistics['availability_percentage'] = $allStatistics['recorded_sarpras'] > 0
            ? round($allStatistics['available_count'] / ($allStatistics['recorded_sarpras'] * count($sarprasItems)) * 100, 1)
            : 0;
        foreach ($districtStatistics as &$statistics) {
            $statistics['unrecorded_sarpras'] = max(
                0,
                $statistics['total_cooperations'] - $statistics['recorded_sarpras']
            );
            $statistics['availability_percentage'] = $statistics['recorded_sarpras'] > 0
                ? round($statistics['available_count'] / ($statistics['recorded_sarpras'] * count($sarprasItems)) * 100, 1)
                : 0;
        }
        unset($statistics);

        return view('cooperation-sarpras.index', [
            'sarprasItems' => $sarprasItems,
            'districts' => $districts,
            'sarprasStatistics' => $allStatistics,
            'districtSarprasStatistics' => array_values($districtStatistics),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cooperation-sarpras.create', [
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
            'sarprasItems' => $this->sarprasItems(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        CooperationSarpras::create($data);

        return redirect()->route('cooperation-sarpras.index')->with('success', 'Data sarpras berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CooperationSarpras $cooperationSarpras)
    {
        return view('cooperation-sarpras.edit', [
            'sarpras' => $cooperationSarpras,
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
            'sarprasItems' => $this->sarprasItems(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CooperationSarpras $cooperationSarpras)
    {
        $cooperationSarpras->update($this->validateData($request, $cooperationSarpras));

        return redirect()->route('cooperation-sarpras.index')->with('success', 'Data sarpras berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CooperationSarpras $cooperationSarpras)
    {
        $cooperationSarpras->delete();

        return redirect()->route('cooperation-sarpras.index')->with('success', 'Data sarpras berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new CooperationSarprasTemplateExport($this->sarprasItems()),
            'template-sarpras-kdkmp.xlsx'
        );
    }

    public function export()
    {
        return Excel::download(
            new CooperationSarprasExport($this->sarprasItems()),
            'data-sarpras-kdkmp.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:20480'],
        ]);

        $import = new CooperationSarprasImport();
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
            return $this->importError(['File Excel tidak berisi data sarpras.']);
        }

        $sarprasItems = $this->sarprasItems();
        $headingKeys = collect($sarprasItems)
            ->mapWithKeys(fn ($label, $key) => [Str::slug($label, '_') => $key]);
        $requiredHeadings = ['nama_kdkmp', ...$headingKeys->keys()->all()];
        if (array_diff($requiredHeadings, array_keys($rows->first()->toArray()))) {
            return $this->importError([
                'Kolom template tidak lengkap. Gunakan template Sarpras KDKMP yang tersedia.',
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
        $statusValues = [
            'ada' => 1,
            'belum' => 0,
            'belum ada' => 0,
            'ya' => 1,
            'tidak' => 0,
            '1' => 1,
            '0' => 0,
            'true' => 1,
            'false' => 0,
        ];
        $seenCooperations = [];
        $validatedRows = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $kdkmpName = trim((string) ($row['nama_kdkmp'] ?? ''));
            $row['nama_kdkmp'] = $kdkmpName;
            $normalizedItems = [];

            foreach ($headingKeys as $heading => $itemKey) {
                $value = $row[$heading] ?? null;
                $status = is_bool($value)
                    ? ($value ? 'true' : 'false')
                    : mb_strtolower(trim((string) $value));
                $normalizedItems[$itemKey] = $statusValues[$status] ?? $status;
            }

            $validator = Validator::make(
                array_merge($row->toArray(), ['items' => $normalizedItems]),
                array_merge(
                    ['nama_kdkmp' => ['required', 'string', 'max:255']],
                    array_fill_keys(
                        array_map(fn ($key) => "items.{$key}", array_keys($sarprasItems)),
                        ['required', Rule::in([0, 1])]
                    )
                )
            );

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
            $items = [];
            foreach ($normalizedItems as $key => $value) {
                $items[$key] = (bool) $value;
            }

            $validatedRows[] = [
                'cooperation_id' => $cooperation->id,
                'items' => $items,
            ];
        }

        if ($errors) {
            return $this->importError($errors);
        }

        DB::transaction(function () use ($validatedRows) {
            foreach ($validatedRows as $data) {
                $sarpras = CooperationSarpras::withTrashed()
                    ->firstOrNew(['cooperation_id' => $data['cooperation_id']]);
                $sarpras->fill($data);
                if ($sarpras->trashed()) {
                    $sarpras->restore();
                } else {
                    $sarpras->save();
                }
            }
        });

        return redirect()->route('cooperation-sarpras.index')
            ->with('success', count($validatedRows) . ' data sarpras berhasil diimpor.');
    }

    private function importError(array $errors)
    {
        return redirect()->route('cooperation-sarpras.index')
            ->with('error', 'Data belum diimpor. Periksa kembali file Excel.')
            ->with('importErrors', $errors);
    }

    private function validateData(Request $request, ?CooperationSarpras $sarpras = null): array
    {
        $rules = [
            'cooperation_id' => [
                'required',
                'integer',
                'exists:cooperations,id',
                Rule::unique('cooperation_sarpras', 'cooperation_id')
                    ->ignore($sarpras?->id)
                    ->whereNull('deleted_at'),
            ],
        ];

        foreach (array_keys($this->sarprasItems()) as $key) {
            $rules["items.{$key}"] = ['required', 'boolean'];
        }

        $validated = $request->validate($rules);

        $items = [];
        foreach (array_keys($this->sarprasItems()) as $key) {
            $items[$key] = (bool) ($validated['items'][$key] ?? false);
        }

        return [
            'cooperation_id' => (int) $validated['cooperation_id'],
            'items' => $items,
        ];
    }

    private function sarprasItems(): array
    {
        return CooperationCatalog::sarprasItems();
    }
}
