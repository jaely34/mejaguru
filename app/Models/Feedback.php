<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'feedbacks';

    // Kolom yang boleh diisi melalui form
    protected $fillable = [
        'email',
        'category',
        'satisfaction',
        'content',
        'upvotes',
        'status'
    ];
}