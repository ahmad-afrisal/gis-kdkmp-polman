<?php

namespace App\Http\Controllers;

use App\Models\Cooperation;
use App\Models\ExistingCooperative;
use App\Models\Rat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
