<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CooperativeReferenceValue extends Model
{
    public const CATEGORIES = [
        'form_of_cooperative' => 'Bentuk Koperasi',
        'type_of_cooperative' => 'Jenis Koperasi',
        'management_model' => 'Model Pengelolaan',
        'cooperative_group' => 'Kelompok Koperasi',
    ];

    protected $fillable = ['category', 'name'];

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
