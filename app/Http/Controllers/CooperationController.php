<?php

namespace App\Http\Controllers;

use App\Exports\CooperationExport;
use App\Http\Requests\CooperationStoreRequest;
use App\Http\Requests\CooperationUpdateRequest;
use App\Models\BussinessAssistant;
use App\Models\Cooperation;
use App\Models\District;
use App\Models\Village;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class CooperationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = Cooperation::query()
                ->with(['village.district', 'formSeven']);

            return DataTables::of($query)
                ->addColumn('location', function (Cooperation $item) {
                    return collect([
                        $item->village?->name,
                        $item->village?->district?->name,
                    ])->filter()->implode(', ') ?: '-';
                })
                ->addColumn('number_of_member', fn (Cooperation $item) => $item->formSeven?->number_of_member ?? '-')
                ->editColumn('principal_saving', fn (Cooperation $item) => $item->principal_saving === null
                    ? '-'
                    : 'Rp ' . number_format((int) $item->principal_saving, 0, ',', '.'))
                ->editColumn('mandatory_saving', fn (Cooperation $item) => $item->mandatory_saving === null
                    ? '-'
                    : 'Rp ' . number_format((int) $item->mandatory_saving, 0, ',', '.'))
                ->addColumn('status_verval', function ($item) {
                    return $item->status_verval
                        ? '<span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Terverifikasi</span>'
                        : '<span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">Belum</span>';
                })
                ->addColumn('action', function ($item) {
                    $actions = '<div class="flex flex-wrap justify-center gap-2">';

                    if (auth()->user()->can('cooperations.view')) {
                        $actions .= '<a href="' . route('cooperations.show', $item) . '" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200">Detail</a>';
                        $actions .= '<a href="' . route('cooperations.images.index', $item) . '" class="rounded-lg bg-sky-100 px-3 py-2 text-xs font-bold text-sky-700 hover:bg-sky-200">Gambar</a>';
                    }

                    if (auth()->user()->can('cooperations.edit')) {
                        $actions .= '<a href="' . route('cooperations.edit', $item) . '" class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-bold text-amber-800 hover:bg-amber-200">Edit</a>';
                    }

                    if (auth()->user()->can('cooperations.delete')) {
                        $actions .= '<form action="' . route('cooperations.destroy', $item) . '" method="POST" onsubmit="return confirm(\'Hapus data koperasi ini?\')">'
                            . csrf_field() . method_field('DELETE')
                            . '<button type="submit" class="rounded-lg bg-rose-100 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-200">Hapus</button></form>';
                    }

                    return $actions . '</div>';
                })
                ->rawColumns(['status_verval', 'action'])
                ->make(true);
        }

        // Ambil data titik untuk peta
        $locations = Cooperation::select(
            'name',
            'latitude',
            'longtitude',
            'full_address',
            'subdomain',
            'leader_name',
            'phone',
            'email',
            'nib'
        )->whereNotNull('latitude')->whereNotNull('longtitude')->get();

        $villages = Village::select('id', 'type', 'name', 'geojson')->get();

        $districts = District::select('id', 'name', 'geojson')->get();
        $totalCooperations = Cooperation::count();
        $mappedCooperations = $locations->count();

        return view('cooperation.index', compact(
            'locations',
            'villages',
            'districts',
            'totalCooperations',
            'mappedCooperations'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $villages = Village::orderBy('name')->pluck('name', 'id');
        $bussinessAssistants = BussinessAssistant::orderBy('name')->pluck('name', 'id');

        return view('cooperation.create', compact('villages', 'bussinessAssistants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CooperationStoreRequest $request)
    {
        $data = $request->validated();
        $numberOfMembers = $data['number_of_member'] ?? null;
        unset($data['number_of_member']);

        DB::transaction(function () use ($data, $numberOfMembers) {
            $cooperation = Cooperation::create($data);

            if ($numberOfMembers !== null) {
                $cooperation->formSeven()->create(['number_of_member' => $numberOfMembers]);
            }
        });

        return redirect()->route('cooperations.index')
            ->with('success', 'Data koperasi berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cooperation $cooperation)
    {
        $cooperation->load(['village.district', 'bussinessAssistant', 'formSeven']);

        return view('cooperation.show', compact('cooperation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cooperation $cooperation)
    {
        $cooperation->load('formSeven');
        $villages = Village::orderBy('name')->pluck('name', 'id');
        $bussinessAssistants = BussinessAssistant::orderBy('name')->pluck('name', 'id');

        return view('cooperation.edit', compact('cooperation', 'villages', 'bussinessAssistants'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CooperationUpdateRequest $request, Cooperation $cooperation)
    {
        $data = $request->validated();
        $numberOfMembers = $data['number_of_member'] ?? null;
        unset($data['number_of_member']);

        DB::transaction(function () use ($cooperation, $data, $numberOfMembers) {
            $cooperation->update($data);

            $formSeven = $cooperation->formSeven()->first();
            if ($formSeven) {
                $formSeven->update(['number_of_member' => $numberOfMembers]);
            } elseif ($numberOfMembers !== null) {
                $cooperation->formSeven()->create(['number_of_member' => $numberOfMembers]);
            }
        });

        return redirect()->route('cooperations.index')
            ->with('success', 'Data koperasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cooperation $cooperation)
    {
        $cooperation->delete();

        return redirect()->route('cooperations.index')
            ->with('success', 'Data koperasi berhasil dihapus.');
    }

    public function export()
    {
        return Excel::download(new CooperationExport(), 'data-koperasi-merah-putih.xlsx');
    }
}
