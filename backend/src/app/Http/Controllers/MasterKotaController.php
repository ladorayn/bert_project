<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Mail;
use Ramsey\Uuid\Uuid;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;

use Illuminate\Support\Facades\File;

use App\Http\Controllers\AdditionalController as Additional;

use App\Models\MasterKota;
use App\Models\PostalCode;
use Closure;
use DB;
use Exception;

class MasterKotaController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function province(Request $request)
    {
        $auth = $request->auth;
        if ($auth) {
            $province = $request->province;
            $sort_field = "province";
            $sort_type = "ASC";

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = MasterKota::selectRaw('DISTINCT province as province')->orderBy($sort_field, $sort_type);

            if ($province) {
                $like = "%{$province}%";
                $query = $query->where('province', 'LIKE', $like);
            }

            $response = $query->get()->toArray();
            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.forbiddenAccess");
            return response()
                ->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(403);
        }

    }

    public function city(Request $request, $province)
    {
        $auth = $request->auth;
        if ($auth) {
            $province = urldecode($province);
            $city = $request->city;
            $sort_field = "city";
            $sort_type = "ASC";

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = MasterKota::select('city')
                        ->where('province',$province)
                        ->orderBy($sort_field, $sort_type);

            if ($city) {
                $like = "%{$city}%";
                $query = $query->where('city', 'LIKE', $like);
            }

            $response = $query->get();
            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.forbiddenAccess");
            return response()
                ->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(403);
        }

    }

    public function kecamatan(Request $request, $city)
    {
        $auth = $request->auth;
        if ($auth) {
            $kota = urldecode($city);
            $kecamatan = $request->kecamatan;
            $sort_field = "district";
            $sort_type = "ASC";

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = PostalCode::selectRaw('distinct(district) as district')
                        ->where('city',$kota)
                        ->orderBy($sort_field, $sort_type);

            if ($kecamatan) {
                $like = "%{$kecamatan}%";
                $query = $query->where('district', 'LIKE', $like);
            }

            $response = $query->get();
            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.forbiddenAccess");
            return response()
                ->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(403);
        }

    }


}
