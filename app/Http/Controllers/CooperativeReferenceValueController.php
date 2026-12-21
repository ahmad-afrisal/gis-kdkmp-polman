<?php

namespace App\Http\Controllers;

use App\Models\CooperativeReferenceValue;
use App\Models\ExistingCooperative;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CooperativeReferenceValueController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::of(CooperativeReferenceValue::query())
                ->addColumn('category_label', fn ($item) => $item->categoryLabel())
                ->addColumn('action', function ($item) {
                    return '
                        <a href="' . route('cooperative-reference-values.edit', $item->id) . '"
                            class="inline-block rounded bg-gray-500 px-2 py-1 font-bold text-white hover:bg-gray-700">
                            Edit
                        </a>
                        <form action="' . route('cooperative-reference-values.destroy', $item->id) . '" method="POST" class="inline-block"
                            onsubmit="return confirm(\'Hapus referensi ini?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="rounded bg-red-600 px-2 py-1 font-bold text-white hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('cooperative-reference-value.index');
    }

    public function create()
    {
        return view('cooperative-reference-value.form', [
            'categories' => CooperativeReferenceValue::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(CooperativeReferenceValue::CATEGORIES))],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cooperative_reference_values', 'name')->where('category', $request->input('category')),
            ],
        ]);

        CooperativeReferenceValue::create($validated);

        return redirect()->route('cooperative-reference-values.index')
            ->with('success', 'Referensi koperasi berhasil ditambahkan.');
    }

    public function edit(CooperativeReferenceValue $cooperativeReferenceValue)
    {
        return view('cooperative-reference-value.form', [
            'data' => $cooperativeReferenceValue,
            'categories' => CooperativeReferenceValue::CATEGORIES,
        ]);
    }

    public function update(Request $request, CooperativeReferenceValue $cooperativeReferenceValue)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cooperative_reference_values', 'name')
                    ->where('category', $cooperativeReferenceValue->category)
                    ->ignore($cooperativeReferenceValue->id),
            ],
        ]);

        DB::transaction(function () use ($validated, $cooperativeReferenceValue) {
            if ($cooperativeReferenceValue->name !== $validated['name']) {
                ExistingCooperative::withTrashed()
                    ->where($cooperativeReferenceValue->category, $cooperativeReferenceValue->name)
                    ->update([$cooperativeReferenceValue->category => $validated['name']]);
            }

            $cooperativeReferenceValue->update($validated);
        });

        return redirect()->route('cooperative-reference-values.index')
            ->with('success', 'Referensi koperasi berhasil diperbarui.');
    }

    public function destroy(CooperativeReferenceValue $cooperativeReferenceValue)
    {
        $inUse = ExistingCooperative::withTrashed()
            ->where($cooperativeReferenceValue->category, $cooperativeReferenceValue->name)
            ->exists();

        if ($inUse) {
            return redirect()->route('cooperative-reference-values.index')
                ->with('error', 'Referensi tidak dapat dihapus karena masih digunakan oleh data koperasi.');
        }

        $cooperativeReferenceValue->delete();

        return redirect()->route('cooperative-reference-values.index')
            ->with('success', 'Referensi koperasi berhasil dihapus.');
    }
}
