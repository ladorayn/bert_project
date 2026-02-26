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
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

use Illuminate\Support\Facades\File;

use App\Http\Controllers\AdditionalController as Additional;

use App\Models\CampaignUser;
use App\Models\Campaign;
use App\Models\CampaignAnswer;
use App\Models\External\GoogleDrive;
use Closure;
use DB;
use Exception;

class CampaignUserController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_read');
        if ($checkPermission) {
            $download = $request->download;
            $campaign_id = $request->campaign_id;
            $status_source = $request->status_source;

            // --- Standard Request Inputs ---
            $name = $request->name;
            $status = $request->status;
            $reg = $request->reg;
            $community = $request->community;
            $phone = $request->phone;
            $jenis_kelamin = $request->jenis_kelamin;
            $hijab = $request->hijab;
            $tanggal_lahir = $request->tanggal_lahir;
            $tanggal_lahir_anak_pertama = $request->tanggal_lahir_anak_pertama;
            $area_domisili = $request->area_domisili;
            $provinsi = $request->provinsi;
            $kota = $request->kota;
            $alamat = $request->alamat;
            $personal = $request->personal;
            $skintype = $request->skintype;
            $username_instagram = $request->username_instagram;
            $profile_instagram = $request->profile_instagram;
            $username_tiktok = $request->username_tiktok;
            $profile_tiktok = $request->profile_tiktok;
            $followers_instagram = $request->followers_instagram;
            $engagement_rate_instagram = $request->engagement_rate_instagram;
            $followers_tiktok = $request->followers_tiktok;
            $engagement_rate_tiktok = $request->engagement_rate_tiktok;
            $live_shoping = $request->live_shoping;
            $device = $request->device;
            $histori_kerjasama = $request->histori_kerjasama;
            $gmv = $request->gmv;
            $created_by = $request->created_by;
            $updated_by = $request->updated_by;

            $sort_field = "campaign_user.campaign_id";
            $sort_type = "DESC";
            $perPage = $request->limit ?? 100;

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            // --- 1. Base Query with Standard Joins ---
            $query = CampaignUser::leftJoin('users', 'users.user_id', '=', 'campaign_user.user_id')
                ->leftJoin('campaign', 'campaign.campaign_id', '=', 'campaign_user.campaign_id')
                ->leftJoin('community', 'community.id', '=', 'users.community_id')
                ->orderBy($sort_field, $sort_type);

            // --- 2. Existing Filters (Preserved) ---
            if ($live_shoping) $query->where('users.live_shoping', '=', $live_shoping);
            if ($device) $query->where('users.device', 'LIKE', "%{$device}%");
            if ($histori_kerjasama) $query->where('users.histori_kerjasama', 'LIKE', "%{$histori_kerjasama}%");
            if ($gmv) $query->where('users.gmv', 'LIKE', "%{$gmv}%");
            if ($name) $query->where('users.name', 'LIKE', "%{$name}%");
            if ($status) $query->where('campaign_user.status', 'LIKE', "%{$status}%");
            if ($reg) $query->where('campaign_user.reg', 'LIKE', "%{$reg}%");
            if ($community) $query->where('community.community', 'LIKE', "%{$community}%");
            if ($phone) $query->where('users.phone', 'LIKE', "%{$phone}%");
            if ($jenis_kelamin) $query->where('users.jenis_kelamin', 'LIKE', "%{$jenis_kelamin}%");
            if ($hijab) $query->where('users.hijab', '=', $hijab);
            if ($tanggal_lahir) $query->where('users.tanggal_lahir', 'LIKE', "%{$tanggal_lahir}%");
            if ($tanggal_lahir_anak_pertama) $query->where('users.tanggal_lahir_anak_pertama', 'LIKE', "%{$tanggal_lahir_anak_pertama}%");
            if ($area_domisili) $query->where('users.area_domisili', '=', $area_domisili);
            if ($provinsi) $query->where('users.provinsi', 'LIKE', "%{$provinsi}%");
            if ($kota) $query->where('users.kota', 'LIKE', "%{$kota}%");
            if ($alamat) $query->where('users.alamat', 'LIKE', "%{$alamat}%");
            if ($personal) $query->where('users.personal', 'LIKE', "%{$personal}%");
            if ($skintype) $query->where('users.skintype', 'LIKE', "%{$skintype}%");
            if ($username_instagram) $query->where('users.username_instagram', 'LIKE', "%{$username_instagram}%");
            if ($profile_instagram) $query->where('users.profile_instagram', 'LIKE', "%{$profile_instagram}%");
            if ($username_tiktok) $query->where('users.username_tiktok', 'LIKE', "%{$username_tiktok}%");
            if ($profile_tiktok) $query->where('users.profile_tiktok', 'LIKE', "%{$profile_tiktok}%");

            if ($followers_instagram) {
                $check = explode(" ", urldecode($followers_instagram));
                $ranges = [
                    "No" => [0, 999], "Nano" => [1000, 10000], "Micro" => [10001, 50000],
                    "Mid-Tier" => [50001, 500000], "Macro" => [500001, 1000000], "Mega" => [1000001, 10000000]
                ];
                if (isset($ranges[$check[0]])) {
                    $query->whereBetween('users.followers_instagram', $ranges[$check[0]]);
                }
            }
            if ($engagement_rate_instagram) $query->where('users.engagement_rate_instagram', '=', $engagement_rate_instagram);
            
            if ($followers_tiktok) {
                $check = explode(" ", urldecode($followers_tiktok));
                $ranges = [
                    "No" => [0, 999], "Nano" => [1000, 10000], "Micro" => [10001, 50000],
                    "Mid-Tier" => [50001, 500000], "Macro" => [500001, 1000000], "Mega" => [1000001, 10000000]
                ];
                if (isset($ranges[$check[0]])) {
                    $query->whereBetween('users.followers_tiktok', $ranges[$check[0]]);
                }
            }
            if ($engagement_rate_tiktok) $query->where('users.engagement_rate_tiktok', '=', $engagement_rate_tiktok);

            if ($status_source) {
                $statusMap = [
                    'new' => ['NEW', 'PENDING', 'REJECTED'],
                    'approved' => ['APPROVED'],
                    'draft' => ['DRAFT SUBMITTED', 'DRAFT PERLU REVISI', 'REVISI SUBMITTED'],
                    'content' => ['CONTENT APPROVED'],
                    'bukti' => ['BUKTI TAYANG SUBMITTED'],
                    'finish' => ['BUKTI INSIGHT SUBMITTED'],
                    'storyline' => ['STORYLINE SUBMITTED'],
                ];
                if (isset($statusMap[$status_source])) {
                    $query->whereIn('campaign_user.status', $statusMap[$status_source]);
                }
            }

            if ($campaign_id) $query->where('campaign_user.campaign_id', $campaign_id);
            if ($created_by) $query->where('created_by', 'LIKE', "%{$created_by}%");
            if ($updated_by) $query->where('updated_by', 'LIKE', "%{$updated_by}%");

            // --- 3. Selecting Base Columns ---
            $query->select(
                'campaign_user.*',
                'users.name', 'users.email', 'users.address', 'users.wa_group', 'users.image', 'users.phone',
                'users.jenis_kelamin', 'users.hijab', 'users.tanggal_lahir', 'users.tanggal_lahir_anak_pertama',
                'users.tanggal_lahir_anak_kedua', 'users.tanggal_lahir_anak_ketiga', 'users.tanggal_lahir_anak_keempat',
                'users.area_domisili', 'users.provinsi', 'users.kota', 'users.alamat', 'users.personal', 'users.skintype',
                'users.username_instagram', 'users.profile_instagram', 'users.followers_instagram', 'users.engagement_rate_instagram',
                'users.username_tiktok', 'users.profile_tiktok', 'users.followers_tiktok', 'users.engagement_rate_tiktok',
                'users.live_shoping', 'users.portofolio', 'users.device', 'users.histori_kerjasama', 'users.gmv',
                'community.community', 'campaign.name as campaign'
            );

            // --- 4. Get Data (Paginated or Full for Download) ---
            if ($download == "download") {
                $perPage = $query->count() ?: 1;
                $response = $query->get();
            } else {
                $response = $query->paginate($perPage);
            }

            // --- 5. Dynamic Pivot Replacement (Fetch Answers Separately) ---
            if ($campaign_id) {
                $items = ($download == "download") ? $response : $response->getCollection();
                $userIds = $items->pluck('user_id')->unique()->toArray();

                if (!empty($userIds)) {
                    $answers = DB::table('campaign_answer')
                        ->join('campaign_question', 'campaign_question.campaign_question_id', '=', 'campaign_answer.campaign_question_id')
                        ->where('campaign_answer.campaign_id', $campaign_id)
                        ->whereIn('campaign_answer.user_id', $userIds)
                        ->get()
                        ->groupBy('user_id');

                    // Map answers back to each result row
                    $items->transform(function ($row) use ($answers) {
                        $userAnswers = $answers->get($row->user_id) ?? collect();
                        foreach ($userAnswers as $ans) {
                            // Reproduce your REPLACE logic for keys
                            $cleanKey = str_replace([' ', '.'], ['_', ''], $ans->question);
                            $row->{$cleanKey} = $ans->answer;
                        }
                        return $row;
                    });
                }
            }

            if ($download == "download") {
                return $this->downloadData($response);
            } else {
                return response()->json(['status' => 200, 'datas' => $response, 'errors' => null], 200);
            }

        } else {
            $message = trans("translate.forbiddenAccess");
            return response()->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]], 403);
        }
    }

    private function downloadDataOld($datas)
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
        $sheet->setCellValue('B1', 'Campaign');
        $sheet->setCellValue('C1', 'Type');
        $sheet->setCellValue('D1', 'Create By');
        $sheet->setCellValue('E1', 'Update By');
        $sheet->setCellValue('F1', 'Created At');
        $sheet->setCellValue('G1', 'Updated At');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {

            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->campaign_user);
                $sheet->setCellValue('C' . $x, @$data->type);
                $sheet->setCellValue('D' . $x, @$data->created_by);
                $sheet->setCellValue('E' . $x, @$data->updated_by);
                $sheet->setCellValue('F' . $x, @$data->created_at);
                $sheet->setCellValue('G' . $x, @$data->updated_at);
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

        // $sheet->setCellValue('A1', 'ID');
        // $sheet->setCellValue('B1', 'Campaign');
        // $sheet->setCellValue('C1', 'Type');
        // $sheet->setCellValue('D1', 'Create By');
        // $sheet->setCellValue('E1', 'Update By');
        // $sheet->setCellValue('F1', 'Created At');
        // $sheet->setCellValue('G1', 'Updated At');
        // $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        // $x = 2;
        // if (count($datas) > 0) {

        //     foreach ($datas as $data) {
        //         $sheet->setCellValue('A' . $x, @$data->id);
        //         $sheet->setCellValue('B' . $x, @$data->campaign_user);
        //         $sheet->setCellValue('C' . $x, @$data->type);
        //         $sheet->setCellValue('D' . $x, @$data->created_by);
        //         $sheet->setCellValue('E' . $x, @$data->updated_by);
        //         $sheet->setCellValue('F' . $x, @$data->created_at);
        //         $sheet->setCellValue('G' . $x, @$data->updated_at);
        //         $x++;
        //     }
        // }

        // Ambil header dari data pertama
        $data = json_decode($datas, true);
        $headers = empty($datas) ? [] : array_keys(reset($data));

        // Buat spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header
        $columnIndex = 1;
        foreach ($headers as $header) {
            $columnName = Coordinate::stringFromColumnIndex($columnIndex);
            $sheet->setCellValue($columnName . '1', $header);
            $columnIndex++;
        }

        // Set data
        $rowIndex = 2;
        foreach ($datas as $rowData) {
            $columnIndex = 1;
            foreach ($headers as $header) {
                $columnName = Coordinate::stringFromColumnIndex($columnIndex);
                $sheet->setCellValue($columnName . $rowIndex, $rowData[$header]);
                $columnIndex++;
            }
            $rowIndex++;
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


    public function select(Request $request)
    {
        $auth = $request->auth;

        if ($auth) {
            $sort_field = "campaign_user_id";
            $sort_type = "DESC";

            $query = CampaignUser::with(["user", "campaign"])->where('user_id', $auth->user_id)->orderBy($sort_field, $sort_type);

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


    public function detail(Request $request, $campaign_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_read');

        if ($checkPermission) {

            $roleCheck = CampaignUser::with(["answer"])->where("campaign_id", $campaign_id)->first();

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
        // $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_create');

        if ($auth) {
            $validator = Validator::make($request->all(), [
                // "campaign_user" => 'required|max:255',
                // "type" => 'required|max:255',
            ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }
            $checkDuplicate = CampaignUser::where('campaign_id', $request->campaign_id)
                ->where('user_id', $auth->user_id)
                ->first();

            if ($checkDuplicate) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ['message' => ['Anda sudah terdaftar dalam campaign ini']]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }
            $answer = $request->answer;
            if (!isset($answer)) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ['message' => ['Mohon isi form data diri terlebih dahulu']]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = new CampaignUser();
            $model->campaign_id = $request->campaign_id;
            $model->username = $auth->username;
            $model->user_id = $auth->user_id;
            $model->status = "PENDING";
            $model->reg = date('Y-m-d');
            // $model->storyline = $request->storyline;
            // $model->caption = $request->caption;
            // $model->file_draft = $request->file_draft;
            // $model->feedback_draft = $request->feedback_draft;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->save();


            if (count($answer) > 0) {
                foreach ($answer as $row) {
                    $modelAnswer = new CampaignAnswer();
                    $modelAnswer->campaign_question_id = $row['campaign_question_id'];
                    $modelAnswer->user_id = $auth->user_id;
                    $modelAnswer->campaign_id = $model->campaign_id;
                    $modelAnswer->answer = $row['answer'];
                    $modelAnswer->created_by = $auth->username;
                    $modelAnswer->updated_by = $auth->username;
                    $modelAnswer->save();
                }
            }


            return response()
                ->json(['status' => 200, 'datas' => ["campaign_user_id" => $model->campaign_user_id], 'errors' => null])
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

    public function downloadFile(Request $request, $file_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_update');

        if ($checkPermission) {

            $path = public_path('download');
            $folderDrive = new GoogleDrive();
            $file = $folderDrive->downloadFile($file_id);


            $name = $file['name'];
            $res = response($file['content'], 200)->withHeaders(['Content-Type' => $file['mime'], 'Content-Disposition' => 'attachment;filename="' . $name . '"']);
            // register_shutdown_function('unlink', $url_path);
            return $res;

            // return $file;
            // $fileContent = $file->getBody()->getContents();

            // $fileName = $file->name;

            // return 'File Name: ' . $fileName;

            // file_put_contents($file['name'],$file['content']);

            // return($file);
            $url_path = $path . "/" . $file['name'];


            // // $file_name = $file->getClientOriginalName();
            // // $extension = explode('.', $file_name);
            // // $name = $model->id . "." . end($extension);
            // // $mediaUrl = $path . "/" . $name;
            // // if (File::exists($mediaUrl)) {
            // //     unlink($mediaUrl);
            // // }
            //$file['content']->move($path, $file['name']);

            if (file_exists($url_path)) {
                $file = file_get_contents($url_path);
                $name = $file['name'];
                $res = response($file, 200)->withHeaders(['Content-Type' => $file['mime'], 'Content-Disposition' => 'attachment;filename="' . $name . '"']);
                register_shutdown_function('unlink', $url_path);
                return $res;
            } else {
                return response()
                    ->json(['status' => 500, 'datas' => null, 'errors' => ['id' => 'download file error']])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(500);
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


    public function updateStoryline(Request $request, $campaign_user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign_user" => 'required|max:255',
                // "type" => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = CampaignUser::where("campaign_user_id", $campaign_user_id)->first();

            if ($model) {
                $model->storyline = $request->storyline;
                $model->status = "STORYLINE SUBMITTED";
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
    public function update(Request $request, $campaign_user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign_user" => 'required|max:255',
                // "type" => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = CampaignUser::with(["campaign"])->where("campaign_user_id", $campaign_user_id)->first();

            if ($model) {
                // $model->campaign_id = $request->campaign_id;
                // $model->username = $request->username;
                // $model->user_id = $request->user_id;
                // $model->reg = $request->reg;
                // $model->storyline = $request->storyline;
                $model->caption = $request->caption;
                $model->file_draft = $request->file_draft;
                $model->feedback_draft = $request->feedback_draft;
                $model->status = "DRAFT SUBMITTED";
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                if ($request->file('file_draft')) {
                    $file = @$request->file('file_draft');
                    $path = public_path('download');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $model->campaign_user_id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);

                    $folderDrive = new GoogleDrive();
                    $file = $folderDrive->uploadFile($mediaUrl, $file_name, $model->campaign->name, $model->campaign_id);


                    $model->file_draft = "https://drive.google.com/file/d/" . $file->getId() . "/view";
                    // $model->file_draft = $file->getId() ;
                    // $model->file_draft = $file;
                    // $model->link_upload = $mediaUrl;
                    $model->save();
                }




                /*
                $answer = $request->answer;
                CampaignAnswer::where("campaign_id",$model->campaign_id)->delete();

                foreach($answer as $row){
                    $modelAnswer = new CampaignAnswer();
                    $modelAnswer->campaign_user_id  = $row['campaign_question_id'];
                    $modelAnswer->user_id  = $auth->user_id;
                    $modelAnswer->campaign_id  = $model->campaign_id;
                    $modelAnswer->answer  = $row['answer'];
                    $modelAnswer->created_by = $auth->username;
                    $modelAnswer->updated_by = $auth->username;
                    $modelAnswer->save();
                }
                */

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

    public function updateRevisi(Request $request, $campaign_user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign_user" => 'required|max:255',
                // "type" => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = CampaignUser::with(["campaign"])->where("campaign_user_id", $campaign_user_id)->first();

            if ($model) {
                $model->revisi_caption = $request->revisi_caption;
                $model->status = 'REVISI SUBMITTED';
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                if ($request->file('revisi_draft')) {
                    $file = @$request->file('revisi_draft');
                    $path = public_path('download');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $model->campaign_user_id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);

                    $folderDrive = new GoogleDrive();
                    $file = $folderDrive->uploadFile($mediaUrl, $file_name, $model->campaign->name, $model->campaign_id);

                    // $model->revisi_draft = $file->getId();
                    $model->revisi_draft = "https://drive.google.com/file/d/" . $file->getId() . "/view";
                    $model->save();
                }




                /*
                $answer = $request->answer;
                CampaignAnswer::where("campaign_id",$model->campaign_id)->delete();

                foreach($answer as $row){
                    $modelAnswer = new CampaignAnswer();
                    $modelAnswer->campaign_user_id  = $row['campaign_question_id'];
                    $modelAnswer->user_id  = $auth->user_id;
                    $modelAnswer->campaign_id  = $model->campaign_id;
                    $modelAnswer->answer  = $row['answer'];
                    $modelAnswer->created_by = $auth->username;
                    $modelAnswer->updated_by = $auth->username;
                    $modelAnswer->save();
                }
                */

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

    public function updateBuktiTayang(Request $request, $campaign_user_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign_user" => 'required|max:255',
                // "type" => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = CampaignUser::with(["campaign"])->where("campaign_user_id", $campaign_user_id)->first();

            if ($model) {
                $model->link_konten = $request->link_konten;
                $model->status = 'BUKTI TAYANG SUBMITTED';
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                if ($request->file('bukti_tayang')) {
                    $file = @$request->file('bukti_tayang');
                    $path = public_path('download');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $model->campaign_user_id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);

                    $folderDrive = new GoogleDrive();
                    $file = $folderDrive->uploadFile($mediaUrl, $file_name, $model->campaign->name, $model->campaign_id);

                    // $model->bukti_tayang = $file->getId();
                    $model->bukti_tayang = "https://drive.google.com/file/d/" . $file->getId() . "/view";

                    $model->save();
                }




                /*
                $answer = $request->answer;
                CampaignAnswer::where("campaign_id",$model->campaign_id)->delete();

                foreach($answer as $row){
                    $modelAnswer = new CampaignAnswer();
                    $modelAnswer->campaign_user_id  = $row['campaign_question_id'];
                    $modelAnswer->user_id  = $auth->user_id;
                    $modelAnswer->campaign_id  = $model->campaign_id;
                    $modelAnswer->answer  = $row['answer'];
                    $modelAnswer->created_by = $auth->username;
                    $modelAnswer->updated_by = $auth->username;
                    $modelAnswer->save();
                }
                */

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

    public function updateInsight(Request $request, $campaign_user_id)
    {
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign_user" => 'required|max:255',
                // "type" => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = CampaignUser::with(["campaign"])->where("campaign_user_id", $campaign_user_id)->first();

            if ($model) {
                $model->status = 'BUKTI INSIGHT SUBMITTED';
                $model->total_engagement = $request->total_engagement;
                $model->total_impression = $request->total_impression;
                $model->likes = $request->likes;
                $model->reach = $request->reach;
                $model->comment = $request->comment;
                $model->share = $request->share;
                $model->save = $request->save;
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                $path = public_path('download');
                if ($request->hasFile('files')) {
                    $files = $request->file('files');

                    $nama_insight = [];

                    foreach ($files as $file) {
                        $name = $file_name = $file->getClientOriginalName();
                        $mediaUrl = $path . "/" . $name;
                        if (File::exists($mediaUrl)) {
                            unlink($mediaUrl);
                        }
                        $file->move($path, $name);

                        $folderDrive = new GoogleDrive();
                        $file = $folderDrive->uploadFile($mediaUrl, $file_name, $model->campaign->name, $model->campaign_id);

                        // $nama_insight[] = $file->getId();
                        $nama_insight[] = "https://drive.google.com/file/d/" . $file->getId() . "/view";
                    }

                    $model->bukti_insight = implode(",", $nama_insight);

                    $model->save();

                    // return response()->json(['message' => 'Upload berhasil']);
                }

                $answer = $request->answer;
                CampaignAnswer::where('campaign_id', $model->campaign_id)
                    ->where('user_id', $auth->user_id)
                    ->delete();
                foreach ($answer as $row) {
                    $modelAnswer = new CampaignAnswer();
                    $modelAnswer->campaign_question_id = $row['campaign_question_id'];
                    $modelAnswer->user_id = $auth->user_id;
                    $modelAnswer->campaign_id = $model->campaign_id;
                    $modelAnswer->answer = $row['answer'];
                    $modelAnswer->created_by = $auth->username;
                    $modelAnswer->updated_by = $auth->username;
                    $modelAnswer->save();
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

    public function updateStatus(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_update');

        if ($checkPermission) {

            $campaign_user_ids = $request->campaign_user_ids;

            $validator = Validator::make($request->all(), [
                "campaign_user_ids" => 'required',
                // "type" => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }
            $feedback_draft = isset($request->feedback_draft) ? $request->feedback_draft : null;

            for ($x = 0; $x < count($campaign_user_ids); $x++) {
                $model = CampaignUser::where("campaign_user_id", $campaign_user_ids[$x])->first();
                $model->status = $request->status;
                if ($request->status == 'APPROVED') {
                    $check = Campaign::where('campaign_id', $model->campaign_id)->first();
                    if ($check->is_storyline == 0) {
                        $model->status = "STORYLINE SUBMITTED";
                    }
                }
                if ($request->status == 'REVISI') {
                    if($model->status = "APPROVED"){
                        $model->status = "NEW";
                    }else if($model->status = "STORYLINE SUBMITTED"){
                        $check = Campaign::where('campaign_id', $model->campaign_id)->first();
                        if ($check->is_storyline == 0) {
                            $model->status = "APPROVED";
                        }

                    }else if($model->status = "CONTENT APPROVED"){
                        $model->status = "DRAFT PERLU REVISI";
                    }else if($model->status = "BUKTI TAYANG SUBMITTED"){
                        $model->status = "CONTENT APPROVED";
                    }else if($model->status = "BUKTI INSIGHT SUBMITTED"){
                        $model->status = "BUKTI TAYANG SUBMITTED";
                    }



                }


                $model->updated_by = $auth->username;
                $model->feedback_draft = $feedback_draft;
                $model->save();
            }
            // CampaignUser::whereIn("campaign_user_id", $campaign_user_ids)->update([
            //     'status' => $request->status,
            //     'updated_by' => $auth->username,
            //     'feedback_draft' => $feedback_draft
            // ]);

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



    public function indexApi(Request $request)
    {

        $username = $request->username;
        $name = $request->name;
        $status = $request->status;
        $reg = $request->reg;
        $community = $request->community;
        $phone = $request->phone;


        $created_by = $request->created_by;
        $updated_by = $request->updated_by;
        $sort_field = "campaign_user.campaign_id";
        $sort_type = "DESC";


        $query = CampaignUser::with(['user.community', 'campaign'])->orderBy($sort_field, $sort_type);
        // $query = CampaignUser::leftJoin('users', 'users.user_id', '=', 'campaign_user.user_id')
        //     ->leftJoin('campaign', 'campaign.campaign_id', '=', 'campaign_user.campaign_id')
        //     ->leftJoin('community', 'community.id', '=', 'users.community_id')
        //     ->orderBy($sort_field, $sort_type);

        if ($name) {
            $like = "%{$name}%";
            $query = $query->where('users.name', 'LIKE', $like);
        }

        if ($username) {
            $like = "%{$username}%";
            $query = $query->where('username', 'LIKE', $like);
        }
        if ($status) {
            $like = "%{$status}%";
            $query = $query->where('campaign_user.status', 'LIKE', $like);
        }

        if ($reg) {
            $like = "%{$reg}%";
            $query = $query->where('campaign_user.reg', 'LIKE', $like);
        }

        if ($community) {
            $like = "%{$community}%";
            $query = $query->where('community.community', 'LIKE', $like);
        }

        if ($phone) {
            $like = "%{$phone}%";
            $query = $query->where('users.phone', 'LIKE', $like);
        }


        if ($created_by) {
            $like = "%{$created_by}%";
            $query = $query->where('created_by', 'LIKE', $like);
        }

        if ($updated_by) {
            $like = "%{$updated_by}%";
            $query = $query->where('updated_by', 'LIKE', $like);
        }

        $response = $query->get();

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);

    }

    // public function destroy(Request $request, $campaign_user_id)
    // {
    //     $auth = $request->auth;

    //     $checkPermission = $this->additional->checkPermission($request, 'CampaignUserController', 'method_delete');

    //     if ($checkPermission) {

    //         $roleCheck = Campaign::where("campaign_user_id", $campaign_user_id)->first();

    //         if ($roleCheck) {
    //             try {
    //                 CampaignQuestion::where("campaign_user_id", $campaign_user_id)->delete();
    //                 Campaign::where("campaign_user_id", $campaign_user_id)->delete();
    //             } catch (Exception $e) {
    //                 $message = $e->getMessage();
    //                 return response()
    //                     ->json(['status' => 422, 'datas' => null, 'errors' => ["message" => [$message]]])
    //                     ->withHeaders([
    //                         'Content-Type' => 'application/json',
    //                     ])
    //                     ->setStatusCode(422);
    //             }

    //             $message = trans("translate.successfullyDelete");
    //             return response()
    //                 ->json(['status' => 200, 'datas' => ['messages' => $message], 'errors' => null])
    //                 ->withHeaders([
    //                     'Content-Type' => 'application/json',
    //                 ])
    //                 ->setStatusCode(200);

    //         } else {

    //             $message = trans("translate.dataNotFound");
    //             return response()
    //                 ->json(['status' => 422, 'datas' => null, 'errors' => ["user_id" => [$message]]])
    //                 ->withHeaders([
    //                     'Content-Type' => 'application/json',
    //                 ])
    //                 ->setStatusCode(422);

    //         }

    //     } else {

    //         $message = trans("translate.forbiddenAccess");
    //         return response()
    //             ->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]])
    //             ->withHeaders([
    //                 'Content-Type' => 'application/json',
    //             ])
    //             ->setStatusCode(403);

    //     }

    // }

}
