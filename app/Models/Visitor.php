<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visitor extends Model
{
    use HasFactory;

    protected $table = 'visitors';

    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'url_akses',
        'ip_address',
        'terakhir_dilihat',
        'created_at',
    ];

    public static function getStats()
    {
        return [
            'today' => self::whereDate('created_at', Carbon::today())->count(),
            'total' => self::count(),
            'online' => self::where('terakhir_dilihat', '>=', now()->subMinutes(5))->count(),
        ];
    }
}
