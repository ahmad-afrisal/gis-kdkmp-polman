<?php

namespace App\Exports;

use App\Models\Cooperation;
use App\Models\ExistingCooperative;
use App\Models\Rat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RatExport implements FromCollection, WithHeadings, WithColumnFormatting, ShouldAutoSize
{
    public function collection(): Collection
    {
        $rats = Rat::query()
            ->orderByDesc('rat_date')
            ->get(['id', 'cooperative_type', 'cooperative_id', 'rat_date']);
        $cooperationNames = Cooperation::query()
            ->whereIn('id', $rats->where('cooperative_type', 'merah_putih')->pluck('cooperative_id')->unique())
            ->pluck('name', 'id');
        $existingCooperativeNames = ExistingCooperative::query()
            ->whereIn('id', $rats->where('cooperative_type', 'existing')->pluck('cooperative_id')->unique())
            ->pluck('name', 'id');

        return $rats->map(function (Rat $rat) use ($cooperationNames, $existingCooperativeNames) {
            $isExisting = $rat->cooperative_type === 'existing';
            $cooperativeNames = $isExisting ? $existingCooperativeNames : $cooperationNames;

            return [
                $rat->id,
                $isExisting ? 'Koperasi Existing' : 'Koperasi Merah Putih',
                $cooperativeNames->get($rat->cooperative_id, '-'),
                ExcelDate::dateTimeToExcel($rat->rat_date),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Jenis Koperasi',
            'Nama Koperasi',
            'Tanggal RAT',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => 'yyyy-mm-dd',
        ];
    }
}
