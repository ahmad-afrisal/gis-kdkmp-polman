<?php

namespace App\Exports;

use App\Models\CooperationSarpras;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CooperationSarprasExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function __construct(private array $sarprasItems)
    {
    }

    public function query(): Builder
    {
        return CooperationSarpras::query()
            ->with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,name,district_id',
                'cooperation.village.district:id,name',
            ])
            ->orderByDesc('updated_at');
    }

    public function map($sarpras): array
    {
        $items = $sarpras->items ?? [];
        $availableCount = 0;
        $row = [
            $sarpras->id,
            data_get($sarpras, 'cooperation.village.district.name', '-'),
            data_get($sarpras, 'cooperation.village.name', '-'),
            data_get($sarpras, 'cooperation.name', '-'),
        ];

        foreach (array_keys($this->sarprasItems) as $key) {
            $isAvailable = (int) ($items[$key] ?? 0) === 1;
            $row[] = $isAvailable ? 'Ada' : 'Belum';
            $availableCount += (int) $isAvailable;
        }

        $row[] = $availableCount;

        return $row;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kecamatan',
            'Desa/Kelurahan',
            'Nama KDKMP',
            ...array_values($this->sarprasItems),
            'Jumlah Sarpras Ada',
        ];
    }
}
