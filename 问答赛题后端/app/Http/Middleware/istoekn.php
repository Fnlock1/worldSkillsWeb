<?php

namespace App\Http\Middleware;

use App\Models\client;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class istoekn
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $token = $request->header("token");
            $client = client::query()->where([
                'token' => $token,
            ])->first();
        if (!$client) {
             response()->json([
                 "message" => 'not found',
                 "data" => []
            ],404)->send();
             die();
        }

        $request->attributes->add(["client" => $client]);
        return $next($request);
    }
}
