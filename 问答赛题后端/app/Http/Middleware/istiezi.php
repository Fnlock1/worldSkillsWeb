<?php

namespace App\Http\Middleware;

use App\Models\tiezi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class istiezi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tiezi = tiezi::query()
            ->where([
                'id' => $request->post("objId")
            ])->first();
        if (!$tiezi) {
            \response()->json([
                "message" => "tiezi not found"
            ])->send();
            die();
        }

        $request->attributes->add(["tiezi" => $tiezi]);
        return $next($request);
    }
}
