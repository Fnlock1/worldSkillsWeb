<?php

namespace App\Http\Middleware;

use App\Models\comment;
use App\Models\tiezi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class iscomment
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tiezi = comment::query()
            ->where([
                'id' => $request->post("objId")
            ])->first();
        if (!$tiezi) {
            \response()->json([
                "message" => "comment not found"
            ])->send();
            die();
        }

        $request->attributes->add(["comment" => $tiezi]);
        return $next($request);
    }
}
