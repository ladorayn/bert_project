<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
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
use Google\Client;
use Google\Service\Drive;

use App\Http\Controllers\AdditionalController as Additional;
use Illuminate\Support\Facades\File;

use App\Models\User;
use App\Models\RedeemProduk;
use App\Models\RedeemProdukBackup;
use App\Models\EventForm;
use App\Models\EventFormBackup;
use App\Models\Community;

use App\Models\Roles;

class UserController extends Controller
{
    protected $additional;
    protected $credential;

    public function __construct()
    {
        $this->additional = new Additional;
        $this->credential = env('credential');
    }

    public function index(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_read');

        if ($checkPermission) {

            $download = $request->download;
            $name = $request->name;
            $email = $request->email;
            $community = $request->community;
            $point = $request->point;
            $username = $request->username;
            $status = $request->status;
            $role_code = $request->role_code;
            $page = $request->page;
            $created_by = $request->created_by;
            $updated_by = $request->updated_by;
            $sort_field = "point";
            $sort_type = "DESC";

            $perPage = $request->limit;
            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = User::with(["role"])
                ->leftJoin("community", "community.id", "=", "users.community_id")
                ->where("status", "active")
                ->orderBy($sort_field, $sort_type);


            if ($role_code) {
                $like = "%{$role_code}%";
                $query->whereHas('role', function ($q) use ($like) {
                    return $q->where('name', 'LIKE', $like);
                });
            }

            if ($status) {
                $query = $query->where('status', $status);
            }

            if ($community) {
                $like = "%{$community}%";
                $query = $query->where('community.community', 'LIKE', $like);
            }

            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('name', 'LIKE', $like);
            }

            if ($point) {
                $like = "%{$point}%";
                $query = $query->where('point', 'LIKE', $like);
            }

            if ($email) {
                $like = "%{$email}%";
                $query = $query->where('email', 'LIKE', $like);
            }

            if ($username) {
                $like = "%{$username}%";
                $query = $query->where('username', 'LIKE', $like);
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
        $sheet->setCellValue('A1', 'User ID');
        $sheet->setCellValue('B1', 'Role Code');
        $sheet->setCellValue('C1', 'Role Description');
        $sheet->setCellValue('D1', 'Name');
        $sheet->setCellValue('E1', 'User Type');
        $sheet->setCellValue('F1', 'Username');
        $sheet->setCellValue('G1', 'Email');
        $sheet->setCellValue('H1', 'Community');
        $sheet->setCellValue('I1', 'Point');
        $sheet->setCellValue('J1', 'Create By');
        $sheet->setCellValue('K1', 'Update By');
        $sheet->setCellValue('L1', 'Created At');
        $sheet->setCellValue('M1', 'Updated At');
        $sheet->getStyle('A1:M1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {

            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->user_id);
                $sheet->setCellValue('B' . $x, @$data->role->name);
                $sheet->setCellValue('C' . $x, @$data->role->description);
                $sheet->setCellValue('D' . $x, @$data->name);
                $sheet->setCellValue('E' . $x, @$data->user_type);
                $sheet->setCellValue('F' . $x, @$data->username);
                $sheet->setCellValue('G' . $x, @$data->email);
                $sheet->setCellValue('H' . $x, @$data->community);
                $sheet->setCellValue('I' . $x, @$data->point);
                $sheet->setCellValue('J' . $x, @$data->created_by);
                $sheet->setCellValue('K' . $x, @$data->updated_by);
                $sheet->setCellValue('L' . $x, $data->created_at);
                $sheet->setCellValue('M' . $x, $data->updated_at);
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
                ->json(['status' => 500, 'datas' => null, 'errors' => ['user_id' => 'download file error']])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(500);
        }


    }


