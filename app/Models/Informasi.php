<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Informasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nik',
        'email',
        'phone',
        'institution',
        'address',
        'ktp_path',
        'permohonan_path',
        'rincian',
        'tujuan',
    ];
}
