<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CooperationAdministrationTemplateExport implements FromArray, WithColumnFormatting, WithHeadings, ShouldAutoSize
{
    public function __construct(private array $documentTypes)
    {
    }

    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'Nama KDKMP',
            ...array_values($this->documentTypes),
        ];
    }

    public function columnFormats(): array
    {
        return array_fill_keys(range('A', chr(ord('A') + count($this->documentTypes))), NumberFormat::FORMAT_TEXT);
    }
}
