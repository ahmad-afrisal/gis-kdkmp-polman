<?php

namespace App\Http\Controllers;

use App\Exports\CooperationManagerExport;
use App\Exports\CooperationManagerTemplateExport;
use App\Imports\CooperationManagerImport;
use App\Models\Cooperation;
use App\Models\CooperationManager;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CooperationManagerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = CooperationManager::with('cooperation.village.district')
                ->when(request('district_id'), function ($query, $districtId) {
                    $query->whereHas('cooperation.village', function ($query) use ($districtId) {
                        $query->where('district_id', $districtId);
                    });
                })
                ->orderByDesc('updated_at');

            return DataTables::of($query)
                ->addColumn('cooperation_name', fn($item) => $item->cooperation->name ?? '-')
                ->addColumn('district_name', fn($item) => $item->cooperation->village->district->name ?? '-')
                ->addColumn('manager_status', fn($item) => $item->has_manager
                    ? '<span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">Ada</span>'
                    : '<span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">Belum Ada</span>')
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('cooperation-managers.edit', $item) . '" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">Edit</a>
                    <form action="' . route('cooperation-managers.destroy', $item) . '" method="POST" class="inline-block" onsubmit="return confirm(\'Hapus data manager ini?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded shadow-lg">Hapus</button>
                    </form>';
                })
                ->rawColumns(['manager_status', 'action'])
                ->make(true);
        }

        $totalCooperations = Cooperation::count();
        $cooperationsWithManager = Cooperation::whereHas('manager', function ($query) {
            $query->where('has_manager', true);
        })->count();

        $districtManagerStats = District::query()
            ->select(['id', 'name'])
            ->withCount(['cooperations as manager_count' => function ($query) {
                $query->whereHas('manager', function ($query) {
                    $query->where('has_manager', true);
                });
            }])
            ->orderBy('name')
            ->get();

        return view('cooperation-manager.index', [
            'districts' => District::orderBy('name')->get(['id', 'name']),
            'statistics' => [
                'total_cooperations' => $totalCooperations,
                'with_manager' => $cooperationsWithManager,
                'without_manager' => $totalCooperations - $cooperationsWithManager,
                'total_employees' => CooperationManager::sum('employee_count'),
            ],
            'districtManagerStats' => $districtManagerStats,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cooperations = Cooperation::whereNotIn(
            'id',
            CooperationManager::select('cooperation_id')
        )->orderBy('name')->get(['id', 'name']);

        return view('cooperation-manager.create', [
            'cooperations' => $cooperations,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        CooperationManager::create($data);

        return redirect()->route('cooperation-managers.index')->with('success', 'Data manager berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CooperationManager $cooperationManager)
    {
        return view('cooperation-manager.edit', [
            'manager' => $cooperationManager,
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CooperationManager $cooperationManager)
    {
        $cooperationManager->update($this->validateData($request));

        return redirect()->route('cooperation-managers.index')->with('success', 'Data manager berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CooperationManager $cooperationManager)
    {
        $cooperationManager->delete();

        return redirect()->route('cooperation-managers.index')->with('success', 'Data manager berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
        ]);

        $districtId = isset($validated['district_id']) ? (int) $validated['district_id'] : null;

        return Excel::download(
            new CooperationManagerExport($districtId),
            'data-manager-kdkmp.xlsx'
        );
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new CooperationManagerTemplateExport(),
            'template-manager-kdkmp.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:20480'],
        ]);

        $import = new CooperationManagerImport();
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
            return $this->importError(['File Excel tidak berisi data manager.']);
        }

        $requiredHeadings = [
            'nama_kdkmp',
            'status_manager',
            'nama_manager',
            'kontak',
            'jumlah_karyawan',
            'keterangan',
        ];
        $missingHeadings = array_diff($requiredHeadings, array_keys($rows->first()->toArray()));
        if ($missingHeadings) {
            return $this->importError([
                'Kolom template tidak lengkap. Gunakan template Manager KDKMP yang tersedia.',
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
        $seenCooperations = [];
        $validatedRows = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $kdkmpName = trim((string) ($row['nama_kdkmp'] ?? ''));
            $status = mb_strtolower(trim((string) ($row['status_manager'] ?? '')));
            $employeeCount = $row['jumlah_karyawan'] ?? null;
            if (is_float($employeeCount) && floor($employeeCount) === $employeeCount) {
                $row['jumlah_karyawan'] = (int) $employeeCount;
            }
            $row['nama_kdkmp'] = $kdkmpName;
            $row['status_manager'] = $status;

            $validator = Validator::make($row->toArray(), [
                'nama_kdkmp' => ['required', 'string', 'max:255'],
                'status_manager' => ['required', Rule::in(['ada', 'belum ada', 'ya', 'tidak', 'true', 'false', '1', '0'])],
                'nama_manager' => ['nullable', 'string', 'max:255'],
                'kontak' => ['nullable', 'string', 'max:255'],
                'jumlah_karyawan' => ['nullable', 'integer', 'min:0'],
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
                'has_manager' => in_array($status, ['ada', 'ya', 'true', '1'], true),
                'name' => $this->emptyToNull($row['nama_manager'] ?? null),
                'contact' => $this->emptyToNull($row['kontak'] ?? null),
                'employee_count' => $this->emptyToNull($row['jumlah_karyawan'] ?? null),
                'description' => $this->emptyToNull($row['keterangan'] ?? null),
            ];
        }

        if ($errors) {
            return $this->importError($errors);
        }

        DB::transaction(function () use ($validatedRows) {
            foreach ($validatedRows as $data) {
                $manager = CooperationManager::withTrashed()
                    ->firstOrNew(['cooperation_id' => $data['cooperation_id']]);
                $manager->fill($data);
                if ($manager->trashed()) {
                    $manager->restore();
                } else {
                    $manager->save();
                }
            }
        });

        return redirect()->route('cooperation-managers.index')
            ->with('success', count($validatedRows) . ' data manager berhasil diimpor.');
    }

    private function importError(array $errors)
    {
        return redirect()->route('cooperation-managers.index')
            ->with('error', 'Data belum diimpor. Periksa kembali file Excel.')
            ->with('importErrors', $errors);
    }

    private function emptyToNull(mixed $value): mixed
    {
        return $value === null || trim((string) $value) === '' ? null : $value;
    }

    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'cooperation_id' => ['required', 'integer', 'exists:cooperations,id'],
            'has_manager' => ['required', 'boolean'],
            'name' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'employee_count' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['has_manager'] = (bool) $validated['has_manager'];

        return $validated;
    }
}
