<?php

namespace App\Exports;

use App\Models\ContactManagement;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ContactManagementExport implements FromQuery, WithMapping, WithHeadings, WithColumnFormatting, ShouldAutoSize
{
    private array $fields = [
        'leader_name' => 'Nama Ketua',
        'leader_phone_number' => 'Kontak Ketua',
        'name_of_deputy_member' => 'Nama Wakil Ketua Bidang Anggota',
        'deputy_member_phone_number' => 'Kontak Wakil Ketua Bidang Anggota',
        'name_of_deputy_business' => 'Nama Wakil Ketua Bidang Usaha',
        'deputy_business_phone_number' => 'Kontak Wakil Ketua Bidang Usaha',
        'name_of_secretary' => 'Nama Sekretaris',
        'secretary_phone_number' => 'Kontak Sekretaris',
        'name_of_treasurer' => 'Nama Bendahara',
        'treasurer_phone_number' => 'Kontak Bendahara',
        'head_supervisory_board_name' => 'Nama Ketua Pengawas',
        'head_supervisory_board_phone_number' => 'Kontak Ketua Pengawas',
        'member_supervisory_board_i_name' => 'Nama Anggota Pengawas I',
        'member_supervisory_board_i_phone_number' => 'Kontak Anggota Pengawas I',
        'member_supervisory_board_ii_name' => 'Nama Anggota Pengawas II',
        'member_supervisory_board_ii_phone_number' => 'Kontak Anggota Pengawas II',
    ];

    private array $phoneFields = [
        'leader_phone_number',
        'deputy_member_phone_number',
        'deputy_business_phone_number',
        'secretary_phone_number',
        'treasurer_phone_number',
        'head_supervisory_board_phone_number',
        'member_supervisory_board_i_phone_number',
        'member_supervisory_board_ii_phone_number',
    ];

    public function query(): Builder
    {
        return ContactManagement::query()
            ->with([
                'cooperation:id,name,village_id',
                'cooperation.village:id,name,district_id',
                'cooperation.village.district:id,name',
            ])
            ->orderByDesc('updated_at');
    }

    public function map($contactManagement): array
    {
        $row = [
            $contactManagement->id,
            data_get($contactManagement, 'cooperation.village.district.name', '-'),
            data_get($contactManagement, 'cooperation.village.name', '-'),
            data_get($contactManagement, 'cooperation.name', '-'),
        ];

        foreach (array_keys($this->fields) as $field) {
            $row[] = $contactManagement->{$field} ?? '';
        }

        return $row;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kecamatan',
            'Desa/Kelurahan',
            'Nama KDKMP',
            ...array_values($this->fields),
        ];
    }

    public function columnFormats(): array
    {
        $formats = [];
        foreach (array_keys($this->fields) as $index => $field) {
            if (in_array($field, $this->phoneFields, true)) {
                $columnIndex = $index + 5;
                $formats[Coordinate::stringFromColumnIndex($columnIndex)] = NumberFormat::FORMAT_TEXT;
            }
        }

        return $formats;
    }
}
