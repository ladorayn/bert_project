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

use App\Models\CampaignUser;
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

            $query = CampaignUser::with(['user', 'campaign'])->orderBy($sort_field, $sort_type);

            if ($status_source) {
                // new, approved, draft, content, bukti, finish

                if ($status_source == 'new') {
                    $query = $query->whereIn('status', ['NEW', 'PENDING' ,'REJECTED']);
                } else if ($status_source == 'approved') {
                    $query = $query->whereIn('status', ['APPROVED']);
                } else if ($status_source == 'draft') {
                    $query = $query->whereIn('status', ['FILE DRAFT','REVISI DRAFT']);
                } else if ($status_source == 'content') {
                    $query = $query->whereIn('status', ['CONTENT APPROVED']);
                } else if ($status_source == 'bukti') {
                    $query = $query->whereIn('status', ['BUKTI TAYANG SUBMITTED']);
                } else if ($status_source == 'finish') {
                    $query = $query->whereIn('status', ['BUKTI INSIGHT SUBMITTED']);
                }

            }

            if ($campaign_id) {
                $query = $query->where('campaign_id', $campaign_id);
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

    public function select(Request $request)
    {
        $auth = $request->auth;

        if ($auth) {
            $sort_field = "campaign_user_id";
            $sort_type = "DESC";

            $query = CampaignUser::with(["user", "campaign"])->where('user_id',$auth->user_id)->orderBy($sort_field, $sort_type);

            $response = $query->get();

            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->setStatusCode(200);

        }else{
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

            $answer = $request->answer;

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
                $model->storyline = $request->storyline;
                $model->caption = $request->caption;
                $model->file_draft = $request->file_draft;
                $model->feedback_draft = $request->feedback_draft;
                $model->status = "";
                if ($model->feedback_draft) {
                    $model->status = "FEEDBACK DRAFT";
                } else if ($model->file_draft) {
                    $model->status = "FILE DRAFT";
                }
                $model->created_by = $auth->username;
                $model->updated_by = $auth->username;
                $model->save();

                if ($request->file('file_draft')) {
                    $file = @$request->file('file_draft');
                    $path = public_path('download');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $model->id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);


                    $folderDrive = new GoogleDrive();
                    $file = $folderDrive->uploadFile($mediaUrl, $file_name, $model->campaign->name);

                    $model->file_draft = $file->getId();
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

            CampaignUser::whereIn("campaign_user_id", $campaign_user_ids)->update([
                'status' => $request->status,
                'updated_by' => $auth->username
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
