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

use App\Models\RedeemProduk;
use App\Models\Produk;
use App\Models\User;
use App\Models\Setting;
use Closure;
use DB;
use Exception;

class RedeemProdukController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $auth = $request->auth;
        $communityUser = $auth->community_id;
        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_read');
        if ($checkPermission) {
            $download = $request->download;
            $username = $request->username;
            $produk = $request->produk;
            $tanggal = $request->tanggal;
            $point = $request->point;
            $status = $request->status;
            $nama_lengkap = $request->nama_lengkap;
            $wa = $request->wa;
            $community = $request->community;
            $alamat_lengkap = $request->alamat_lengkap;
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

            $query = RedeemProduk::select("redeem_produk.*", "community.community")
                ->leftJoin("community", "community.id", "=", "redeem_produk.community_id")
                ->where("redeem_produk.status", "pending")
                ->orderBy($sort_field, $sort_type);

            if ($username) {
                $like = "%{$username}%";
                $query = $query->where('username', 'LIKE', $like);
            }

            if($communityUser == 12){
                $query = $query->where('community.id', 12);
            }else if ($community) {
                $like = "%{$community}%";
                $query = $query->where('community.community', 'LIKE', $like);
            }



            if ($produk) {
                $like = "%{$produk}%";
                $query = $query->where('produk', 'LIKE', $like);
            }

            if ($tanggal) {
                $like = "%{$tanggal}%";
                $query = $query->where('tanggal', 'LIKE', $like);
            }

            if ($status) {
                $like = "{$status}%";
                $query = $query->where('status', 'LIKE', $like);
            }

            if ($point) {
                $like = "%{$point}%";
                $query = $query->where('point', 'LIKE', $like);
            }

            if ($nama_lengkap) {
                $like = "%{$nama_lengkap}%";
                $query = $query->where('nama_lengkap', 'LIKE', $like);
            }

            if ($alamat_lengkap) {
                $like = "%{$alamat_lengkap}%";
                $query = $query->where('alamat_lengkap', 'LIKE', $like);
            }

            if ($wa) {
                $like = "%{$wa}%";
                $query = $query->where('wa', 'LIKE', $like);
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
        $sheet->setCellValue('B1', 'Username');
        $sheet->setCellValue('C1', 'Produk');
        $sheet->setCellValue('D1', 'Point');
        $sheet->setCellValue('E1', 'Tanggal');
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Nama Lengkap');
        $sheet->setCellValue('H1', 'No WA');
        $sheet->setCellValue('I1', 'Alamat Lengkap');
        $sheet->setCellValue('J1', 'Kota');
        $sheet->setCellValue('K1', 'Kecamatan');
        $sheet->setCellValue('L1', 'Kode Pos');
        $sheet->setCellValue('M1', 'Community');
        $sheet->setCellValue('N1', 'Create By');
        $sheet->setCellValue('O1', 'Update By');
        $sheet->setCellValue('P1', 'Created At');
        $sheet->setCellValue('Q1', 'Updated At');
        $sheet->setCellValue('R1', 'Provinsi');
        $sheet->setCellValue('S1', 'Kelurahan');
        $sheet->getStyle('A1:S1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {
            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->username);
                $sheet->setCellValue('C' . $x, @$data->relproduk->nama);
                $sheet->setCellValue('D' . $x, @$data->point);
                $sheet->setCellValue('E' . $x, @$data->tanggal);
                $sheet->setCellValue('F' . $x, @$data->status);
                $sheet->setCellValue('G' . $x, @$data->nama_lengkap);
                $sheet->setCellValue('H' . $x, @$data->wa);
                $sheet->setCellValue('I' . $x, @$data->alamat_lengkap);
                $sheet->setCellValue('J' . $x, @$data->kota);
                $sheet->setCellValue('K' . $x, @$data->kecamatan);
                $sheet->setCellValue('L' . $x, @$data->kode_pos);
                $sheet->setCellValue('M' . $x, @$data->community);
                $sheet->setCellValue('N' . $x, @$data->created_by);
                $sheet->setCellValue('O' . $x, @$data->updated_by);
                $sheet->setCellValue('P' . $x, @$data->created_at);
                $sheet->setCellValue('Q' . $x, @$data->updated_at);
                $sheet->setCellValue('R' . $x, @$data->provinsi);
                $sheet->setCellValue('S' . $x, @$data->kelurahan);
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


    public function detail(Request $request, $redeem_produk_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_read');

        if ($checkPermission) {

            $roleCheck = RedeemProduk::where("id", $redeem_produk_id)->first();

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

    public function select(Request $request)
    {
        $auth = $request->auth;

        $sort_field = "id";
        $sort_type = "DESC";

        $query = RedeemProduk::with(["user"])->where("user_id", $auth->user_id)->orderBy($sort_field, $sort_type);

        $response = $query->get();

        if (count($response) == 0) {
            $response = null;
        }

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }

    public function store(Request $request)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_create');

        if ($checkPermission) {
            $validator = Validator::make($request->all(), [
                // "username"=> 'required|max:50',
                // "user_id"=> 'required|integer',
                "produk_id" => 'required|integer',
                "produk" => 'required|max:50',
                "point" => 'required|integer',
                // "stok"=> 'required|integer',
                // "tanggal"=> 'required|date',
                // "status"=> 'required|max',

                "nama_lengkap" => 'required|max:70',
                "wa" => 'required|max:14',
                "alamat_lengkap" => 'required|max:2000',
            ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }


            $user = User::where("user_id", $auth->user_id)->first();
            if ($request->point > $user->point) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Point anda tidak cukup"]]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            } else {
                if ($user->status_redeem == "process") {
                    return response()
                        ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf, redeem sebelumnya masih dalam proses"]]])
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->setStatusCode(422);

                } else {
                    if ($user->status_redeem == "first") {
                        $tanggalAwal = new \DateTime($user->last_redeem_date);
                        $delay_redeem = 1; // Setting::first()->delay_redeem;
                        $tanggalAkhir = $tanggalAwal->modify("+$delay_redeem days");
                        $tanggalAkhirFormat = $tanggalAkhir->format('Y-m-d');
                        $today = date('Y-m-d');
                        if ($today < $tanggalAkhirFormat) {
                            return response()
                                ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf, anda baru dapat redeem kembali pada tanggal $tanggalAkhirFormat"]]])
                                ->withHeaders([
                                    'Content-Type' => 'application/json',
                                ])
                                ->setStatusCode(422);
                        } else {
                            $produk = Produk::where("id", $request->produk_id)->first();
                            if ($produk->stok == 0) {
                                return response()
                                    ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf stok produk kosong"]]])
                                    ->withHeaders([
                                        'Content-Type' => 'application/json',
                                    ])
                                    ->setStatusCode(422);
                            } else {
                                $produk->stok = $produk->stok - 1;
                                $produk->save();
                            }

                            $user->point = $user->point - $request->point;
                            $user->last_redeem_date = date('Y-m-d');
                            $user->status_redeem = "process";
                            $user->save();

                        }

                        // if ($request->point > (0.5 * $user->last_redeem)) {
                        //     return response()
                        //         ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Redeem yang dapat Anda lakukan hanya ".(0.5 * $user->last_redeem)." Poin"]]])
                        //         ->withHeaders([
                        //             'Content-Type' => 'application/json',
                        //         ])
                        //         ->setStatusCode(422);
                        // }else{
                        //     $produk = Produk::where("id", $request->produk_id)->first();
                        //     if ($produk->stok == 0) {
                        //         return response()
                        //             ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf stok produk kosong"]]])
                        //             ->withHeaders([
                        //                 'Content-Type' => 'application/json',
                        //             ])
                        //             ->setStatusCode(422);
                        //     } else {
                        //         $produk->stok = $produk->stok - 1;
                        //         $produk->save();
                        //     }

                        //     $user->point = $user->point - $request->point;
                        //     $user->status_redeem = "process";
                        //     $user->save();
                        // }


                        // } else if ($user->status_redeem == "second") {
                        //     return response()
                        //         ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf, anda telah mencapai batas maksimal Redeem"]]])
                        //         ->withHeaders([
                        //             'Content-Type' => 'application/json',
                        //         ])
                        //         ->setStatusCode(422);

                    } else {
                        if ($user->last_redeem_date) {
                            $tanggalAwal = new \DateTime($user->last_redeem_date);
                            $delay_redeem = 5; // Setting::first()->delay_redeem;
                            $tanggalAkhir = $tanggalAwal->modify("+$delay_redeem days");
                            $tanggalAkhirFormat = $tanggalAkhir->format('Y-m-d');
                            $today = date('Y-m-d');
                            if ($today < $tanggalAkhirFormat) {
                                return response()
                                    ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf, anda baru dapat redeem kembali pada tanggal $tanggalAkhirFormat"]]])
                                    ->withHeaders([
                                        'Content-Type' => 'application/json',
                                    ])
                                    ->setStatusCode(422);
                            } else {
                                $produk = Produk::where("id", $request->produk_id)->first();
                                if ($produk->stok == 0) {
                                    return response()
                                        ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf stok produk kosong"]]])
                                        ->withHeaders([
                                            'Content-Type' => 'application/json',
                                        ])
                                        ->setStatusCode(422);
                                } else {
                                    $produk->stok = $produk->stok - 1;
                                    $produk->save();
                                }

                                $user->point = $user->point - $request->point;
                                $user->status_redeem = "process";
                                $user->last_redeem_date = date('Y-m-d');
                                $user->save();

                            }


                        } else {
                            $produk = Produk::where("id", $request->produk_id)->first();
                            if ($produk->stok == 0) {
                                return response()
                                    ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => ["Maaf stok produk kosong"]]])
                                    ->withHeaders([
                                        'Content-Type' => 'application/json',
                                    ])
                                    ->setStatusCode(422);
                            } else {
                                $produk->stok = $produk->stok - 1;
                                $produk->save();
                            }

                            $user->point = $user->point - $request->point;
                            $user->status_redeem = "process";
                            $user->last_redeem_date = date('Y-m-d');
                            $user->save();
                        }

                    }

                }

            }




            $model = new RedeemProduk();
            $model->username = $auth->username;
            $model->user_id = $auth->user_id;
            $model->community_id = $auth->community_id;
            $model->produk_id = $request->produk_id;
            $model->produk = $request->produk;
            $model->stok = 1;
            $model->point = $request->point;
            $model->tanggal = date('Y-m-d');
            $model->status = "pending";
            $model->nama_lengkap = $request->nama_lengkap;
            $model->wa = $request->wa;
            $model->alamat_lengkap = $request->alamat_lengkap;
            $model->kota = $request->kota;
            $model->kecamatan = $request->kecamatan;
            $model->kode_pos = $request->kode_pos;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->provinsi = $request->provinsi;
            $model->kelurahan = $request->kelurahan;
            $model->save();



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
    public function update(Request $request, $redeem_produk_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                "status" => 'required|in:valid,invalid',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = RedeemProduk::where("id", $redeem_produk_id)->first();

            if ($model) {
                $model->status = $request->status;
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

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
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["redeem_produk_id" => [$message]]])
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

    public function approve(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_update');

        if ($checkPermission) {
            $ids = $request->ids;

            // $validator = Validator::make($request->all(), [
            //      "ids" => "required|array"
            // ]);


            // if ($validator->fails()) {
            //     return response()
            //         ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
            //         ->withHeaders([
            //             'Content-Type' => 'application/json',
            //         ])
            //         ->setStatusCode(422);
            // }

            for ($x = 0; $x < count($ids); $x++) {
                $model = RedeemProduk::where("id", $ids[$x])->first();
                $model->status = "valid";
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                $user = User::where('user_id', $model->user_id)->first();
                $user->status_redeem = $user->last_redeem == null ? "first" : "second";
                $user->last_redeem = $model->point;
                $user->save();
            }

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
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
    public function reject(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_update');

        if ($checkPermission) {
            $ids = $request->ids;

            // $validator = Validator::make($request->all(), [
            //     "ids" => "required|array"
            // ]);


            // if ($validator->fails()) {
            //     return response()
            //         ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
            //         ->withHeaders([
            //             'Content-Type' => 'application/json',
            //         ])
            //         ->setStatusCode(422);
            // }

            for ($x = 0; $x < count($ids); $x++) {
                $model = RedeemProduk::where("id", $ids[$x])->first();
                $model->status = "invalid";
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                $user = User::where('user_id', $model->user_id)->first();
                $user->status_redeem = "rejected";
                $user->point = $user->point + $model->point;
                $user->save();

                $produk = Produk::where('id', $model->produk_id)->first();
                $produk->stok = $produk->stok + 1;
                $produk->save();

            }

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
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
    public function destroy(Request $request, $redeem_produk_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'RedeemProdukController', 'method_delete');

        if ($checkPermission) {

            $roleCheck = RedeemProduk::where("id", $redeem_produk_id)->first();

            if ($roleCheck) {
                try {
                    RedeemProduk::where("id", $redeem_produk_id)->delete();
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
