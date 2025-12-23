<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tip extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'category', 'difficulty', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($tip) {
            if (empty($tip->slug)) {
                $tip->slug = Str::slug($tip->title);
            }
        });

        static::updating(function ($tip) {
            if ($tip->isDirty('title') && empty($tip->slug)) {
                $tip->slug = Str::slug($tip->title);
            }
        });
    }
}
