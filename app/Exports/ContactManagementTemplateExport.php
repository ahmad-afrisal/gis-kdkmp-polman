<?php

namespace App\Exports;

use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ContactManagementTemplateExport implements FromArray, WithColumnFormatting, WithHeadings, ShouldAutoSize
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

    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'Nama KDKMP',
            ...array_values($this->fields),
        ];
    }

    public function columnFormats(): array
    {
        $formats = [];
        for ($column = 1; $column <= count($this->fields) + 1; $column++) {
            $formats[Coordinate::stringFromColumnIndex($column)] = NumberFormat::FORMAT_TEXT;
        }

        return $formats;
    }

    public function headingKeys(): array
    {
        return collect($this->fields)
            ->mapWithKeys(fn ($label, $field) => [Str::slug($label, '_') => $field])
            ->all();
    }
}
