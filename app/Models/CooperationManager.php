<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CooperationManager extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cooperation_id',
        'has_manager',
        'name',
        'contact',
        'employee_count',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'has_manager' => 'boolean',
            'employee_count' => 'integer',
        ];
    }

    public function cooperation(): BelongsTo
    {
        return $this->belongsTo(Cooperation::class);
    }
}
