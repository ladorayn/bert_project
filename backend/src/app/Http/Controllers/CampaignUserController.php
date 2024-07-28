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

            $page = $request->page;
            $status_source = $request->status_source;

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
            $profile_tiktok = $request->username_tiktok;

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
            $perPage = 100; // $request->limit;

            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            // $query = CampaignUser::with(['user.community', 'campaign'])->orderBy($sort_field, $sort_type);
            $query = CampaignUser::leftJoin('users', 'users.user_id', '=', 'campaign_user.user_id')
                ->leftJoin('campaign', 'campaign.campaign_id', '=', 'campaign_user.campaign_id')
                ->leftJoin('community', 'community.id', '=', 'users.community_id')


                ->orderBy($sort_field, $sort_type);

            if ($live_shoping) {
                $query = $query->where('users.live_shoping', '=', $live_shoping);
            }
            if ($device) {
                $like = "%{$device}%";
                $query = $query->where('users.device', 'LIKE', $like);
            }

            if ($histori_kerjasama) {
                $like = "%{$histori_kerjasama}%";
                $query = $query->where('users.histori_kerjasama', 'LIKE', $like);
            }

            if ($gmv) {
                $like = "%{$gmv}%";
                $query = $query->where('users.gmv', 'LIKE', $like);
            }


            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('users.name', 'LIKE', $like);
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

            if ($jenis_kelamin) {
                $like = "%{$jenis_kelamin}%";
                $query = $query->where('users.jenis_kelamin', 'LIKE', $like);
            }

            if ($hijab) {
                // $like = "%{$hijab}%";
                $query = $query->where('users.hijab', '=', $hijab);
            }

            if ($tanggal_lahir) {
                $like = "%{$tanggal_lahir}%";
                $query = $query->where('users.tanggal_lahir', 'LIKE', $like);
            }

            if ($tanggal_lahir_anak_pertama) {
                $like = "%{$tanggal_lahir_anak_pertama}%";
                $query = $query->where('users.tanggal_lahir_anak_pertama', 'LIKE', $like);
            }

            if ($area_domisili) {
                // $like = "%{$area_domisili}%";
                $query = $query->where('users.area_domisili', '=', $area_domisili);
            }

            if ($provinsi) {
                $like = "%{$provinsi}%";
                $query = $query->where('users.provinsi', 'LIKE', $like);
            }

            if ($kota) {
                $like = "%{$kota}%";
                $query = $query->where('users.kota', 'LIKE', $like);
            }

            if ($alamat) {
                $like = "%{$alamat}%";
                $query = $query->where('users.alamat', 'LIKE', $like);
            }

            if ($personal) {
                $like = "%{$personal}%";
                $query = $query->where('users.personal', 'LIKE', $like);
            }

            if ($skintype) {
                $like = "%{$skintype}%";
                $query = $query->where('users.skintype', 'LIKE', $like);
            }

            if ($username_instagram) {
                $like = "%{$username_instagram}%";
                $query = $query->where('users.username_instagram', 'LIKE', $like);
            }

            if ($profile_instagram) {
                $like = "%{$profile_instagram}%";
                $query = $query->where('users.profile_instagram', 'LIKE', $like);
            }

            if ($username_tiktok) {
                $like = "%{$username_tiktok}%";
                $query = $query->where('users.username_tiktok', 'LIKE', $like);
            }

            if ($profile_tiktok) {
                $like = "%{$profile_tiktok}%";
                $query = $query->where('users.profile_tiktok', 'LIKE', $like);
            }

            if ($followers_instagram) {
                $check = explode(" ",urldecode($followers_instagram));
                if($check[0] == "No"){
                    $query = $query->where('users.followers_instagram', '>=', 0)
                                   ->where('users.followers_instagram', '<=', 999);
                }else if($check[0] == "Nano"){
                    $query = $query->where('users.followers_instagram', '>=', 1000)
                                   ->where('users.followers_instagram', '<=', 10000);
                }else if($check[0] == "Micro"){
                    $query = $query->where('users.followers_instagram', '>=', 10001)
                                   ->where('users.followers_instagram', '<=', 50000);
                }else if($check[0] == "Mid-Tier"){
                    $query = $query->where('users.followers_instagram', '>=', 50001)
                                   ->where('users.followers_instagram', '<=', 500000);
                }else if($check[0] == "Macro"){
                    $query = $query->where('users.followers_instagram', '>=', 500001)
                                   ->where('users.followers_instagram', '<=', 1000000);
                }else if($check[0] == "Mega"){
                    $query = $query->where('users.followers_instagram', '>=', 1000001)
                                   ->where('users.followers_instagram', '<=', 10000000);
                }
            }

            if ($engagement_rate_instagram) {
                $query = $query->where('users.engagement_rate_instagram', '=', $engagement_rate_instagram);
            }

            if ($followers_tiktok) {
                $check = explode(" ",urldecode($followers_tiktok));
                if($check[0] == "No"){
                    $query = $query->where('users.followers_tiktok', '>=', 0)
                                   ->where('users.followers_tiktok', '<=', 999);
                }else if($check[0] == "Nano"){
                    $query = $query->where('users.followers_tiktok', '>=', 1000)
                                   ->where('users.followers_tiktok', '<=', 10000);
                }else if($check[0] == "Micro"){
                    $query = $query->where('users.followers_tiktok', '>=', 10001)
                                   ->where('users.followers_tiktok', '<=', 50000);
                }else if($check[0] == "Mid-Tier"){
                    $query = $query->where('users.followers_tiktok', '>=', 50001)
                                   ->where('users.followers_tiktok', '<=', 500000);
                }else if($check[0] == "Macro"){
                    $query = $query->where('users.followers_tiktok', '>=', 500001)
                                   ->where('users.followers_tiktok', '<=', 1000000);
                }else if($check[0] == "Mega"){
                    $query = $query->where('users.followers_tiktok', '>=', 1000001)
                                   ->where('users.followers_tiktok', '<=', 10000000);
                }
            }

            if ($engagement_rate_tiktok) {
                $query = $query->where('users.engagement_rate_tiktok', '=', $engagement_rate_tiktok);
            }

            if ($status_source) {
                // new, approved, draft, content, bukti, finish

                if ($status_source == 'new') {
                    $query = $query->whereIn('campaign_user.status', ['NEW', 'PENDING', 'REJECTED']);
                } else if ($status_source == 'approved') {
                    $query = $query->whereIn('campaign_user.status', ['APPROVED']);
                } else if ($status_source == 'draft') {
                    $query = $query->whereIn('campaign_user.status', ['DRAFT SUBMITTED', 'DRAFT PERLU REVISI', 'REVISI SUBMITTED']);
                } else if ($status_source == 'content') {
                    $query = $query->whereIn('campaign_user.status', ['CONTENT APPROVED']);
                } else if ($status_source == 'bukti') {
                    $query = $query->whereIn('campaign_user.status', ['BUKTI TAYANG SUBMITTED']);
                } else if ($status_source == 'finish') {
                    $query = $query->whereIn('campaign_user.status', ['BUKTI INSIGHT SUBMITTED']);
                } else if ($status_source == 'storyline') {
                    $query = $query->whereIn('campaign_user.status', ['STORYLINE SUBMITTED']);
                }

            }

            if ($campaign_id) {
                $query = $query->where('campaign_user.campaign_id', $campaign_id);
                DB::statement("SET SESSION group_concat_max_len = 1000000");
                DB::statement("SET @SQL = NULL");
                DB::select("
                    SELECT GROUP_CONCAT(DISTINCT CONCAT(
                        'MAX(CASE WHEN `question` = ''',
                        question,
                        ''' THEN `answer` END) AS ',
                        REPLACE(
                            REPLACE(question, ' ', '_'),
                            '.', ''
                        )
                    )) INTO @SQL
                    FROM (
                        SELECT cu.campaign_user_id, cu.user_id, cq.question, ca.answer
                        FROM campaign_user cu
                        LEFT JOIN campaign_answer ca ON cu.campaign_id = ca.campaign_id AND cu.user_id = ca.user_id
                        LEFT JOIN campaign_question cq ON cq.campaign_question_id = ca.campaign_question_id
                        WHERE cu.campaign_id = $campaign_id
                    ) AS subquery
                ");
                $sqlVariable = DB::select("SELECT @SQL as sql_variable")[0]->sql_variable;

                if ($sqlVariable) {
                    $queryResults = "SELECT * FROM (SELECT campaign_user_id, `user_id`, $sqlVariable FROM (SELECT cu.campaign_user_id, cu.`user_id`, cq.`question`, ca.`answer` FROM campaign_user cu LEFT JOIN campaign_answer ca ON cu.campaign_id = ca.campaign_id AND cu.user_id = ca.user_id LEFT JOIN campaign_question cq ON cq.campaign_question_id = ca.campaign_question_id WHERE cu.campaign_id = $campaign_id) AS subquery GROUP BY `user_id`) AS final_query";
                } else {
                    $queryResults = "SELECT * FROM (SELECT campaign_user_id, `user_id` FROM (SELECT cu.campaign_user_id, cu.`user_id`, cq.`question`, ca.`answer` FROM campaign_user cu LEFT JOIN campaign_answer ca ON cu.campaign_id = ca.campaign_id AND cu.user_id = ca.user_id LEFT JOIN campaign_question cq ON cq.campaign_question_id = ca.campaign_question_id WHERE cu.campaign_id = $campaign_id) AS subquery GROUP BY `user_id`) AS final_query";
                }

                //return $results;


                $query = $query->leftJoin(DB::raw("($queryResults) as result_data"), 'campaign_user.campaign_user_id', '=', 'result_data.campaign_user_id');
                $query = $query->select(
                    'users.name',
                    'users.email',
                    'campaign_user.status',
                    'campaign_user.reg',
                    'campaign_user.storyline',
                    'campaign_user.caption',
                    'campaign_user.file_draft',
                    'campaign_user.feedback_draft',
                    'campaign_user.bukti_tayang',
                    'campaign_user.bukti_insight',
                    'campaign_user.google_drive_id',
                    'campaign_user.revisi_draft',
                    'campaign_user.revisi_caption',
                    'campaign_user.link_konten',
                    'community.community',
                    'campaign.name as campaign',
                    'users.address',
                    'users.wa_group',
                    'users.image',
                    'users.phone',
                    'users.jenis_kelamin',
                    'users.hijab',
                    'users.tanggal_lahir',
                    'users.tanggal_lahir_anak_pertama',
                    'users.tanggal_lahir_anak_kedua',
                    'users.tanggal_lahir_anak_ketiga',
                    'users.tanggal_lahir_anak_keempat',
                    'users.area_domisili',
                    'users.provinsi',
                    'users.kota',
                    'users.alamat',
                    'users.personal',
                    'users.skintype',
                    'users.username_instagram',
                    'users.profile_instagram',
                    'users.followers_instagram',
                    'users.engagement_rate_instagram',
                    'users.username_tiktok',
                    'users.profile_tiktok',
                    'users.followers_tiktok',
                    'users.engagement_rate_tiktok',

                    'users.live_shoping',
                    'users.portofolio',
                    'users.device',
                    'users.histori_kerjasama',
                    'users.gmv',
                    'campaign_user.total_engagement',
                    'campaign_user.total_impression',
                    'campaign_user.likes',
                    'campaign_user.comment',
                    'campaign_user.share',
                    'campaign_user.save',
                    'result_data.*'
                );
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
