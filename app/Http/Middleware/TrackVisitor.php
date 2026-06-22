<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $excludedPaths = ['guest/stats', 'guest/track', 'api/*'];

        if (!$request->is($excludedPaths)){
             Visitor::updateOrCreate(
            [
                'ip_address' => $request->ip(),
                'url_akses'  => $request->fullUrl(),
                'created_at' => \Carbon\Carbon::today(),
            ],
            [
                'terakhir_dilihat' => now(),
            ]
        );

        }

        return $next($request);
    }
}
