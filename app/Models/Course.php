<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // Import ini

class Course extends Model
{
    protected $fillable = ['user_id', 'name', 'slug', 'grade', 'semester'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            // Membuat slug dari nama + random string agar unik
            $course->slug = Str::slug($course->name) . '-' . Str::lower(Str::random(5));
        });
    }

    // Beritahu Laravel untuk mencari data berdasarkan slug di URL
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
}