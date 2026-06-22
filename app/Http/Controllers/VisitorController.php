<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use Carbon\Carbon;

class VisitorController extends Controller
{
    public function getStats()
    {
        $today = Visitor::whereDate('created_at', Carbon::today())
            ->distinct('ip_address')
            ->count('ip_address');

      $total = Visitor::distinct('ip_address')->count('ip_address');

        $online = Visitor::where('terakhir_dilihat', '>=', now()->subMinutes(5))
            ->distinct('ip_address')
            ->count('ip_address');

        return response()->json([
            'today' => $today,
            'total' => $total,
            'online' => $online
        ]);
    }

    public function track(Request $request)
    {
        $today = \Carbon\Carbon::today()->toDateString();
        Visitor::updateOrCreate(
            [
                'ip_address' => $request->ip(),
                'created_at'  => Carbon::today(),
            ],
            [
                'url_akses'  => $request->fullUrl(),
                'terakhir_dilihat' => now(),
            ]
        );

        return response()->json(['status' => 'success']);
    }
}
