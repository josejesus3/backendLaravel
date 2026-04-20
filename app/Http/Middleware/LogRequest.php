<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogRequest {
    /**
    * Handle an incoming request.
    *
    * @param  Closure( Request ): ( Response )  $next
    */

    public function handle( Request $request, Closure $next ): Response {
        $data = [
            'url'=>$request->fullUrl(),
            'ip'=>$request->ip(),
            'method'=>$request->method(),
            'header'=>$request->headers->all(),
            'body'=>$request->getContent()
        ];
        dd( $data );
        return $next( $request );
    }
}
