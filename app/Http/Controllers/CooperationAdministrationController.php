<?php

namespace App\Http\Controllers;

use App\Models\Cooperation;
use App\Models\CooperationAdministration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CooperationAdministrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = CooperationAdministration::with('cooperation:id,name')->orderByDesc('updated_at');

            return DataTables::of($query)
                ->addColumn('cooperation_name', fn ($item) => $item->cooperation->name ?? '-')
                ->addColumn('available_count', function ($item) {
                    $count = collect($item->items ?? [])
                        ->filter(fn ($status) => (int) $status === 1)
                        ->count();
                    return '<span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">' . $count . ' Ada</span>';
                })
                ->addColumn('action', function ($item) {
                    return '
                    <a href="' . route('cooperation-administrations.edit', $item) . '" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-2 rounded shadow-lg">Edit</a>
                    <form action="' . route('cooperation-administrations.destroy', $item) . '" method="POST" class="inline-block" onsubmit="return confirm(\'Hapus data administrasi ini?\')">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded shadow-lg">Hapus</button>
                    </form>';
                })
                ->rawColumns(['available_count', 'action'])
                ->make(true);
        }

        return view('cooperation-administration.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cooperation-administration.create', [
            'cooperations' => Cooperation::orderBy('name')->get(['id', 'name']),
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