    public function kol(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_read');

        if ($checkPermission) {

            $download = $request->download;
            $name = $request->name;
            $email = $request->email;
            $community = $request->community;
            $point = $request->point;
            $username = $request->username;
            $status = $request->status;
            $role_code = $request->role_code;
            $page = $request->page;
            $created_by = $request->created_by;
            $updated_by = $request->updated_by;
            $sort_field = "point";
            $sort_type = "DESC";

            $perPage = $request->limit;
            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = User::with(["role"])
                ->has('campaign', '>=', 1)
                ->leftJoin("community", "community.id", "=", "users.community_id")
                ->where("status", "active")
                ->orderBy($sort_field, $sort_type);


            if ($role_code) {
                $like = "%{$role_code}%";
                $query->whereHas('role', function ($q) use ($like) {
                    return $q->where('name', 'LIKE', $like);
                });
            }

            if ($status) {
                $query = $query->where('status', $status);
            }

            if ($community) {
                $like = "%{$community}%";
                $query = $query->where('community.community', 'LIKE', $like);
            }

            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('name', 'LIKE', $like);
            }

            if ($point) {
                $like = "%{$point}%";
                $query = $query->where('point', 'LIKE', $like);
            }

            if ($email) {
                $like = "%{$email}%";
                $query = $query->where('email', 'LIKE', $like);
            }

            if ($username) {
                $like = "%{$username}%";
                $query = $query->where('username', 'LIKE', $like);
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

    public function store(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_create');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                'role_id' => 'required|numeric',
                'username' => 'required|without_spaces|max:255|unique:users,username',
                'email' => 'required|without_spaces|max:255|email|unique:users,email',
                'name' => 'required|max:255',
                'community_id' => 'required',
                // 'password' => [
                //     'required',
                //     'string',
                //     'min:10',
                //     'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\da-zA-Z])/s',
                //     // Rule::unique('users')->ignore($user->id),
                // ],
                'status' => 'required|in:active,deactived',
            ]);

            // , [
            //     'password.regex' => 'Password harus terdiri dari minimal 1 huruf besar, 1 huruf kecil, 1 angka, dan 1 karakter khusus.',
            // ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = new User();
            $model->role_id = $request->role_id;
            $model->email = $request->email;
            $model->name = $request->name;
            $model->community_id = $request->community_id;
            // $model->user_type = $request->user_type;
            $model->username = $request->username;
            $model->password = sha1($request->password);
            $model->status = $request->status;
            $model->remember_token = Uuid::uuid1();
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->save();

            return response()
                ->json(['status' => 200, 'datas' => ["user_id" => $model->user_id], 'errors' => null])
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


    public function update(Request $request, $user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_update');

        if ($checkPermission) {

            $rules = [
                // 'role_id' => 'required|numeric',
                // 'username' => 'required|without_spaces|max:255|unique:users,username,' . $user_id . ',user_id',
                // 'email' => 'required|without_spaces|max:255|email|unique:users,email,' . $user_id . ',user_id',
                'name' => 'required|max:255',
                'image' => 'max:2000|mimes:jpg,jpeg,png,gif'
                // 'password' => [
                //     'required',
                //     'string',
                //     'min:10',
                //     'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\da-zA-Z])/s',
                //     // Rule::unique('users')->ignore($user->id),
                // ],
                // 'status' => 'required|in:active,deactived',
            ];
            //  [
            //     'password.regex' => 'Password harus terdiri dari minimal 1 huruf besar, 1 huruf kecil, 1 angka, dan 1 karakter khusus.',
            // ]
            //];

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

            $userCheck = User::where("user_id", $user_id)->first();

            if ($userCheck) {

                if ($request->password <> 'null') {

                    User::where("user_id", $user_id)->update([
                        "role_id" => $request->role_id ? $request->role_id : $userCheck->role_id,
                        "name" => $request->name,
                        "address" => $request->address,
                        "username" => $request->username ? $request->username : $userCheck->username,
                        "email" => $request->email,
                        "wa_group" => $request->wa_group,
                        "community_id" => $request->community_id,
                        "password" => sha1($request->password),
                        "status" => $request->status ? $request->status : $userCheck->status,
                        "updated_by" => $auth->username,
                        "updated_at" => date('Y-m-d H:i:s'),

                        "jenis_kelamin" => $request->jenis_kelamin,
                        "hijab" => $request->hijab,
                        "tanggal_lahir" => $request->tanggal_lahir,
                        "tanggal_lahir_anak_pertama" => $request->tanggal_lahir_anak_pertama,
                        "tanggal_lahir_anak_kedua" => $request->tanggal_lahir_anak_kedua,
                        "tanggal_lahir_anak_ketiga" => $request->tanggal_lahir_anak_ketiga,
                        "tanggal_lahir_anak_keempat" => $request->tanggal_lahir_anak_keempat,
                        "area_domisili" => $request->area_domisili,
                        "provinsi" => $request->provinsi,
                        "kota" => $request->kota,
                        "kecamatan" => $request->kecamatan,
                        "kode_pos" => $request->kode_pos,
                        "alamat" => $request->alamat,
                        "personal" => $request->personal,
                        "skintype" => $request->skintype,
                        "username_instagram" => $request->username_instagram,
                        "profile_instagram" => $request->profile_instagram,
                        "followers_instagram" => $request->followers_instagram,
                        "engagement_rate_instagram" => $request->engagement_rate_instagram,
                        "username_tiktok" => $request->username_tiktok,
                        "profile_tiktok" => $request->profile_tiktok,
                        "followers_tiktok" => $request->followers_tiktok,
                        "engagement_rate_tiktok" => $request->engagement_rate_tiktok,

                        "live_shoping" => $request->live_shoping,
                        "device" => $request->device,
                        "histori_kerjasama" => $request->histori_kerjasama,
                        "gmv" => $request->gmv,
                    ]);

                } else {

                    User::where("user_id", $user_id)->update([
                        "role_id" => $request->role_id ? $request->role_id : $userCheck->role_id,
                        "name" => $request->name,
                        "address" => $request->address,
                        "username" => $request->username ? $request->username : $userCheck->username,
                        "email" => $request->email,
                        "wa_group" => $request->wa_group,
                        "community_id" => $request->community_id,
                        "status" => $request->status ? $request->status : $userCheck->status,
                        "updated_by" => $auth->username,
                        "updated_at" => date('Y-m-d H:i:s'),

                        "jenis_kelamin" => $request->jenis_kelamin,
                        "hijab" => $request->hijab,
                        "tanggal_lahir" => $request->tanggal_lahir,
                        "tanggal_lahir_anak_pertama" => $request->tanggal_lahir_anak_pertama,
                        "tanggal_lahir_anak_kedua" => $request->tanggal_lahir_anak_kedua,
                        "tanggal_lahir_anak_ketiga" => $request->tanggal_lahir_anak_ketiga,
                        "tanggal_lahir_anak_keempat" => $request->tanggal_lahir_anak_keempat,
                        "area_domisili" => $request->area_domisili,
                        "provinsi" => $request->provinsi,
                        "kota" => $request->kota,
                        "kecamatan" => $request->kecamatan,
                        "kode_pos" => $request->kode_pos,
                        "alamat" => $request->alamat,
                        "personal" => $request->personal,
                        "skintype" => $request->skintype,
                        "username_instagram" => $request->username_instagram,
                        "profile_instagram" => $request->profile_instagram,
                        "followers_instagram" => $request->followers_instagram,
                        "engagement_rate_instagram" => $request->engagement_rate_instagram,
                        "username_tiktok" => $request->username_tiktok,
                        "profile_tiktok" => $request->profile_tiktok,
                        "followers_tiktok" => $request->followers_tiktok,
                        "engagement_rate_tiktok" => $request->engagement_rate_tiktok,

                        "live_shoping" => $request->live_shoping,
                        "device" => $request->device,
                        "histori_kerjasama" => $request->histori_kerjasama,
                        "gmv" => $request->gmv,
                    ]);
                }

                if ($request->file('image')) {
                    $file = @$request->file('image');
                    $path = public_path('user');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $userCheck->user_id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);

                    User::where("user_id", $user_id)->update([
                        "image" => env("APP_URL") . "user/" . $name,
                    ]);
                }

                if ($request->file('portofolio')) {
                    $file = @$request->file('portofolio');
                    $path = public_path('portofolio');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $userCheck->user_id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);

                    User::where("user_id", $user_id)->update([
                        "portofolio" => env("APP_URL") . "portofolio/" . $name,
                    ]);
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

    public function resetPoint(Request $request)
    {
        $auth = $request->auth;
        $community = $request->community;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_update');

        if ($checkPermission) {
            $validator = Validator::make($request->all(), [
                'community' => 'required',
            ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }
            $dataCommunity = Community::where('community', '=', $community)->first();
            $community_id = $dataCommunity->id;

            $redeemProduk = RedeemProduk::where('status', "<>", "pending")->where('community_id', $community_id)->get()->toArray();
            $backUpRedeem = array_map(function ($redeemProduk) {
                return [
                    'id' => $redeemProduk['id'],
                    'user_id' => $redeemProduk['user_id'],
                    'username' => $redeemProduk['username'],
                    'produk_id' => $redeemProduk['produk_id'],
                    'produk' => $redeemProduk['produk'],
                    'point' => $redeemProduk['point'],
                    'stok' => $redeemProduk['stok'],
                    'tanggal' => $redeemProduk['tanggal'],
                    'status' => $redeemProduk['status'],
                    'nama_lengkap' => $redeemProduk['nama_lengkap'],
                    'wa' => $redeemProduk['wa'],
                    'alamat_lengkap' => $redeemProduk['alamat_lengkap'],
                    'created_at' => $redeemProduk['created_at'],
                    'updated_at' => $redeemProduk['updated_at'],
                    'created_by' => $redeemProduk['created_by'],
                    'updated_by' => $redeemProduk['updated_by'],
                    'community_id' => $redeemProduk['community_id']
                ];
            }, $redeemProduk);

            $chunkSize = 100; // Ukuran setiap chunk
            $backUpRedeemChunks = array_chunk($backUpRedeem, $chunkSize);

            foreach ($backUpRedeemChunks as $chunk) {
                RedeemProdukBackup::insert($chunk);
            }

            // RedeemProdukBackup::insert($backUpRedeem);


            $eventForm = EventForm::where('status', "<>", "pending")->where('community_id', $community_id)->get()->toArray();
            $backUpEvent = array_map(function ($eventForm) {
                return [
                    'id' => $eventForm['id'],
                    'id_event' => $eventForm['id_event'],
                    'id_user' => $eventForm['id_user'],
                    'date' => $eventForm['date'],
                    'image' => $eventForm['image'],
                    'status' => $eventForm['status'],
                    'point' => $eventForm['point'],
                    'link_upload' => $eventForm['link_upload'],
                    'username' => $eventForm['username'],
                    'created_at' => $eventForm['created_at'],
                    'updated_at' => $eventForm['updated_at'],
                    'created_by' => $eventForm['created_by'],
                    'updated_by' => $eventForm['updated_by'],
                    'community_id' => $eventForm['community_id'],
                    'community_base' => $eventForm['community_base'],
                ];
            }, $eventForm);

            $backUpFormChunks = array_chunk($backUpEvent, $chunkSize);

            foreach ($backUpFormChunks as $chunk) {
                EventFormBackup::insert($chunk);
            }

            // EventFormBackup::insert($backUpEvent);


            User::where('community_id', $community_id)->update([
                "point" => 0,
                "status_redeem" => null,
                "last_redeem" => null,
                "updated_at" => date('Y-m-d H:i:s'),
                "updated_by" => $auth->username,
                "reset_by" => $auth->username,
                "reset_at" => date('Y-m-d')
            ]);

            RedeemProduk::where('status', "<>", "pending")->where('community_id', $community_id)->delete();
            EventForm::where('status', "<>", "pending")->where('community_id', $community_id)->delete();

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

    public function expPoint(Request $request)
    {
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);



        $validator = Validator::make($request->all(), [
            // 'community' => 'required',
        ]);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(422);
        }

        $user = User::select("user_id", "point")->whereIn("community_id", [1, 8, 9])->get();


        // return count($user);
        $twoMonthAgo = Carbon::now()->subMonth(2)->format('Y-m-d');;
 //return $twoMonthAgo;
        foreach ($user as $row) {
            $user_id = $row->user_id;
            $eventPoint = EventForm::where('status', 'valid')
                ->where('date', '>=', $twoMonthAgo)
                ->where('id_user', $user_id)
                ->sum('point');
            if ($row->point > $eventPoint) {
                User::where('user_id', $user_id)->update([
                    "point" => $eventPoint
                ]);
            }
            EventForm::where('status', 'valid')
                ->where('date', '<', $twoMonthAgo)
                ->where('id_user', $user_id)
                ->update([
                    'status' => 'expired',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        }

        return "sukses";

    }



    public function destroy(Request $request, $user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_delete');

        if ($checkPermission) {


            $userCheck = User::where("user_id", $user_id)->first();

            if ($userCheck) {
                User::where("user_id", $user_id)->delete();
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


    public function detail(Request $request, $user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_update');

        if ($checkPermission) {
            $userCheck = User::with(["role", "community"])->where("user_id", $user_id)->first();
            if ($userCheck) {
                return response()
                    ->json(['status' => 200, 'datas' => $userCheck, 'errors' => null])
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

    public function detailUser(Request $request, $user_id)
    {
        $userCheck = User::with(["role", "community"])->where("user_id", $user_id)->first();
        if ($userCheck) {
            return response()
                ->json(['status' => 200, 'datas' => $userCheck, 'errors' => null])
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

    }

    public function checkReg(Request $request, $user_id)
    {
        $auth = $request->auth;

        if ($auth) {
            $userCheck = User::where("user_id", $user_id)->first();
            if ($userCheck->hijab && $userCheck->personal && $userCheck->skintype && $userCheck->jenis_kelamin) {
                return response()
                    ->json(['status' => 200, 'datas' => 'ok', 'errors' => null])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(200);

            } else {

                return response()
                    ->json(['status' => 200, 'datas' => 'not_completed', 'errors' => null])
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


    public function changePassword(Request $request)
    {
        $auth = $request->auth;

        $validator = Validator::make($request->all(), [
            'password' => [
                'required',
                'string',
                'min:10',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\da-zA-Z])/s',
                // Rule::unique('users')->ignore($user->id),
            ]
        ], [
            'password.regex' => 'Password harus terdiri dari minimal 1 huruf besar, 1 huruf kecil, 1 angka, dan 1 karakter khusus.',
        ]);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(422);
        }

        User::where("user_id", $auth->user_id)->update([
            "password" => sha1($request->password),
            "updated_at" => date("Y-m-d H:i:s")
        ]);

        $message = trans("translate.successfullyUpdate");
        return response()
            ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);

    }

    public function downloadTemplate(Request $request)
    {
        $auth = $request->auth;


        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_custom1');

        if ($checkPermission) {


            $file_name = "user_template.xlsx";
            $file_path = storage_path('template') . '/' . $file_name;

            $file = file_get_contents($file_path);
            $res = response($file, 200)->withHeaders(['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment;filename="' . $file_name . '"']);
            return $res;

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

    public function upload(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_upload');

        if ($checkPermission) {


            $validator = Validator::make($request->all(), [
                'file' => 'required|mimes:xlsx',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $document = $request->file('file');
            $inputFileType = IOFactory::identify($document);
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
            $spreadsheet = $reader->load($document);
            $datas = $spreadsheet->getActiveSheet()->toArray();

            $massData = [];

            for ($x = 1; $x < count($datas); $x++) {

                $massData[] = [
                    "role_id" => Roles::where('name', '=', $datas[$x][1])->first()->role_id,
                    "name" => $datas[$x][2],
                    "email" => $datas[$x][3],
                    "username" => $datas[$x][4],
                    "password" => sha1($datas[$x][5]),
                    "remember_token" => Uuid::uuid1(),
                    "status" => 'active',
                    "created_by" => $auth->username,
                    "updated_by" => $auth->username,
                    "created_at" => date('Y-m-d H:i:s'),
                    "updated_at" => date('Y-m-d H:i:s'),
                ];

            }

            $validator = Validator::make($massData, [
                '*.role_id' => 'required|numeric',
                '*.username' => 'required|without_spaces|max:255|unique:users,username',
                '*.email' => 'required|without_spaces|max:255|email|unique:users,email',
                '*.name' => 'required|max:255',
                '*.password' => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $chuck = array_chunk($massData, 500);
            for ($x = 0; $x < count($chuck); $x++) {
                User::insert($chuck[$x]);
                usleep(1000);
            }


            $message = trans("translate.successfullyAdd");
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


    public function updateStatus(Request $request, $user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_update');

        if ($checkPermission) {


            $validator = Validator::make($request->all(), [
                'status' => 'required|in:active,deactived',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $roleCheck = User::where("user_id", $user_id)->first();

            if ($roleCheck) {

                User::where("user_id", $user_id)->update([
                    "status" => $request->status,
                    "updated_by" => $auth->username,
                    "updated_at" => date('Y-m-d H:i:s')
                ]);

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


    public function getToken(Request $request)
    {
        $client = new Client();
        $client->setApplicationName('Google Drive API PHP Quickstart');
        $client->setScopes('https://www.googleapis.com/auth/drive.metadata.readonly');
        $client->setAuthConfig(storage_path($this->credential));
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        // Load previously authorized token from a file, if it exists.
        // The file token.json stores the user's access and refresh tokens, and is
        // created automatically when the authorization flow completes for the first
        // time.
        $tokenPath = storage_path('ssh') . '/token.json';
        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);
        }

        // If there is no previous token or it's expired.
        try {


            if ($client->isAccessTokenExpired()) {
                // Refresh the token if possible, else fetch a new one.
                if ($client->getRefreshToken()) {
                    $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                } else {
                    // Request authorization from the user.
                    $authUrl = $client->createAuthUrl();
                    printf("Open the following link in your browser:\n%s\n", $authUrl);
                    print 'Enter verification code: ';
                    $authCode = trim(fgets(STDIN));

                    // Exchange authorization code for an access token.
                    $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
                    $client->setAccessToken($accessToken);

                    // Check to see if there was an error.
                    if (array_key_exists('error', $accessToken)) {
                        throw new \Exception(join(', ', $accessToken));
                    }
                }
                // Save the token to a file.
                if (!file_exists(dirname($tokenPath))) {
                    mkdir(dirname($tokenPath), 0700, true);
                }
                file_put_contents($tokenPath, json_encode($client->getAccessToken()));
            }
        } catch (\Exception $e) {
            // TODO(developer) - handle error appropriately
            echo 'Some error occured: ' . $e->getMessage();
        }
        return $client;



        // $client = new Client();
        // $client->setApplicationName('Google Drive API PHP Quickstart');
        // $client->setScopes([Drive::DRIVE_METADATA_READONLY]);
        // $client->setAuthConfig(storage_path($this->credential));
        // $client->setAccessType('offline');

        // $tokenPath = storage_path('ssh').'/token.json';
        // if (file_exists($tokenPath)) {
        //     $accessToken = json_decode(file_get_contents($tokenPath), true);
        //     $client->setAccessToken($accessToken);
        // }

        // if ($client->isAccessTokenExpired()) {
        //     if ($client->getRefreshToken()) {
        //         $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
        //     } else {
        //         $authUrl = $client->createAuthUrl();
        //         printf("Open the following link in your browser:\n%s\n", $authUrl);
        //         print 'Enter verification code: ';
        //         $authCode = trim(fgets(STDIN));
        //         $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
        //         $client->setAccessToken($accessToken);

        //         if (array_key_exists('error', $accessToken)) {
        //             throw new \Exception(join(', ', $accessToken));
        //         }
        //     }
        //     if (!file_exists(dirname($tokenPath))) {
        //         mkdir(dirname($tokenPath), 0700, true);
        //     }
        //     file_put_contents($tokenPath, json_encode($client->getAccessToken()));
        // }
    }


    public function indexApi(Request $request)
    {
        $download = $request->download;
        $name = $request->name;
        $email = $request->email;
        $community = $request->community;
        $point = $request->point;
        $username = $request->username;

        $username_tiktok = $request->username_tiktok;
        $username_instagram = $request->username_instagram;
        $email = $request->email;
        $phone = $request->phone;
        $status = $request->status;
        $role_code = $request->role_code;
        $page = $request->page;
        $created_by = $request->created_by;
        $updated_by = $request->updated_by;
        $sort_field = "point";
        $sort_type = "DESC";

        $perPage = $request->limit;
        if (!$perPage) {
            $perPage = 10;
        }

        if ($request->sort_type && $request->sort_type != 'none') {
            $sort_field = $request->sort_field;
            $sort_type = $request->sort_type;
        }

        $query = User::with(["role"])
            ->leftJoin("community", "community.id", "=", "users.community_id")
            ->where("status", "active")
            ->orderBy($sort_field, $sort_type);

        if ($role_code) {
            $like = "%{$role_code}%";
            $query->whereHas('role', function ($q) use ($like) {
                return $q->where('name', 'LIKE', $like);
            });
        }

        if ($status) {
            $query = $query->where('status', $status);
        }

        if ($community) {
            $like = "%{$community}%";
            $query = $query->where('community.community', 'LIKE', $like);
        }

        if ($username_tiktok) {
            $like = "%{$username_tiktok}%";
            $query = $query->where('username_tiktok', 'LIKE', $like);
        }

        if ($username_instagram) {
            $like = "%{$username_instagram}%";
            $query = $query->where('username_instagram', 'LIKE', $like);
        }

        if ($email) {
            $like = "%{$email}%";
            $query = $query->where('email', 'LIKE', $like);
        }

        if ($community) {
            $like = "%{$community}%";
            $query = $query->where('phone', 'LIKE', $like);
        }

        if ($name) {
            $like = "%{$name}%";
            $query = $query->where('name', 'LIKE', $like);
        }

        if ($point) {
            $like = "%{$point}%";
            $query = $query->where('point', 'LIKE', $like);
        }

        if ($email) {
            $like = "%{$email}%";
            $query = $query->where('email', 'LIKE', $like);
        }

        if ($username) {
            $like = "%{$username}%";
            $query = $query->where('username', 'LIKE', $like);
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

        $response = $query->get();

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);

    }

    // New section-specific update methods
    public function updateProfile(Request $request, $user_id)
    {
        $auth = $request->auth;

        $rules = [
            'name' => 'required|max:255',
            'image' => 'max:2000|mimes:jpg,jpeg,png,gif'
        ];

        if (!$request->file('image')) {
            unset($rules['image']);
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }

        $userCheck = User::where("user_id", $user_id)->first();

        if ($userCheck) {
            User::where("user_id", $user_id)->update([
                "name" => $request->name,
                "updated_by" => $auth->username,
                "updated_at" => date('Y-m-d H:i:s'),
            ]);

            if ($request->file('image')) {
                $file = $request->file('image');
                $path = public_path('user');
                $file_name = $file->getClientOriginalName();
                $extension = explode('.', $file_name);
                $name = $userCheck->user_id . "." . end($extension);
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);

                User::where("user_id", $user_id)->update([
                    "image" => env("APP_URL") . "user/" . $name,
                ]);
            }

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.dataNotFound");
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }
    }

    public function updateBasicInfo(Request $request, $user_id)
    {
        $auth = $request->auth;

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'phone' => 'required|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Wanita',
            'area_domisili' => 'nullable|in:Jabodetabek,Luar Jabodetabek',
            'personal' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }

        $userCheck = User::where("user_id", $user_id)->first();

        if ($userCheck) {
            User::where("user_id", $user_id)->update([
                "name" => $request->name,
                "phone" => $request->phone,
                "address" => $request->address,
                "tanggal_lahir" => $request->tanggal_lahir,
                "jenis_kelamin" => $request->jenis_kelamin,
                "area_domisili" => $request->area_domisili,
                "provinsi" => $request->provinsi,
                "kota" => $request->kota,
                "kecamatan" => $request->kecamatan,
                "kode_pos" => $request->kode_pos,
                "community_id" => $request->community_id,
                "personal" => $request->personal,
                "updated_by" => $auth->username,
                "updated_at" => date('Y-m-d H:i:s'),
            ]);

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.dataNotFound");
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }
    }

    public function updatePrivacy(Request $request, $user_id)
    {
        $auth = $request->auth;

        $rules = [
            'email' => 'required|email|max:255|unique:users,email,' . $user_id . ',user_id',
        ];

        if ($request->password) {
            $rules['password'] = [
                'required',
                'string',
                'min:8',
                'confirmed'
            ];
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }

        $userCheck = User::where("user_id", $user_id)->first();

        if ($userCheck) {
            $updateData = [
                "email" => $request->email,
                "updated_by" => $auth->username,
                "updated_at" => date('Y-m-d H:i:s'),
            ];

            if ($request->password) {
                $updateData["password"] = sha1($request->password);
            }

            User::where("user_id", $user_id)->update($updateData);

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.dataNotFound");
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }
    }

    public function updateAdditionalInfo(Request $request, $user_id)
    {
        $auth = $request->auth;

        $validator = Validator::make($request->all(), [
            'skintype' => 'nullable|in:Normal Skin,Dry Skin,Oily Skin,Combination Skin,Acne Prone Skin,Sensitive Skin',
            'hijab' => 'nullable|in:Ya,Tidak',
            'tanggal_lahir_anak_pertama' => 'nullable|date',
            'tanggal_lahir_anak_kedua' => 'nullable|date',
            'tanggal_lahir_anak_ketiga' => 'nullable|date',
            'tanggal_lahir_anak_keempat' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }

        $userCheck = User::where("user_id", $user_id)->first();

        if ($userCheck) {
            User::where("user_id", $user_id)->update([
                "wa_group" => $request->wa_group,
                "skintype" => $request->skintype,
                "hijab" => $request->hijab,
                "tanggal_lahir_anak_pertama" => $request->tanggal_lahir_anak_pertama,
                "tanggal_lahir_anak_kedua" => $request->tanggal_lahir_anak_kedua,
                "tanggal_lahir_anak_ketiga" => $request->tanggal_lahir_anak_ketiga,
                "tanggal_lahir_anak_keempat" => $request->tanggal_lahir_anak_keempat,
                "updated_by" => $auth->username,
                "updated_at" => date('Y-m-d H:i:s'),
            ]);

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.dataNotFound");
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }
    }

    public function updateSocialMedia(Request $request, $user_id)
    {
        $auth = $request->auth;

        $validator = Validator::make($request->all(), [
            'username_instagram' => 'nullable|max:255',
            'profile_instagram' => 'nullable|url|max:255',
            'followers_instagram' => 'nullable|numeric|min:0',
            'engagement_rate_instagram' => 'nullable|numeric|min:0|max:100',
            'username_tiktok' => 'nullable|max:255',
            'profile_tiktok' => 'nullable|url|max:255',
            'followers_tiktok' => 'nullable|numeric|min:0',
            'engagement_rate_tiktok' => 'nullable|numeric|min:0|max:100',
            'device' => 'nullable|max:255',
            'portofolio' => 'nullable|mimes:mp4,avi,mov,wmv|max:10000', // 10MB max for video
        ]);

        if ($validator->fails()) {
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }

        $userCheck = User::where("user_id", $user_id)->first();

        if ($userCheck) {
            User::where("user_id", $user_id)->update([
                "username_instagram" => $request->username_instagram,
                "profile_instagram" => $request->profile_instagram,
                "followers_instagram" => $request->followers_instagram,
                "engagement_rate_instagram" => $request->engagement_rate_instagram,
                "username_tiktok" => $request->username_tiktok,
                "profile_tiktok" => $request->profile_tiktok,
                "followers_tiktok" => $request->followers_tiktok,
                "engagement_rate_tiktok" => $request->engagement_rate_tiktok,
                "device" => $request->device,
                "updated_by" => $auth->username,
                "updated_at" => date('Y-m-d H:i:s'),
            ]);

            if ($request->file('portofolio')) {
                $file = $request->file('portofolio');
                $path = public_path('portofolio');
                $file_name = $file->getClientOriginalName();
                $extension = explode('.', $file_name);
                $name = $userCheck->user_id . "." . end($extension);
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);

                User::where("user_id", $user_id)->update([
                    "portofolio" => env("APP_URL") . "portofolio/" . $name,
                ]);
            }

            $message = trans("translate.successfullyUpdate");
            return response()
                ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(200);
        } else {
            $message = trans("translate.dataNotFound");
            return response()
                ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
                ->withHeaders(['Content-Type' => 'application/json'])
                ->setStatusCode(422);
        }
    }

}
