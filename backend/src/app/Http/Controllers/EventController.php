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

use App\Models\Event;
use Closure;
use DB;
use Exception;

class EventController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'EventController', 'method_read');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeController', 'method_read');
        if ($checkPermission || $checkPermission2) {
            $download = $request->download;
            $source = $request->source;
            $date = $request->date?$request->date:'null';
            $name = $request->name;
            $point = $request->point;
            $start_date = $request->start_date;
            $end_date = $request->end_date;
            $type = $request->type;
            $id_type = $request->id_type;
            $community = $request->community;
            $page = $request->page;
            $created_by = $request->created_by;
            $updated_by = $request->updated_by;
            $sort_field = "id";
            $sort_type = "DESC";
            $perPage = $request->limit;
            $dateNow = date('Y-m-d');

            if (!$perPage) {
                $perPage = 30;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = Event::select("event.*", "event_type.type", "community.community")
                ->leftJoin("community", "community.id", "=", "event.community_id")
                ->leftJoin("event_type", "event_type.id", "=", "event.id_type")
                ->orderBy($sort_field, $sort_type);

            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('name', 'LIKE', $like);
            }

            if($source && $source == "user"){
                $query = $query->where('event.community_id', '=', $auth->community_id)
                            ->where('event.start_date', '<=', $dateNow)
                            ->where('event.end_date', '>=', $dateNow);
            }

            if ($point) {
                $like = "%{$point}%";
                $query = $query->where('point', 'LIKE', $like);
            }

            if ($start_date) {
                $like = "%{$start_date}%";
                $query = $query->where('start_date', 'LIKE', $like);
            }

            if ($end_date) {
                $like = "%{$end_date}%";
                $query = $query->where('end_date', 'LIKE', $like);
            }

            if ($community) {
                $like = "%{$community}%";
                $query = $query->where('community.community', 'LIKE', $like);
            }

            if ($id_type) {
                $query = $query->where('event.id_type', '=', $id_type);
            }

            if ($type) {
                $like = "%{$type}%";
                $query = $query->where('event_type.type', 'LIKE', $like);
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

            if($checkPermission2){
                $query = $query->where('is_employee', 1);
            }else{
                $query = $query->where('is_employee', 0);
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
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Point');
        $sheet->setCellValue('D1', 'Start Date');
        $sheet->setCellValue('E1', 'End Date');
        $sheet->setCellValue('F1', 'Type');
        $sheet->setCellValue('G1', 'Community');
        $sheet->setCellValue('H1', 'Create By');
        $sheet->setCellValue('I1', 'Update By');
        $sheet->setCellValue('J1', 'Created At');
        $sheet->setCellValue('K1', 'Updated At');
        $sheet->getStyle('A1:K1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {

            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->name);
                $sheet->setCellValue('C' . $x, @$data->point);
                $sheet->setCellValue('D' . $x, @$data->start_date);
                $sheet->setCellValue('E' . $x, @$data->end_date);
                $sheet->setCellValue('F' . $x, @$data->type);
                $sheet->setCellValue('G' . $x, @$data->community);
                $sheet->setCellValue('H' . $x, @$data->created_by);
                $sheet->setCellValue('I' . $x, @$data->updated_by);
                $sheet->setCellValue('J' . $x, @$data->created_at);
                $sheet->setCellValue('K' . $x, @$data->updated_at);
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


    public function detail(Request $request, $event_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'EventController', 'method_read');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeController', 'method_read');
        if ($checkPermission || $checkPermission2) {

            $roleCheck = Event::with(["community", "type"])->where("id", $event_id)->first();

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
        $checkPermission = $this->additional->checkPermission($request, 'EventController', 'method_read');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeController', 'method_read');
        if ($checkPermission || $checkPermission2) {

            if($checkPermission2){
                $response = Event::select('name')->where('is_employee', 1)->get();
            }else{
                $response = Event::select('name')->where('is_employee', 0)->get();
            }


            if ($response) {

                return response()
                    ->json(['status' => 200, 'datas' => $response, 'errors' => null])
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
        $checkPermission = $this->additional->checkPermission($request, 'EventController', 'method_create');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeController', 'method_create');
        if ($checkPermission || $checkPermission2) {
            $validator = Validator::make($request->all(), [
                "name" => 'required|max:255',
                "point" => 'required|integer',
                "start_date" => 'required|date',
                "end_date" => 'required|date',
                'id_type' => 'required|integer',
                'community_id' => 'required|integer',
                'deskripsi' => 'required|max:2000',
            ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = new Event();
            $model->name = $request->name;
            $model->point = $request->point;
            $model->start_date = $request->start_date;
            $model->end_date = $request->end_date;
            $model->id_type = $request->id_type;
            $model->community_id = $request->community_id;
            $model->deskripsi = $request->deskripsi;
            $model->is_employee = $checkPermission2?1:0;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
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


    public function update(Request $request, $event_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'EventController', 'method_update');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeController', 'method_update');
        if ($checkPermission || $checkPermission2) {

            $validator = Validator::make($request->all(), [
                "name" => 'required|max:255',
                "point" => 'required|integer',
                "start_date" => 'required|date',
                "end_date" => 'required|date',
                'id_type' => 'required|integer',
                'community_id' => 'required|integer',
                'deskripsi' => 'required|max:2000',
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = Event::where("id", $event_id)->first();

            if ($model) {
                $model->name = $request->name;
                $model->point = $request->point;
                $model->start_date = $request->start_date;
                $model->end_date = $request->end_date;
                $model->id_type = $request->id_type;
                $model->community_id = $request->community_id;
                $model->deskripsi = $request->deskripsi;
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
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["event_id" => [$message]]])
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


    public function destroy(Request $request, $event_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'EventController', 'method_delete');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeController', 'method_delete');

        if ($checkPermission || $checkPermission2) {

            $roleCheck = Event::where("id", $event_id)->first();

            if ($roleCheck) {
                try {
                    Event::where("id", $event_id)->delete();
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
