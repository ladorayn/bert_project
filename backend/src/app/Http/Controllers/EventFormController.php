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

use App\Models\EventForm;
use App\Models\Event;
use App\Models\EventType;
use App\Models\User;
use App\Models\Community;
use Closure;
use DB;
use Exception;

class EventFormController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_read');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_read');
        if ($checkPermission || $checkPermission2) {
            $download = $request->download;
            $event = urldecode($request->event);
            $id_user = $request->id_user;
            $date = $request->date;
            $status = $request->status;
            $point = $request->point;
            $link_upload = $request->link_upload;
            $username = $request->username;
            $community = $request->community;
            $community_base = $request->community_base;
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

            $query = EventForm::with(["user"])->select("event_form.*", "event.name as event", "c.community","b.community as community_base")
                ->leftJoin("event", "event.id", "=", "event_form.id_event")
                ->leftJoin("community as c", "c.id", "=", "event_form.community_id")
                ->leftJoin("community as b", "b.id", "=", "event_form.community_base")
                ->where("event_form.status","pending")
                ->orderBy($sort_field, $sort_type);



            if ($event) {
                $data = urldecode($event);
                $query = $query->where('event.name',$data);
            }

            if ($id_user) {
                $like = "%{$id_user}%";
                $query = $query->where('id_user', 'LIKE', $like);
            }

            if ($community_base) {
                $like = "%{$community_base}%";
                $query = $query->where('b.community', 'like', $like);
            }

            if ($date) {
                $like = "%{$date}%";
                $query = $query->where('date', 'LIKE', $like);
            }

            if ($status) {
                $like = "{$status}%";
                $query = $query->where('status', 'LIKE', $like);
            }

            if ($point) {
                $like = "%{$point}%";
                $query = $query->where('point', 'LIKE', $like);
            }

            if ($link_upload) {
                $like = "%{$link_upload}%";
                $query = $query->where('a', 'LIKE', $like);
            }

            if ($username) {
                $like = "%{$username}%";
                $query = $query->where('username', 'LIKE', $like);
            }


            if ($community) {
                $like = "%{$community}%";
                $query = $query->where('c.community', 'LIKE', $like);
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
                $query = $query->where('event_form.is_employee', 1);
            }else{
                $query = $query->where('event_form.is_employee', 0);
            }

            // $sql = $query->toSql();

            // // Ambil parameter yang akan di-bind
            // $bindings = $query->getBindings();

            // // Debug SQL lengkap dengan nilai bind-nya
            // $fullSql = vsprintf(str_replace('?', '%s', $sql), $bindings);

            // dd($fullSql);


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

        $sort_field = "id";
        $sort_type = "DESC";

        $query = EventForm::with(["event.type","user"])->where("id_user", $auth->user_id)->orderBy($sort_field, $sort_type);

        $response = $query->get();

        if(count($response)==0){
            $response = null;
        }

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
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
        $sheet->setCellValue('B1', 'Event');
        $sheet->setCellValue('C1', 'User');
        $sheet->setCellValue('D1', 'Username');
        $sheet->setCellValue('E1', 'Community');
        $sheet->setCellValue('F1', 'Community Base');
        $sheet->setCellValue('G1', 'Date');
        $sheet->setCellValue('H1', 'Image');
        $sheet->setCellValue('I1', 'Statue');
        $sheet->setCellValue('J1', 'Point');
        $sheet->setCellValue('K1', 'Link Upload');
        $sheet->setCellValue('L1', 'Create By');
        $sheet->setCellValue('M1', 'Update By');
        $sheet->setCellValue('N1', 'Created At');
        $sheet->setCellValue('O1', 'Updated At');
        $sheet->getStyle('A1:O1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {
            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->event);
                $sheet->setCellValue('C' . $x, @$data->user->name);
                $sheet->setCellValue('D' . $x, @$data->username);
                $sheet->setCellValue('E' . $x, @$data->community);
                $sheet->setCellValue('F' . $x, @$data->community_base);
                $sheet->setCellValue('G' . $x, @$data->date);
                $sheet->setCellValue('H' . $x, @$data->image);
                $sheet->setCellValue('I' . $x, @$data->status);
                $sheet->setCellValue('J' . $x, @$data->point);
                $sheet->setCellValue('K' . $x, @$data->link_upload);
                $sheet->setCellValue('L' . $x, @$data->created_by);
                $sheet->setCellValue('M' . $x, @$data->updated_by);
                $sheet->setCellValue('N' . $x, @$data->created_at);
                $sheet->setCellValue('O' . $x, @$data->updated_at);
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


    public function detail(Request $request, $event_form_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_read');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_read');
        if ($checkPermission || $checkPermission2) {

            $roleCheck = EventForm::with(["community", "user", "event"])->where("id", $event_form_id)->first();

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
        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_create');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_create');
        if ($checkPermission || $checkPermission2) {

            $rules = [
                "id_event" => 'required|integer',
                // "id_user" => 'required|integer',
                // "username" => 'required|max:',
                "date" => 'required|date',
                'image' => 'max:10000|mimes:jpg,jpeg,png,gif,webp'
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

            $id_event = $request->id_event;
            $event = Event::where("id", $id_event)->first();

            $model = new EventForm();
            $model->id_event = $id_event;
            $model->id_user = $auth->user_id;
            if($request->community && $request->community <> "undefined"){
                $check = Community::where('community',$request->community)->first();
                $model->community_id = $check->id;
            }else{
                $model->community_id = $auth->community_id;
            }
            $model->community_base = $auth->community_id;
            $model->username = $request->username;
            $model->date = $request->date;
            $model->status = "pending";
            $model->point = $event->point;
            $model->link_upload = $request->link_upload;
            $model->is_employee = $checkPermission2?1:0;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;

            $model->event = $event->name;
            $EventType = EventType::where("id", $event->id_type)->first();
            $model->type = $EventType->type;
            $model->save();

            if ($request->file('image')) {
                $file = @$request->file('image');
                $path = public_path('event');
                $file_name = $file->getClientOriginalName();
                $extension = explode('.', $file_name);
                $name = $model->id . "." . end($extension);
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);
                $model->image = env('APP_URL')."event/".$name;
                // $model->link_upload = $mediaUrl;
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


    public function update(Request $request, $event_form_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_update');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_update');
        if ($checkPermission || $checkPermission2) {

            $validator = Validator::make($request->all(), [
                "status" => "in:valid,invalid"
            ]);


            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            $model = EventForm::where("id", $event_form_id)->first();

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
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["event_form_id" => [$message]]])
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

        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_update');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_update');
        if ($checkPermission || $checkPermission2) {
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
                $model = EventForm::where("id", $ids[$x])->first();
                $model->status = "valid";
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                $user = User::where('user_id', $model->id_user)->first();
                $user->point = $user->point + $model->point;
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

        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_update');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_update');
        if ($checkPermission || $checkPermission2) {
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
                $model = EventForm::where("id", $ids[$x])->first();
                $statusOld = $model->status;
                $model->status = "invalid";
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                $user = User::where('user_id', $model->id_user)->first();
                if($statusOld == "valid"){
                    $user->point = $user->point - $model->point;
                    $user->save();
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
    public function destroy(Request $request, $event_form_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'EventFormController', 'method_delete');
        $checkPermission2 = $this->additional->checkPermission($request, 'EventEmployeeFormController', 'method_delete');
        if ($checkPermission || $checkPermission2) {

            $roleCheck = EventForm::where("id", $event_form_id)->first();

            if ($roleCheck) {
                try {
                    EventForm::where("id", $event_form_id)->delete();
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
