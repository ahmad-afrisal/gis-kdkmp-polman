<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CooperationSarprasTemplateExport implements FromArray, WithColumnFormatting, WithHeadings, ShouldAutoSize
{
    public function __construct(private array $sarprasItems)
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
            ...array_values($this->sarprasItems),
        ];
    }

    public function columnFormats(): array
    {
        $formats = [];
        for ($column = 1; $column <= count($this->sarprasItems) + 1; $column++) {
            $formats[Coordinate::stringFromColumnIndex($column)] = NumberFormat::FORMAT_TEXT;
        }

        return $formats;
    }
}
