<?php

namespace Tests\Feature;

use App\Exports\ExistingCooperativeTemplateSheet;
use App\Imports\ExistingCooperativeImport;
use App\Http\Requests\ExistingCooperativeStoreRequest;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class ExistingCooperativeCoordinatesTest extends TestCase
{
    public function test_coordinates_are_optional_but_must_be_provided_as_a_valid_pair(): void
    {
        $rules = (new ExistingCooperativeStoreRequest())->rules();
        $coordinateRules = array_intersect_key($rules, array_flip(['latitude', 'longitude']));

        $this->assertFalse(Validator::make([], $coordinateRules)->fails());
        $this->assertFalse(Validator::make([
            'latitude' => '-90',
            'longitude' => '180',
        ], $coordinateRules)->fails());
        $this->assertTrue(Validator::make([
            'latitude' => '-3.4',
        ], $coordinateRules)->fails());
        $this->assertTrue(Validator::make([
            'latitude' => '90.1',
            'longitude' => '119.3',
        ], $coordinateRules)->fails());
        $this->assertTrue(Validator::make([
            'latitude' => '-3.4',
            'longitude' => '180.1',
        ], $coordinateRules)->fails());
    }

    public function test_upload_template_includes_reference_ids_and_coordinate_columns(): void
    {
        $headings = (new ExistingCooperativeTemplateSheet())->headings();
        $addressIndex = array_search('alamat', $headings, true);

        $this->assertSame(['alamat', 'latitude', 'longitude', 'kode_pos'], array_slice($headings, $addressIndex, 4));
        $this->assertContains('bentuk_koperasi_id', $headings);
        $this->assertContains('jenis_koperasi_id', $headings);
        $this->assertContains('model_pengelolaan_id', $headings);
        $this->assertContains('kelompok_koperasi_id', $headings);
    }

    public function test_excel_import_reads_only_the_data_sheet(): void
    {
        $spreadsheet = new Spreadsheet();
        $dataSheet = $spreadsheet->getActiveSheet();
        $dataSheet->setTitle('Data Koperasi');
        $dataSheet->fromArray(['nik', 'nama_koperasi'], null, 'A1');
        $dataSheet->fromArray(['TEST-001', 'Koperasi Uji'], null, 'A2');

        $referenceSheet = $spreadsheet->createSheet();
        $referenceSheet->setTitle('Referensi');
        $referenceSheet->fromArray(['Jenis Referensi', 'ID'], null, 'A1');
        $referenceSheet->fromArray(['Bentuk Koperasi', 1], null, 'A2');

        $temporaryFile = tempnam(sys_get_temp_dir(), 'cooperative-import-');
        $path = $temporaryFile . '.xlsx';
        unlink($temporaryFile);

        try {
            (new Xlsx($spreadsheet))->save($path);

            $import = new ExistingCooperativeImport();
            Excel::import($import, $path);

            $this->assertCount(1, $import->rows());
            $this->assertSame('TEST-001', $import->rows()->first()['nik']);
            $this->assertSame('Koperasi Uji', $import->rows()->first()['nama_koperasi']);
        } finally {
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
