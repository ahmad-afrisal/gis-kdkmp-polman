<?php

namespace App\Http\Controllers;

use App\Models\Cooperation;
use App\Models\CooperationSarpras;
use App\Support\CooperationCatalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CooperationSarprasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = CooperationSarpras::with('cooperation:id,name')->orderByDesc('updated_at');

            return DataTables::of($query)
                ->addColumn('cooperation_name', fn ($item) => $item->cooperation->name ?? '-')
                ->addColumn('available_count', function ($item) {
                    $items = $item->items ?? [];
                    $count = collect($items)->filter(fn ($status) => (int) $status === 1)->count();
                    return '<span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">' . $count . ' Ada</span>';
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

        return view('cooperation-sarpras.index');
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
