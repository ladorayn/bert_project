<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB,Mail;
use Firebase\JWT\JWT;
use Firebase\JWT\ExpiredException;
use App\Http\Controllers\AdditionalController as Additional;

use App\Models\EmailNotifications;
use App\Models\BankTransactions;
use App\Models\User;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    protected $additional;
    public function __construct()
    {
        $this->additional           = new Additional;
    }


    public function index(Request $request)
    {
        $message =  env('APP_ENV')." ".trans("translate.welcome").'Bert Community';
		return response()
            ->json(['status'=>200 ,'datas' => ['message' => $message], 'errors' => null])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
		    ->setStatusCode(200);

    }



    public function profile(Request $request){
        $auth               = $request->auth;

        return response()
        ->json(['status'=>200 ,'datas' => $auth, 'errors' => null])
        ->withHeaders([
          'Content-Type'          => 'application/json',
          ])
        ->setStatusCode(200);

    }

}
