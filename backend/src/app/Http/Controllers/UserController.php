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

use App\Http\Controllers\AdditionalController as Additional;
use Illuminate\Support\Facades\File;

use App\Models\User;
use App\Models\RedeemProduk;
use App\Models\RedeemProdukBackup;
use App\Models\EventForm;
use App\Models\EventFormBackup;

use App\Models\Roles;

class UserController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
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
                ->where("status","active")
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
                        "updated_at" => date('Y-m-d H:i:s')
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
                        "updated_at" => date('Y-m-d H:i:s')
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

        $checkPermission = $this->additional->checkPermission($request, 'UserController', 'method_update');

        if ($checkPermission) {

            $redeemProduk = RedeemProduk::where('status',"<>","pending")->get()->toArray();
            $backUpRedeem = array_map(function ($redeemProduk) {
                return [
                    'id' => null,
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

            RedeemProdukBackup::insert($backUpRedeem);
            RedeemProduk::where('status',"<>","pending")->delete();

            $eventForm = EventForm::where('status',"<>","pending")->get()->toArray();
            $backUpEvent = array_map(function ($eventForm) {
                return [
                    'id' => null,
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

            EventFormBackup::insert($backUpEvent);
            EventForm::where('status',"<>","pending")->delete();

            User::query()->update([
                "point" => 0,
                "status_redeem"=>null,
                "last_redeem"=>null,
                "updated_at"=>date('Y-m-d H:i:s'),
                "updated_by"=> $auth->username,
                "reset_by"=>$auth->username,
                "reset_at"=>date('Y-m-d')
            ]);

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
            $userCheck = User::with(["role","community"])->where("user_id", $user_id)->first();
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
            ]], [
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

}
