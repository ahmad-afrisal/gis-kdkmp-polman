<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rat extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cooperative_type',
        'cooperative_id',
        'rat_date',
    ];

    protected function casts(): array
    {
        return [
            'rat_date' => 'date',
        ];
    }

    public function cooperation(): ?BelongsTo
    {
        return $this->cooperative_type === 'merah_putih'
            ? $this->belongsTo(Cooperation::class, 'cooperative_id')
            : null;
    }

    public function existingCooperative(): ?BelongsTo
    {
        return $this->cooperative_type === 'existing'
            ? $this->belongsTo(ExistingCooperative::class, 'cooperative_id')
            : null;
    }

    public function cooperativeName(): string
    {
        if ($this->cooperative_type === 'existing') {
            return ExistingCooperative::find($this->cooperative_id)?->name ?? '-';
        }

        return Cooperation::find($this->cooperative_id)?->name ?? '-';
    }
}
