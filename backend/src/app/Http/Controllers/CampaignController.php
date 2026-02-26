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

use App\Models\Campaign;
use App\Models\CampaignQuestion;
use App\Models\CampaignUser;
use App\Models\CampaignAnswer;

use App\Models\External\GoogleDrive;

use Closure;
use DB;
use Exception;

class CampaignController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        // $googleDrive = new GoogleDrive;
        // dd($googleDrive->listFile());

        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_read');
        if ($checkPermission) {
            $download = $request->download;

            $name = $request->name;
            $status = $request->status;
            $category = $request->category;
            $tipe_project = $request->tipe_project;

            $start_reg = $request->start_reg;
            $end_reg = $request->end_reg;

            $source = $request->source;
            $page = $request->page;
            $created_by = $request->created_by;
            $updated_by = $request->updated_by;
            $sort_field = "campaign_id";
            $sort_type = "DESC";
            $perPage = $request->limit;

            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = Campaign::orderBy($sort_field, $sort_type);

            // Filter out campaigns where end_reg is before today
            // Skip this filter if 'show_all' parameter is set (for admin views)
            if (!$request->show_all) {
                $query = $query->where(function($q) {
                    $q->whereNull('end_reg')
                      ->orWhere('end_reg', '>=', date('Y-m-d'));
                });
            }

            if($source){
                if($source == "Running"){
                    $query = $query->whereNotIn('status',["PROJECT TUTUP","PROJECT SELESAI"]);
                }
            }

            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('name', 'LIKE', $like);
            }

            if ($status) {
                $like = "%{$status}%";
                $query = $query->where('status', 'LIKE', $like);
            }

            if ($start_reg) {
                $like = "%{$start_reg}%";
                $query = $query->where('start_reg', 'LIKE', $like);
            }

            if ($end_reg) {
                $like = "%{$end_reg}%";
                $query = $query->where('end_reg', 'LIKE', $like);
            }

            if ($category) {
                $like = "%{$category}%";
                // $array = explode(",", $category);
                // $query = $query->whereIn('category', $array);
                $query = $query->where('category', 'LIKE', $like);
            }

            if ($tipe_project) {
                $array = explode(",", $tipe_project);
                $query = $query->whereIn('tipe_project', $array);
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
        $sheet->setCellValue('A1', 'Campaign');
        $sheet->setCellValue('B1', 'Status');
        $sheet->setCellValue('C1', 'Category');
        $sheet->setCellValue('D1', 'Tipe Project');
        $sheet->setCellValue('E1', 'Platform');
        $sheet->setCellValue('F1', 'Kuota');
        $sheet->setCellValue('G1', 'Start Registration');
        $sheet->setCellValue('H1', 'End Registration');
        $sheet->setCellValue('I1', 'Description');
        $sheet->setCellValue('J1', 'Kriteria');
        $sheet->setCellValue('K1', 'Benefit Point');
        $sheet->setCellValue('L1', 'Benefit Fee');
        $sheet->setCellValue('M1', 'SOW Campaign');
        $sheet->setCellValue('N1', 'Participant');
        $sheet->setCellValue('O1', 'Create By');
        $sheet->setCellValue('P1', 'Update By');
        $sheet->setCellValue('Q1', 'Created At');
        $sheet->setCellValue('R1', 'Updated At');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {

            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->name);
                $sheet->setCellValue('B' . $x, @$data->status);
                $sheet->setCellValue('C' . $x, @$data->category);
                $sheet->setCellValue('D' . $x, @$data->tipe_project);
                $sheet->setCellValue('E' . $x, @$data->platform);
                $sheet->setCellValue('F' . $x, @$data->kuota);
                $sheet->setCellValue('G' . $x, @$data->start_reg);
                $sheet->setCellValue('H' . $x, @$data->end_reg);
                $sheet->setCellValue('I' . $x, @$data->description);
                $sheet->setCellValue('J' . $x, @$data->kriteria);
                $sheet->setCellValue('K' . $x, @$data->benefit_point);
                $sheet->setCellValue('L' . $x, @$data->benefit_fee);
                $sheet->setCellValue('M' . $x, @$data->sow_campaign);
                $sheet->setCellValue('N' . $x, @$data->participant);
                $sheet->setCellValue('O' . $x, @$data->created_by);
                $sheet->setCellValue('P' . $x, @$data->updated_by);
                $sheet->setCellValue('Q' . $x, @$data->created_at);
                $sheet->setCellValue('R' . $x, @$data->updated_at);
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

    public function select(Request $request)
    {
        $sort_field = "campaign_id";
        $sort_type = "DESC";
        $search = $request->search;

        if ($search) {
            $like = "%{$search}%";
            $query = Campaign::with(["user", "question"])
            ->whereIn('status',['OPEN RECRUITMENT','PROJECT BERJALAN'])
            ->where(function ($query) use ($like) {
                $query->where('name', 'LIKE', $like)
                    ->orWhere('description', 'LIKE', $like);
            })->orderBy($sort_field, $sort_type);

        } else {
            $query = Campaign::with(["user", "question"])->whereIn('status',['OPEN RECRUITMENT','PROJECT BERJALAN'])->orderBy($sort_field, $sort_type);
        }

        $response = $query->get();

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }

    public function detail(Request $request, $campaign_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_read');

        if ($checkPermission) {

            $roleCheck = Campaign::with(["user", "question"])->where("campaign_id", $campaign_id)->first();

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

    public function detailUser(Request $request, $campaign_id)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_read');

        if ($checkPermission) {

            $roleCheck = Campaign::with([
                'user' => function ($query) use ($auth) {
                    $query->where('user_id', '=', $auth->user_id);
                },
                "question",
                'answer' => function ($query) use ($auth) {
                    $query->where('user_id', '=', $auth->user_id);
                }
            ])->where("campaign_id", $campaign_id)->first();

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
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_create');

        if ($checkPermission) {
            $rules = [
                // "nama" => 'required|max:50|unique:produk,nama,' . $produk_id . ',id',
                // "point" => 'required|integer',
                // "stok" => 'required|integer',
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

            $model = new Campaign();
            // $model->logo_brand = $request->logo_brand;
            $model->name = $request->name;
            $model->status = "NEW";
            $model->category = $request->category;
            $model->tipe_project = $request->tipe_project;
            $model->kuota = $request->kuota;
            $model->start_reg = $request->start_reg;
            $model->end_reg = $request->end_reg;
            $model->description = $request->description;
            $model->kriteria = $request->kriteria;
            $model->benefit_fee = $request->benefit_fee;
            $model->benefit_point = $request->benefit_point;
            $model->sow_campaign = $request->sow_campaign;
            $model->whatsapp_group = $request->whatsapp_group;
            // $model->product_knowledge = $request->product_knowledge;
            $model->is_storyline = $request->is_storyline;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->platform = $request->platform;
            $model->save();

            if ($request->file('image')) {
                $file = @$request->file('image');
                $path = public_path('campaign_logo');
                $file_name = $file->getClientOriginalName();
                // $extension = explode('.', $file_name);
                // $name = $model->id . "." . end($extension);
                $name = $model->campaign_id . "_" . $file_name;
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);
                $model->logo_brand = env("APP_URL") . "campaign_logo/" . $name;
                $model->save();
            }

            $question = $request->questions;

            // return($question);

            foreach ($question as $row) {
                $modelQuestion = new CampaignQuestion();
                $modelQuestion->campaign_id = $model->campaign_id;
                $modelQuestion->question = $row['question'];
                $modelQuestion->tipe = $row['tipe'];
                $modelQuestion->answer = $row['answer'];
                $modelQuestion->created_by = $auth->username;
                $modelQuestion->updated_by = $auth->username;
                $modelQuestion->save();
            }

            return response()
                ->json(['status' => 200, 'datas' => ["campaign_id" => $model->campaign_id], 'errors' => null])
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


    public function update(Request $request, $campaign_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign" => 'required|max:255',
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

            $model = Campaign::where("campaign_id", $campaign_id)->first();

            if ($model) {
                $model->name = $request->name;
                $model->category = $request->category;
                $model->tipe_project = $request->tipe_project;
                $model->kuota = $request->kuota;
                $model->start_reg = $request->start_reg;
                $model->end_reg = $request->end_reg;
                $model->description = $request->description;
                $model->kriteria = $request->kriteria;
                $model->benefit_fee = $request->benefit_fee;
                $model->benefit_point = $request->benefit_point;
                $model->sow_campaign = $request->sow_campaign;
                $model->whatsapp_group = $request->whatsapp_group;
                $model->product_knowledge = $request->product_knowledge;
                $model->is_storyline = $request->is_storyline;
                $model->created_by = $auth->username;
                $model->updated_by = $auth->username;
                $model->platform = $request->platform;
                $model->save();

                if ($request->file('image')) {
                    $file = @$request->file('image');
                    $path = public_path('campaign_logo');
                    $file_name = $file->getClientOriginalName();
                    // $extension = explode('.', $file_name);
                    // $name = $model->id . "." . end($extension);
                    $name = $model->campaign_id . "_" . $file_name;
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $model->logo_brand = env("APP_URL") . "campaign_logo/" . $name;
                    $model->save();
                }

                $question = $request->questions;
                CampaignQuestion::where("campaign_id", $model->campaign_id)->delete();

                foreach ($question as $row) {
                    $modelQuestion = new CampaignQuestion();
                    $modelQuestion->campaign_id = $model->campaign_id;
                    $modelQuestion->question = $row['question'];
                    $modelQuestion->tipe = $row['tipe'];
                    $modelQuestion->answer = $row['answer'];
                    $modelQuestion->created_by = $auth->username;
                    $modelQuestion->updated_by = $auth->username;
                    $modelQuestion->save();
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

    public function updateNew(Request $request, $campaign_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
                // "campaign" => 'required|max:255',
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

            $model = Campaign::where("campaign_id", $campaign_id)->first();

            if ($model) {
                $model->submit_draft = $request->submit_draft;
                $model->preview_draft = $request->preview_draft;
                $model->upload_konten = $request->upload_konten;
                $model->bukti_tayang = $request->bukti_tayang;
                $model->bukti_insight = $request->bukti_insight;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->updated_by = $auth->username;
                $model->save();

                if ($request->file('product_knowledge')) {
                    $file = @$request->file('product_knowledge');
                    $path = public_path('campaign_logo');
                    $file_name = $file->getClientOriginalName();
                    $name = $model->campaign_id . "_" . $file_name;
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $model->product_knowledge = env("APP_URL") . "campaign_logo/" . $name;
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

    public function updateStatusOpen(Request $request, $campaign_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = Campaign::where("campaign_id", $campaign_id)->first();

            if($model){
                if($model->status == 'OPEN RECRUITMENT'){
                    $model->status = 'NEW';
                    $model->save();
                }else{
                    $model->status = 'OPEN RECRUITMENT';
                    $model->save();
                }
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

    public function updateStatusClose(Request $request, $campaign_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = Campaign::where("campaign_id", $campaign_id)->first();

            if($model){
                $model->status = 'PROJECT TUTUP';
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
            $message = trans("translate.forbiddenAccess");
            return response()
                ->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(403);
        }
    }

    public function updateStatusFinish(Request $request, $campaign_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_update');

        if ($checkPermission) {

            $validator = Validator::make($request->all(), [
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = Campaign::where("campaign_id", $campaign_id)->first();

            if($model){
                $model->status = 'PROJECT SELESAI';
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
            $message = trans("translate.forbiddenAccess");
            return response()
                ->json(['status' => 403, 'datas' => null, 'errors' => ["messages" => $message]])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(403);
        }
    }


    public function destroy(Request $request, $campaign_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'CampaignController', 'method_delete');

        if ($checkPermission) {

            $roleCheck = Campaign::where("campaign_id", $campaign_id)->first();

            if ($roleCheck) {
                try {
                    CampaignQuestion::where("campaign_id", $campaign_id)->delete();
                    Campaign::where("campaign_id", $campaign_id)->delete();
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
