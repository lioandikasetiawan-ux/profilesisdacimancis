<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'image', 'category','status' ,'author', 'published_at','is_pinned'];

    protected $casts = [
        'published_at' => 'date',
        'is_pinned' => 'integer',
    ];
}
