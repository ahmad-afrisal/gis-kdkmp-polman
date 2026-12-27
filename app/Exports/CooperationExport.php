<?php

namespace App\Exports;

use App\Models\Cooperation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CooperationExport implements FromQuery, WithMapping, WithHeadings, WithColumnFormatting, ShouldAutoSize
{
    public function query(): Builder
    {
        return Cooperation::query()
            ->with(['village.district', 'bussinessAssistant', 'formSeven'])
            ->orderBy('name');
    }

    public function map($cooperation): array
    {
        return [
            $cooperation->id,
            $cooperation->name,
            data_get($cooperation, 'village.district.name', '-'),
            data_get($cooperation, 'village.name', '-'),
            data_get($cooperation, 'bussinessAssistant.name', '-'),
            $cooperation->legal_entity_number ?: '-',
            $cooperation->date_legal_entity_number
                ? ExcelDate::dateTimeToExcel(Carbon::parse($cooperation->date_legal_entity_number))
                : null,
            $cooperation->full_address,
            $cooperation->leader_name ?: '-',
            $cooperation->phone ?: '-',
            $cooperation->email ?: '-',
            $cooperation->principal_saving,
            $cooperation->mandatory_saving,
            $cooperation->formSeven?->number_of_member,
            $this->availability($cooperation->grocery_outlet),
            $this->availability($cooperation->village_pharmacy_outlet),
            $this->availability($cooperation->coopeative_office_outlet),
            $this->availability($cooperation->savings_and_loan_outlet),
            $this->availability($cooperation->village_clinic_outlet),
            $this->availability($cooperation->cold_storage_outlet),
            $this->availability($cooperation->logistics_outlet),
            $this->availability($cooperation->fertilize_outlet),
            $this->availability($cooperation->lpg_base_outlet),
            $this->availability($cooperation->postal_agent_outlet),
            $this->availability($cooperation->smart_agent_outlet),
            $this->availability($cooperation->microsite_account),
            $this->availability($cooperation->nib),
            $this->availability($cooperation->status_verval),
            $cooperation->latitude,
            $cooperation->longtitude,
            $cooperation->subdomain,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Koperasi',
            'Kecamatan',
            'Desa/Kelurahan',
            'Business Assistant',
            'Nomor SK AHU',
            'Tanggal SK AHU',
            'Alamat Lengkap',
            'Nama Ketua',
            'Nomor Telepon',
            'Email',
            'Simpanan Pokok',
            'Simpanan Wajib',
            'Jumlah Anggota',
            'Gerai Sembako',
            'Gerai Apotek',
            'Kantor Koperasi',
            'Simpan Pinjam',
            'Gerai Klinik',
            'Cold Storage',
            'Gerai Logistik',
            'Gerai Pupuk',
            'Pangkalan LPG',
            'Agen POS',
            'Laku Pandai',
            'Akun Microsite',
            'NIB',
            'Status Verval',
            'Latitude',
            'Longitude',
            'Subdomain',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => 'yyyy-mm-dd',
            'J' => NumberFormat::FORMAT_TEXT,
        ];
    }

    private function availability(mixed $value): string
    {
        return $value ? 'Ya' : 'Tidak';
    }
}
