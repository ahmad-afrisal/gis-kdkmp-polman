<?php

namespace App\Http\Controllers;

use App\Exports\ContactManagementExport;
use App\Exports\ContactManagementTemplateExport;
use App\Http\Requests\ContactManagementStoreRequest;
use App\Http\Requests\ContactManagementUpdateRequest;
use App\Imports\ContactManagementImport;
use App\Models\ContactManagement;
use App\Models\Cooperation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;

class ContactManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = ContactManagement::orderBy('updated_at', 'desc');
            // $query = Problem::query(); // ambil data farmer + user

            return DataTables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('contact-managements.edit', $item->id) . '" 
                        class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">
                        Edit
                    </a>
                ';
                })
                ->addColumn('cooperation', function ($item) {
                    return $item->cooperation ? $item->cooperation->name : '-';
                })
                ->rawColumns(['action'])
                ->make(true);
        }


        return view('contact-management.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cooperations = Cooperation::whereNotIn(
            'id',
            ContactManagement::select('cooperation_id')
        )->pluck('name', 'id');

        return view(
            'contact-management.create',
            [
                'cooperations' => $cooperations,
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactManagementStoreRequest $request)
    {
        $data = $request->validated();
        ContactManagement::create($data);

        return redirect()->route('contact-managements.index')->with('success', 'Contact Management berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ContactManagement $contactManagement)
    {
        $cooperations = Cooperation::pluck('name', 'id');


        return view(
            'contact-management.edit',
            [
                'data' => $contactManagement,
                'cooperations' => $cooperations,
            ]
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactManagementUpdateRequest $request, ContactManagement $contactManagement)
    {
        $data = $request->validated();

        $contactManagement->update($data);
        return to_route('contact-managements.index')->with('success', 'Kontak Pengurus berhasil diupdate');
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new ContactManagementTemplateExport(),
            'template-kontak-pengurus-kdkmp.xlsx'
        );
    }

    public function export()
    {
        return Excel::download(
            new ContactManagementExport(),
            'data-kontak-pengurus-kdkmp.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:20480'],
        ]);

        $import = new ContactManagementImport();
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
            return $this->importError(['File Excel tidak berisi data kontak pengurus.']);
        }

        $template = new ContactManagementTemplateExport();
        $headingKeys = $template->headingKeys();
        $requiredHeadings = ['nama_kdkmp', ...array_keys($headingKeys)];
        if (array_diff($requiredHeadings, array_keys($rows->first()->toArray()))) {
            return $this->importError([
                'Kolom template tidak lengkap. Gunakan template Kontak Pengurus KDKMP yang tersedia.',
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
            $contactData = [];
            foreach ($headingKeys as $heading => $field) {
                $value = $row[$heading] ?? null;
                $contactData[$field] = $value === null || trim((string) $value) === ''
                    ? null
                    : trim((string) $value);
            }

            $validator = Validator::make(
                array_merge(['nama_kdkmp' => $kdkmpName], $contactData),
                array_merge(
                    ['nama_kdkmp' => ['required', 'string', 'max:255']],
                    array_fill_keys(array_keys($contactData), ['nullable', 'string', 'max:255'])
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
            $validatedRows[] = [
                'cooperation_id' => $cooperation->id,
                ...$contactData,
            ];
        }

        if ($errors) {
            return $this->importError($errors);
        }

        DB::transaction(function () use ($validatedRows) {
            foreach ($validatedRows as $data) {
                $contact = ContactManagement::firstOrNew([
                    'cooperation_id' => $data['cooperation_id'],
                ]);
                $contact->fill($data)->save();
            }
        });

        return redirect()->route('contact-managements.index')
            ->with('success', count($validatedRows) . ' data kontak pengurus berhasil diimpor.');
    }

    private function importError(array $errors)
    {
        return redirect()->route('contact-managements.index')
            ->with('error', 'Data belum diimpor. Periksa kembali file Excel.')
            ->with('importErrors', $errors);
    }
}
