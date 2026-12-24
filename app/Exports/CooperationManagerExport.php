<?php

namespace App\Exports;

use App\Models\CooperationManager;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CooperationManagerExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function __construct(private ?int $districtId = null)
    {
    }

    public function query(): Builder
    {
        return CooperationManager::query()
            ->with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,name,district_id',
                'cooperation.village.district:id,name',
            ])
            ->when($this->districtId, function (Builder $query, int $districtId) {
                $query->whereHas('cooperation.village', function (Builder $query) use ($districtId) {
                    $query->where('district_id', $districtId);
                });
            })
            ->orderByDesc('updated_at');
    }

    public function map($manager): array
    {
        return [
            $manager->id,
            data_get($manager, 'cooperation.village.district.name', '-'),
            data_get($manager, 'cooperation.village.name', '-'),
            data_get($manager, 'cooperation.name', '-'),
            $manager->has_manager ? 'Ada' : 'Belum Ada',
            $manager->name ?: '-',
            $manager->contact ?: '-',
            $manager->employee_count ?? 0,
            $manager->description ?: '-',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Kecamatan',
            'Nama Desa',
            'Nama KDKMP',
            'Status Manager',
            'Nama Manager',
            'Kontak',
            'Jumlah Karyawan',
            'Keterangan',
        ];
    }
}
