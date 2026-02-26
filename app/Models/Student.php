<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = ['name', 'nis', 'nisn'];

    // Relasi balik: Siswa ini ikut kelas apa saja?
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }
}