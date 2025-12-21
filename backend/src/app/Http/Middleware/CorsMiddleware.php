<?php

/**
* Location: /app/Http/Middleware
*/
namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    private $unwantedHeaders = ['X-Powered-By', 'server', 'Server'];

    public function handle($request, Closure $next)

    {
        $APP_ENV 	= env('APP_ENV');
        if($APP_ENV == "development" || $APP_ENV == "local"){
            $allowedOrigins = ['*','https://bertscommunity.com','http://localhost:8080','http://localhost:8081','http://192.168.46.58:8080'];
        }else{
            $allowedOrigins = ['*','https://bertscommunity.com','http://localhost:8080'];
        }

        $origin = isset($_SERVER['HTTP_ORIGIN'])?$_SERVER['HTTP_ORIGIN']:'*';

        // Fix CORS origin logic
        $allowOrigin = '*'; // Default to allow all
        if ($origin !== '*' && in_array($origin, $allowedOrigins)) {
            $allowOrigin = $origin;
        } elseif (in_array('*', $allowedOrigins)) {
            $allowOrigin = '*';
        }

        $headers = [
            'Access-Control-Allow-Origin'      => $allowOrigin,
            'Access-Control-Allow-Methods'     => 'POST, GET, OPTIONS, PUT, DELETE, PATCH',
            'Access-Control-Allow-Credentials' => 'true',
            'Access-Control-Max-Age'           => '86400',
            'Access-Control-Allow-Headers'     => 'Content-Type, Authorization, X-Requested-With, AppToken'
        ];

        if ($request->isMethod('OPTIONS'))
        {
            return response()->json('{"method":"OPTIONS"}', 200, $headers);
        }

        $response = $next($request);
        foreach($headers as $key => $value)
        {
            $response->header($key, $value);
        }

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Feature-Policy', "vibrate 'none';geolocation 'none'");
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Strict-Transport-Security', 'max-age=16070400; includeSubDomains');
        $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self''unsafe-inline'; img-src 'self' * data:; font-src 'self' data: ; connect-src 'self'; media-src 'self'; object-src 'none'; base-uri 'self';");
        $response->headers->set('Expect-CT', 'enforce, max-age=30');
        $response->headers->set('Permissions-Policy', 'autoplay=(self), camera=(), encrypted-media=(self), fullscreen=(), geolocation=(self), gyroscope=(self), magnetometer=(), microphone=(), midi=(), payment=(), sync-xhr=(self), usb=()');
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        $this->removeUnwantedHeaders($this->unwantedHeaders);

        return $response;
    }

    private function removeUnwantedHeaders($headers): void
    {
        foreach ($headers as $header) {
            header_remove($header);
        }
    }
}
