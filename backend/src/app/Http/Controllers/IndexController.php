<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Mail;

class IndexController extends Controller
{

    public function __construct()
    {

    }

    public function index()
    {
        $message =  env('APP_ENV')." ".trans("translate.welcome").'Bert Community';
		return response()
            ->json(['status'=>200 ,'datas' => ['message' => $message], 'errors' => null])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
		    ->setStatusCode(200);
    }

    public function checkPostMaxSize()
    {
        $postMaxSize = ini_get('post_max_size');

        return response()->json([
            'post_max_size' => $postMaxSize,
        ]);
    }
}
