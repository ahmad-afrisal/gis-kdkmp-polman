<?php

namespace App\Http\Controllers;

use App\Exports\CooperationGeraiExport;
use App\Models\Cooperation;
use App\Models\CooperationGerai;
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
            $query = CooperationGerai::with('cooperation:id,name')->orderByDesc('updated_at');

            return DataTables::of($query)
                ->addColumn('cooperation_name', fn ($item) => $item->cooperation->name ?? '-')
                ->addColumn('development_status_label', fn ($item) => $this->developmentStatusLabel($item->development_status))
                ->addColumn('gerai_status_label', fn ($item) => $this->geraiStatusLabel($item->gerai_status))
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

        return view('cooperation-gerai.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cooperation-gerai.create', [
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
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
