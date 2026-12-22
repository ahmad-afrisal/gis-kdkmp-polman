<?php

namespace App\Http\Controllers;

use App\Models\Cooperation;
use App\Models\CooperationSarpras;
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
        return [
            'item_1' => 'Truk 6 Ban Bak Kayu/Besi',
            'item_2' => 'Pick-up 4WD (4x4)',
            'item_3' => 'Motor Bak Roda 3',
            'item_4' => 'Set Mesin Kasir',
            'item_5' => '1 Set CCTV (8 Kamera, HDD 2 TB)',
            'item_6' => 'Internet',
            'item_7' => 'Set Software Kasir - Layanan Implementasi Sistem Informasi',
            'item_8' => 'Set Software Kasir - Support Tahunan dan Pemeliharaan',
            'item_9' => '1 Set Software Kasir',
            'item_10' => 'Air Conditioner',
            'item_11' => 'Furniture Gerai, Apotek dan Klinik - 1 Set Furniture Gerai',
            'item_12' => 'Furniture Gerai, Apotek dan Klinik - Lemari Display Apotek',
            'item_13' => 'Furniture Gerai, Apotek dan Klinik - Perlengkapan Klinik',
            'item_14' => 'Perlengkapan Rak Gerai',
            'item_15' => 'Alat Pemadam Api Ringan (APAR)',
            'item_16' => 'Keranjang Belanja',
            'item_17' => 'Seragam KDKMP',
            'item_18' => 'Pallet',
            'item_19' => 'Printer',
            'item_20' => 'Brankas',
            'item_21' => 'Genset',
            'item_22' => 'ATK (Stempel, Struk, Thermal Label, dll.)',
            'item_23' => 'Alat Kebersihan',
            'item_24' => 'Computer (All in One)',
            'item_25' => 'Perlengkapan Beverages dan Frozen Foods',
            'item_26' => 'Kipas Ceiling',
            'item_27' => 'Exhaust Fan',
            'item_28' => 'Loker Lemari',
            'item_29' => 'Alarm Toko',
            'item_30' => 'Mesin Absensi',
        ];
    }
}
