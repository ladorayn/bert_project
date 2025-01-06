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

use App\Models\Produk;
use Closure;
use DB;
use Exception;

class ProdukController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $checkPermission = $this->additional->checkPermission($request, 'ProdukController', 'method_read');
        if ($checkPermission) {
            $download = $request->download;
            $nama = $request->nama;
            $deskripsi = $request->deskripsi;

            $satuan = $request->satuan;
            $point = $request->point;
            $stok = $request->stok;
            $image = $request->image;
            $aktif = $request->aktif;

            $page = $request->page;
            $created_by = $request->created_by;
            $updated_by = $request->updated_by;
            $sort_field = "id";
            $sort_type = "DESC";
            $perPage = $request->limit;

            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = Produk::orderBy($sort_field, $sort_type);

            if ($nama) {
                $like = "%{$nama}%";
                $query = $query->where('nama', 'LIKE', $like);
            }

            if ($deskripsi) {
                $like = "%{$deskripsi}%";
                $query = $query->where('deskripsi', 'LIKE', $like);
            }

            if ($satuan) {
                $like = "%{$satuan}%";
                $query = $query->where('satuan', 'LIKE', $like);
            }

            if ($point) {
                $like = "%{$point}%";
                $query = $query->where('point', 'LIKE', $like);
            }

            if ($stok) {
                $like = "%{$stok}%";
                $query = $query->where('stok', 'LIKE', $like);
            }

            if ($aktif) {
                $like = "%{$aktif}%";
                $query = $query->where('aa', 'LIKE', $like);
            }

            if ($created_by) {
                $like = "%{$created_by}%";
                $query = $query->where('created_by', 'LIKE', $like);
            }

            if ($updated_by) {
                $like = "%{$updated_by}%";
                $query = $query->where('updated_by', 'LIKE', $like);
            }

            if ($perPage < 0) {
                $perPage = $query->count();
            }

            if ($download == "download") {
                $response = $query->get();
                return $this->downloadData($response);
            } else {
                $response = $query->paginate($perPage);

                return response()
                    ->json(['status' => 200, 'datas' => $response, 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            }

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

    public function select(Request $request)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'ProdukController', 'method_read');
        if ($checkPermission) {

            $community_id = $auth->community_id;

            // if($auth->community_id == 12){
            //     $community_id = 9;
            // }

            $query = Produk::where("community_id",$community_id)
                            ->where("aktif",1)
                            ->orderBy("id", "DESC");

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

    private function downloadData($datas)
    {
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $name = uniqid() . ".xlsx";
        $file_path = storage_path('download') . '/' . $name;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Description');

        $sheet->setCellValue('D1', 'Unit');
        $sheet->setCellValue('E1', 'Point');
        $sheet->setCellValue('F1', 'Stok');
        $sheet->setCellValue('G1', 'Image');
        $sheet->setCellValue('H1', 'Active');

        $sheet->setCellValue('I1', 'Create By');
        $sheet->setCellValue('J1', 'Update By');
        $sheet->setCellValue('K1', 'Created At');
        $sheet->setCellValue('L1', 'Updated At');
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {
            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->nama);
                $sheet->setCellValue('C' . $x, @$data->deskripsi);
                $sheet->setCellValue('D' . $x, @$data->satuan);
                $sheet->setCellValue('E' . $x, @$data->point);
                $sheet->setCellValue('F' . $x, @$data->stok);
                $sheet->setCellValue('G' . $x, @$data->image);
                $sheet->setCellValue('H' . $x, @$data->aktif);
                $sheet->setCellValue('I' . $x, @$data->created_by);
                $sheet->setCellValue('J' . $x, @$data->updated_by);
                $sheet->setCellValue('K' . $x, @$data->created_at);
                $sheet->setCellValue('L' . $x, @$data->updated_at);
                $x++;
            }
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($file_path);
        $headers = ['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment'];
        if (file_exists($file_path)) {
            $file = file_get_contents($file_path);
            $res = response($file, 200)->withHeaders(['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment;filename="' . $name . '"']);
            register_shutdown_function('unlink', $file_path);
            return $res;
        } else {
            return response()
                ->json(['status' => 500, 'datas' => null, 'errors' => ['id' => 'download file error']])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(500);
        }
    }


    public function detail(Request $request, $produk_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'ProdukController', 'method_read');

        if ($checkPermission) {

            $roleCheck = Produk::with(["community"])->where("id", $produk_id)->first();

            if ($roleCheck) {

                return response()
                    ->json(['status' => 200, 'datas' => $roleCheck, 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } else {

                $message = trans("translate.dataNotFound");
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["id" => [$message]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);

            }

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

    public function store(Request $request)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'ProdukController', 'method_create');

        if ($checkPermission) {
            $validator = Validator::make($request->all(), [
                "nama" => 'required|max:50|unique:produk,nama',
                "point" => 'required|integer',
                "stok" => 'required|integer',
                'image' => 'max:2000|mimes:jpg,jpeg,png,gif'
            ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = new Produk();
            $model->nama = $request->nama;
            $model->deskripsi = $request->deskripsi;
            $model->satuan = $request->satuan;
            $model->point = $request->point;
            $model->stok = $request->stok;
            $model->aktif = $request->aktif;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->community_id = $request->community_id;
            $model->save();

            if ($request->file('image')) {
                $file = @$request->file('image');
                $path = public_path('produk');
                $file_name = $file->getClientOriginalName();
                // $extension = explode('.', $file_name);
                // $name = $model->id . "." . end($extension);
                $name = $model->id."_" . $file_name;
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);
                $model->image = env("APP_URL") . "produk/" . $name;
                $model->save();
            }

            return response()
                ->json(['status' => 200, 'datas' => ["id" => $model->id], 'errors' => null])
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


    public function update(Request $request, $produk_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'ProdukController', 'method_update');

        if ($checkPermission) {

            $rules = [
                "nama" => 'required|max:50|unique:produk,nama,' . $produk_id . ',id',
                "point" => 'required|integer',
                "stok" => 'required|integer',
                'image' => 'max:2000|mimes:jpg,jpeg,png,gif'
            ];

            if (!$request->file('image')) {
                unset($rules['image']);
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = Produk::where("id", $produk_id)->first();

            if ($model) {
                $model->nama = $request->nama;
                $model->deskripsi = $request->deskripsi;
                $model->satuan = $request->satuan;
                $model->point = $request->point;
                $model->stok = $request->stok;
                $model->aktif = $request->aktif;
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->community_id = $request->community_id;
                $model->save();

                if ($request->file('image')) {
                    $file = @$request->file('image');
                    $path = public_path('produk');
                    $file_name = $file->getClientOriginalName();
                    // $file_name = $file->getClientOriginalName();
                    // $extension = explode('.', $file_name);
                    // $name = $model->id . "." . end($extension);
                    $name = $model->id."_" . $file_name;
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $model->image = env("APP_URL") . "produk/" . $name;
                    $model->save();
                }

                $message = trans("translate.successfullyUpdate");
                return response()
                    ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);
            } else {

                $message = trans("translate.dataNotFound");
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["produk_id" => [$message]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);

            }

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


    public function destroy(Request $request, $produk_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'ProdukController', 'method_delete');

        if ($checkPermission) {

            $roleCheck = Produk::where("id", $produk_id)->first();

            if ($roleCheck) {
                try {
                    Produk::where("id", $produk_id)->delete();
                } catch (Exception $e) {
                    $message = $e->getMessage();
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => [$message]]])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);
                }

                $message = trans("translate.successfullyDelete");
                return response()
                    ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } else {

                $message = trans("translate.dataNotFound");
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);

            }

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
