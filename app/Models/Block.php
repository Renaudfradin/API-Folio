<?php

namespace App\Models;

use App\Support\HtmlContentSanitizer;
use App\Traits\HasActiveRouteBinding;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    use HasActiveRouteBinding;
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    protected static function booted(): void
    {
        static::saving(function (Block $block): void {
            $block->content = HtmlContentSanitizer::sanitizeBlocks($block->content);
        });
    }
}
