<?php

namespace App\Models;

use App\Traits\HasActiveRouteBinding;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasActiveRouteBinding;
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'company',
        'description',
        'start_date',
        'end_date',
        'type',
        'active',
        'position',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'position' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Experience $experience): void {
            if ((int) $experience->position > 0) {
                return;
            }

            $experience->position = (int) static::query()->max('position') + 1;
        });
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position')->orderBy('id');
    }
}
