<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Mail;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Ramsey\Uuid\Uuid;
use App\Mail\ForgotPasswordNotification;

use App\Models\User;

use App\Models\Sessions\SessionData;


class AuthController extends Controller
{

    public function __construct()
    {

    }

    private function decrypt($data)
    {
        $secret = env('JWT_SECRET');
        $iv     = substr($secret, 0, 16);

        try {$decrypted = openssl_decrypt(
            $data,
            'AES-256-CBC',
            $secret,
            0,
            $iv
        );

        return $decrypted;
        } catch (\Exception $e) {
          return false;
        }
    }

    private function encrypt($data)
    {
        $secret = env('JWT_SECRET');
        $iv     = substr($secret, 0, 16);


        try {

            $encrypted = openssl_encrypt(
                $data,
                'AES-256-CBC',
                $secret,
                0,
                $iv
            );
            return $encrypted;
        } catch (\Exception $e) {
            return false;
        }

    }


    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username'    => 'required|max:255',
            'password'    => 'required'
        ]);

        if ($validator->fails()) {
            return response()
            ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(422);
        }

        $check  = User::with(["role",
                              "permision_role.role",
                              "permision_role.permission",
                              "community"
                              ])
                              ->where([["email",$request->username],
                                      ["password",sha1($request->password)],
                                      ["status","active"]])->first();

        if($check){

            $token  = $this->jwt($check,$request->ip(),$request->userAgent());
            // return '1111';
            User::where("user_id",$check->user_id)->update([
                "updated_at"    => date("Y-m-d H:i:s")
            ]);

            $response = [
                'access_token'  => $token,
                'refresh_token' => $check->remember_token,
                'token_type'    => 'bearer',
                'expires_in'    => time() + (60*60*6)
            ];

            if($response){

                return response()
                ->json(['status'=>200 ,'datas' => $response, 'errors' => null])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(200);

            }else{

                return response()
                ->json(['status'=>500 ,'datas' => null, 'errors' => "server error"])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(500);
            }


        }else{

          $errors = [
              "email"   => ["Email / Password Code not match"]
          ];
          if (app()->getLocale() == "id") {

            $errors = [
                "email"   => ["Alamat Surel / Kata Sandi tidak cocok"]
            ];

          }

            return response()
            ->json(['status'=>422 ,'datas' => null, 'errors' => $errors])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(422);

        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
                'phone'                 => 'required|without_spaces|max:255|unique:users,phone',
                'email'                 => 'required|without_spaces|max:255|email|unique:users,email',
                'name'                  => 'required|max:255',
                'password'              => 'required',
                'password_konf'         => 'required',
        ]);

            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            if($request->password == $request->password_konf){
                $model                          = new User();
                $model->role_id                 = 2;
                $model->email                   = $request->email;
                $model->name                    = $request->name;
                $model->phone                   = $request->phone;
                $model->username                = $request->phone;
                $model->community_id            = $request->community_id;
                $model->password                = sha1($request->password);
                $model->status			        = "active";
                $model->remember_token          = Uuid::uuid1();
                $model->created_by               = $request->name;
                $model->updated_by               = $request->name;
                $model->save();
            }else{
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => ['message'=>'password confirmation not same']])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);

            }



            return response()
            ->json(['status'=>200 ,'datas' => ["user_id" => $model->user_id], 'errors' => null])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(200);

    }

    public function logout(Request $request)
    {
        $auth           = $request->auth;

        $fileSessions   = storage_path('sessions') . '/'.$auth->user_id.'.json';
        if (file_exists( $fileSessions)){
            unlink($fileSessions);
        }

        $headers = $this->getAuthorizationHeader();
        // HEADER: Get the access token from the header
        if (!empty($headers)) {
            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {

                $token    = $matches[1];

                $dataSessionsClient = [
                    "session_value" => $token
                ];

                $sessionsClient = new SessionData();
                $sessionsClient->destroyToken($dataSessionsClient);
            }
        }



        return response()
        ->json(['status'=>200 ,'datas' => $auth->user_id, 'errors' => null])
        ->withHeaders([
            'Content-Type'          => 'application/json',
        ])
        ->setStatusCode(200);
    }

    private function getAuthorizationHeader(){
        $headers = null;
        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER["Authorization"]);
        }
        else if (isset($_SERVER['HTTP_AUTHORIZATION'])) { //Nginx or fast CGI
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            // Server-side fix for bug in old Android versions (a nice side-effect of this fix means we don't care about capitalization for Authorization)
            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            //print_r($requestHeaders);
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }
        return $headers;
    }


    private function jwt(User $user , $ip , $userAgent) {

        $user["keyIp"]      = @base64_encode(gzcompress((string) $ip));
        $user["keyAgent"]   = @base64_encode(gzcompress((string) $userAgent));

        $payload = [
            'iss'           => "token",
            'sub'           => base64_encode(json_encode($user)), // $user,
            'iat'           => time(),
            'exp'           => time() + (60*60*6)
        ];

        return JWT::encode($payload, env('JWT_SECRET'), 'HS256');

    }


    public function resetPassword(Request $request){

      $validator = Validator::make($request->all(), [
          'email'         => 'required|max:255|email',
      ]);

      if ($validator->fails()) {
          return response()
          ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
          ->withHeaders([
              'Content-Type'          => 'application/json',
          ])
          ->setStatusCode(422);
      }


      $check  = User::where([["email",$request->email],["status","active"]])->first();
      if($check){

        $subject    = 'Bert Community - Reset Password';
            $emails     = [
                array(
                    'email' => $check->email,
                    'name'  => $check->name,
                    'type'  => 'to'
                ),
            ];

            $link       =  env('APP_FRONTEND_URL')."reset-password/{$check->email}/{$check->remember_token}";

            Mail::to($emails)->send(new ForgotPasswordNotification($subject,$check,$link));

            $message = trans("translate.successfullySend");
            return response()
            ->json(['status'=>200 ,'datas' =>["messages" => "Permintaan sukses, cek email anda"], 'errors' => null])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(200);

      }else{

        $errors = [
            "email"   => ["Email not match"]
        ];
        if (app()->getLocale() == "id") {

          $errors = [
              "email"   => ["Alamat Surel tidak cocok"]
          ];

        }

        return response()
        ->json(['status'=>422 ,'datas' => null, 'errors' => $errors])
        ->withHeaders([
            'Content-Type'          => 'application/json',
        ])
        ->setStatusCode(422);
      }

    }

    public function changePassword(Request $request){

      $validator = Validator::make($request->all(), [
          'email'         => 'required|max:255|email',
          'token'         => 'required',
          'password'      => 'required|min:3|max:255|confirmed'
      ]);

      if ($validator->fails()) {
          return response()
          ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
          ->withHeaders([
              'Content-Type'          => 'application/json',
          ])
          ->setStatusCode(422);
      }

      $check  = User::where([["email",$request->email],["remember_token",$request->token],["status","active"]])->first();
      if($check){
        $uuid1 = Uuid::uuid1();
        User::where("user_id",$check->user_id)->update([
            "password"        => sha1($request->password),
            "remember_token"  => $uuid1,
            "updated_at"      => date("Y-m-d H:i:s")
        ]);

        $message = trans("translate.successfullyUpdate");
        return response()
                ->json(['status'=>200 ,'datas' => ['messages' => $message], 'errors' => null])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
            ->setStatusCode(200);
      }else{
        $errors = [
            "email"   => ["Email not match"]
        ];
        if (app()->getLocale() == "id") {

          $errors = [
              "email"   => ["Alamat Surel tidak cocok"]
          ];

        }

        return response()
        ->json(['status'=>422 ,'datas' => null, 'errors' => $errors])
        ->withHeaders([
            'Content-Type'          => 'application/json',
        ])
        ->setStatusCode(422);
      }


    }

  }
