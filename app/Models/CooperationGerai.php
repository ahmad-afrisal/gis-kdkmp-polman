<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CooperationGerai extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cooperation_id',
        'development_status',
        'developer_progress',
        'field_progress',
        'gerai_status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'developer_progress' => 'decimal:2',
            'field_progress' => 'decimal:2',
        ];
    }

    public function cooperation(): BelongsTo
    {
        return $this->belongsTo(Cooperation::class);
    }
}
