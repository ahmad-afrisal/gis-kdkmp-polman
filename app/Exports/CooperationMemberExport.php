<?php

namespace App\Exports;

use App\Models\FormTen;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CooperationMemberExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize
{
    private $rowNumber = 0;

    public function query(): Builder
    {
        return FormTen::query()
            ->with([
                'cooperation:id,name,bussiness_assistant_id,village_id',
                'cooperation.village:id,name,district_id',
                'cooperation.village.district:id,name',
                'cooperation.bussinessAssistant:id,name',
            ])
            ->orderBy('id');
    }

    public function map($row): array
    {
        return [
            ++$this->rowNumber,
            data_get($row, 'cooperation.village.district.name', '-'),
            data_get($row, 'cooperation.bussinessAssistant.name', '-'),
            data_get($row, 'cooperation.name', '-'),
            $row->initial_membership,
            $row->addition_of_members,
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kecamatan',
            'Nama BA',
            'Nama KDKMP',
            'Anggota Awal',
            'Penambahan Anggota',
        ];
    }
}
