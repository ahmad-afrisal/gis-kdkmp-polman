<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ExistingCooperativeImport implements WithMultipleSheets
{
    private ExistingCooperativeDataSheetImport $dataSheet;

    public function __construct()
    {
        $this->dataSheet = new ExistingCooperativeDataSheetImport();
    }

    public function sheets(): array
    {
        return [
            'Data Koperasi' => $this->dataSheet,
        ];
    }

    public function rows(): Collection
    {
        return $this->dataSheet->rows();
    }
}
