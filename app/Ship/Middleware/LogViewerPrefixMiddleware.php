<?php

namespace App\Ship\Middlewares;

use App\Ship\Parents\Middleware\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class LogViewerPrefixMiddleware extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->is('logs/show') || $request->is('logs/show/*') || $request->is('horizon') || $request->is('horizon/*')) {
            URL::forceRootUrl(config('app.url'));
        }
        return $next($request);
    }



}
