<?php

namespace App\Http\Controllers;

use App\Exports\RatExport;
use App\Exports\RatTemplateExport;
use App\Imports\RatImport;
use App\Models\Cooperation;
use App\Models\ExistingCooperative;
use App\Models\Rat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Yajra\DataTables\Facades\DataTables;

class RatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = Rat::query()->orderByDesc('rat_date');

            return DataTables::of($query)
                ->addColumn('cooperative_name', fn ($item) => $item->cooperativeName())
                ->addColumn('cooperative_type', function ($item) {
                    return $item->cooperative_type === 'existing'
                        ? '<span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">Koperasi Existing</span>'
                        : '<span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">Koperasi Merah Putih</span>';
                })
                ->editColumn('rat_date', fn ($item) => $item->rat_date?->format('d-m-Y'))
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('rats.edit', $item) . '" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">Edit</a>
                    <form action="' . route('rats.destroy', $item) . '" method="POST" class="inline-block" onsubmit="return confirm(\'Hapus data RAT ini?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded shadow-lg">Hapus</button>
                    </form>';
                })
                ->rawColumns(['cooperative_type', 'action'])
                ->make(true);
        }

        return view('rats.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rats.create', $this->cooperativeOptions());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Rat::create($data);

        return redirect()->route('rats.index')->with('success', 'Data RAT berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rat $rat)
    {
        return view('rats.edit', array_merge(
            ['rat' => $rat],
            $this->cooperativeOptions()
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rat $rat)
    {
        $rat->update($this->validateData($request));

        return redirect()->route('rats.index')->with('success', 'Data RAT berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rat $rat)
    {
        $rat->delete();

        return redirect()->route('rats.index')->with('success', 'Data RAT berhasil dihapus.');
    }

    public function downloadTemplate()
    {
        return Excel::download(new RatTemplateExport(), 'template-rat-kdkmp.xlsx');
    }

    public function export()
    {
        return Excel::download(new RatExport(), 'data-rat-kdkmp.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:20480'],
        ]);

        $import = new RatImport();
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
            return $this->importError(['File Excel tidak berisi data RAT.']);
        }

        $requiredHeadings = ['nama_kdkmp', 'tanggal_rat'];
        if (array_diff($requiredHeadings, array_keys($rows->first()->toArray()))) {
            return $this->importError([
                'Kolom template tidak lengkap. Gunakan template RAT KDKMP yang tersedia.',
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
        $validatedRows = [];
        $seenRecords = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;
            $kdkmpName = trim((string) ($row['nama_kdkmp'] ?? ''));
            $ratDate = $this->normalizeRatDate($row['tanggal_rat'] ?? null);
            $validator = Validator::make([
                'nama_kdkmp' => $kdkmpName,
                'tanggal_rat' => $ratDate,
            ], [
                'nama_kdkmp' => ['required', 'string', 'max:255'],
                'tanggal_rat' => ['required', 'date_format:Y-m-d'],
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
            $recordKey = $cooperation->id . ':' . $ratDate;
            if (isset($seenRecords[$recordKey])) {
                $errors[] = "Baris {$rowNumber}: RAT untuk KDKMP \"{$kdkmpName}\" pada tanggal {$ratDate} tercantum lebih dari satu kali.";
                continue;
            }

            $seenRecords[$recordKey] = true;
            $validatedRows[] = [
                'cooperative_type' => 'merah_putih',
                'cooperative_id' => $cooperation->id,
                'rat_date' => $ratDate,
            ];
        }

        if ($errors) {
            return $this->importError($errors);
        }

        DB::transaction(function () use ($validatedRows) {
            foreach ($validatedRows as $data) {
                $rat = Rat::withTrashed()->firstOrNew([
                    'cooperative_type' => $data['cooperative_type'],
                    'cooperative_id' => $data['cooperative_id'],
                    'rat_date' => $data['rat_date'],
                ]);
                if ($rat->trashed()) {
                    $rat->restore();
                } else {
                    $rat->save();
                }
            }
        });

        return redirect()->route('rats.index')
            ->with('success', count($validatedRows) . ' data RAT berhasil diimpor.');
    }

    private function normalizeRatDate(mixed $value): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_numeric($value)) {
            $serialDate = (float) $value;
            if ($serialDate >= 1 && $serialDate <= 2958465) {
                return ExcelDate::excelToDateTimeObject($serialDate)->format('Y-m-d');
            }
        }

        $date = trim((string) $value);

        return $date === '' ? null : $date;
    }

    private function importError(array $errors)
    {
        return redirect()->route('rats.index')
            ->with('error', 'Data RAT belum diimpor. Periksa kembali file Excel.')
            ->with('importErrors', $errors);
    }

    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'cooperative_type' => ['required', Rule::in(['existing', 'merah_putih'])],
            'cooperative_id' => ['required', 'integer'],
            'rat_date' => ['required', 'date'],
        ]);

        $table = $validated['cooperative_type'] === 'existing'
            ? ExistingCooperative::class
            : Cooperation::class;

        if (!$table::whereKey($validated['cooperative_id'])->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'cooperative_id' => 'Nama koperasi tidak valid.',
            ]);
        }

        return $validated;
    }

    private function cooperativeOptions(): array
    {
        return [
            'existingCooperatives' => ExistingCooperative::orderBy('name')->get(['id', 'name']),
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
        ];
    }
}
