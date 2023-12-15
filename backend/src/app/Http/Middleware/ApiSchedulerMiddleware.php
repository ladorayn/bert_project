<?php
namespace App\Http\Middleware;
use Closure;

class ApiSchedulerMiddleware
{
    public function handle($request, Closure $next, $guard = null)
    {
		$header	    = $request->header('AppToken');
		$AppToken   = env('JWT_SECRET');
        // tambah
       if($header != $AppToken){
            // Unauthorized response if token not there

			$message = trans("translate.tokenprovided");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        }

        return $next($request);
    }


}
