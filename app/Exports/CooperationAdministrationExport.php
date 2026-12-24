<?php

namespace App\Exports;

use App\Models\CooperationAdministration;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CooperationAdministrationExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    public function __construct(
        private array $documentTypes,
        private ?int $districtId = null,
        private ?string $documentType = null,
    ) {
    }

    public function query(): Builder
    {
        return CooperationAdministration::query()
            ->with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,name,district_id',
                'cooperation.village.district:id,name',
            ])
            ->when($this->districtId, function (Builder $query, int $districtId) {
                $query->whereHas('cooperation.village', function (Builder $villageQuery) use ($districtId) {
                    $villageQuery->where('district_id', $districtId);
                });
            })
            ->when($this->documentType, function (Builder $query, string $documentType) {
                $query->where("items->{$documentType}", 1);
            })
            ->orderBy('id');
    }

    public function map($administration): array
    {
        $row = [
            $administration->id,
            data_get($administration, 'cooperation.village.district.name', '-'),
            data_get($administration, 'cooperation.village.name', '-'),
            data_get($administration, 'cooperation.name', '-'),
        ];

        foreach (array_keys($this->documentTypes) as $key) {
            $row[] = (int) ($administration->items[$key] ?? 0) === 1 ? 'Ada' : 'Belum';
        }

        return $row;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Kecamatan',
            'Nama Desa',
            'Nama KDKMP',
            ...array_values($this->documentTypes),
        ];
    }
}
