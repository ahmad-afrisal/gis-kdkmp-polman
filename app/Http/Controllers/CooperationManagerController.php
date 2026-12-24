<?php

namespace App\Http\Controllers;

use App\Exports\CooperationManagerExport;
use App\Models\Cooperation;
use App\Models\CooperationManager;
use App\Models\District;
use Illuminate\Http\Request;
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
