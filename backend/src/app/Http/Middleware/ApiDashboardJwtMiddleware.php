<?php
namespace App\Http\Middleware;
use Closure;
use Exception;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
class ApiDashboardJwtMiddleware
{
    /*public function handle($request, Closure $next, $guard = null)
	{
		$token 			= $request->bearerToken();
        $refreshToken 	= $this->bearerRefreshToken($request);

        if(!$token) {
            // Unauthorized response if token not there

			$message = trans("translate.tokenprovided");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        }

        $fileSessions   = storage_path('sessions') . '/sessions.json';
        if (!file_exists( $fileSessions)){

			$message = trans("translate.tokenprovided");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        }

        try {

            $credentials = JWT::decode($token, env('JWT_SECRET'), ['HS256']);
        } catch(ExpiredException $e) {
            $message = trans("translate.ProvidedTokenexpired");
            return response()
                ->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
                ->withHeaders([
                  'Content-Type'          => 'application/json',
                  ])
                ->setStatusCode(401);
        } catch(Exception $e) {
            $message = trans("translate.tokendecoding");
            return response()
                ->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
                ->withHeaders([
                  'Content-Type'          => 'application/json',
                  ])
                ->setStatusCode(401);
        }

        $sub    = $credentials->sub;
        $json   = file_get_contents($fileSessions);
        $todos  = json_decode($json , true);

        if ( in_array($sub->user_id, array_column($todos, 'id')) ){

            $key        = array_search($sub->user_id, array_column($todos, 'id'));
            $userAgent  = $request->userAgent();
            $detailSub  = $todos[$key];

            if($userAgent != $detailSub["userAgent"]){
                $message = trans("translate.tokenprovided");
                return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
            }

        }else{
            $message = trans("translate.tokenprovided");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        }

        // $user = User::find($credentials->sub->user_id);
        // Now let's put the user in the request class so that you can grab it from there
        $request->auth 						= $sub;


        return $next($request);

    }*/


 	public function handle($request, Closure $next, $guard = null)
    {

		$token 			= $request->bearerToken();
        //$refreshToken 	= $this->bearerRefreshToken($request);

       // dd ($request->header('Refresh-Token'));
        if(!$token) {

            // Unauthorized response if token not there

			$message = trans("translate.tokenprovided");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        }

        try {
            // $decoded = JWT::decode($token, $key, ['HS256']);

            // $credentials    = JWT::decode($token, env('JWT_SECRET'), ['HS256']);

            $credentials    = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));

            $sub            = json_decode(base64_decode($credentials->sub), false);

        } catch(ExpiredException $e) {
			$message = trans("translate.ProvidedTokenexpired");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        } catch(Exception $e) {
			$message = trans("translate.tokendecoding");
			return response()
				->json(['status'=>401 ,'datas' => null, 'errors' => ['message' => [$message]]])
				->withHeaders([
				  'Content-Type'          => 'application/json',
				  ])
				->setStatusCode(401);
        }


        $request->auth 						= $sub;
        return $next($request);
    }


    private function decrypt($data)
    {

        // $secret = env('JWT_SECRET');
        // $iv     = substr($secret, 0, 16);

        try {

            $decrypted = @gzuncompress(@base64_decode($data));

            return $decrypted;
        } catch (\Exception $e) {
          return false;
        }
    }

	public function bearerToken(){
		$header	= $this->header('Authorization','');
		if(Str::startsWith($header, 'Bearer ')){
			return Str::substr($header, 7);
		}
	}


	private function bearerRefreshToken($request){
		$header = explode(':', $request->header('Refresh-Token'));
		$refreshToken = @trim($header[0]);
		return $refreshToken;
	}


	private function getTotalLastLogin($date1){
		$date2 = date("Y-m-d H:i:s");

		$diff = abs(strtotime($date2) - strtotime($date1));

		$years 	= floor($diff / (365*60*60*24));
		$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
		$days 	= floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));

		return $days;
	}


	private function refreshToken($token){
		$user = User::where([["token",$token],["status","active"]])->first();
		if($user){
			User::where("user_id",$user->user_id)->update([
                "updated_at"    => date("Y-m-d H:i:s")
            ]);

			$check  = User::where("user_id",$user->user_id)->first();
			$payload = [
				'iss' => "token",
				'sub' => $user,
				'iat' => time(),
				'exp' => time() + (1440*60*7)
			];

			return JWT::encode($payload, env('JWT_SECRET'));
		}else{
			return false;
		}
	}

}
