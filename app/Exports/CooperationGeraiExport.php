<?php

namespace App\Exports;

use App\Models\CooperationGerai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CooperationGeraiExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return CooperationGerai::with('cooperation:id,name')
            ->orderByDesc('updated_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama KDKMP',
            'Status Pembangunan',
            'Persentase Pembangunan Pengembang',
            'Persentase Pembangunan Lapangan',
            'Status Gerai',
            'Keterangan',
        ];
    }

    public function map($gerai): array
    {
        return [
            $gerai->id,
            $gerai->cooperation->name ?? '-',
            match ($gerai->development_status) {
                'belum_terbangun' => 'Belum Terbangun',
                'proses_pembangunan' => 'Proses Pembangunan',
                'telah_terbangun' => 'Telah Terbangun',
                default => '-',
            },
            $gerai->developer_progress !== null ? $gerai->developer_progress . '%' : '-',
            $gerai->field_progress !== null ? $gerai->field_progress . '%' : '-',
            match ($gerai->gerai_status) {
                'belum_ada' => 'Belum Ada',
                'belum_buka' => 'Belum Buka',
                'operasional' => 'Operasional',
                default => '-',
            },
            $gerai->description ?: '-',
        ];
    }
}
