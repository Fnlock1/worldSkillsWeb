<?php

namespace App\Http\Middleware;

use App\Models\tiezi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TieziIsme
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $client = $request->attributes->get('client');
        $tiezi = tiezi::query()->where('id',$request->route('id'))->first();
        if ($tiezi->userId !== $client->id) {
            \response()->json([
                "message" => "是本人吗 你就该别人的帖子"
            ]);
        }

        $request->attributes->add('tiezi',$tiezi);
        return $next($request);
    }
}
