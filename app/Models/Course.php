<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'category',
        'description',
        'is_active',
        'duration',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'duration'  => 'integer',
    ];

    // Auto-generate slug on creation if missing
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            if (!$course->slug) {
                $course->slug = Str::slug($course->name);
            }
        });
    }
}
