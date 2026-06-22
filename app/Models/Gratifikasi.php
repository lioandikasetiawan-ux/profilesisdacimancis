<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gratifikasi extends Model
{
    use HasFactory;

    protected $table = 'gratifikasis';

    protected $fillable = [
        'image',
        'is_active'
    ];
}
