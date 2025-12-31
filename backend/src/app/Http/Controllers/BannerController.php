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

use App\Models\Banner;
use Closure;
use DB;
use Exception;

class BannerController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $checkPermission = $this->additional->checkPermission($request, 'BannerController', 'method_read');
        if ($checkPermission) {
            $download = $request->download;
            $location = $request->location;
            // $image = $request->image;
            // $link = $request->link;
            $priority = $request->priority;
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

            $query = Banner::orderBy($sort_field, $sort_type);

            if ($location) {
                $like = "%{$location}%";
                $query = $query->where('location', 'LIKE', $like);
            }

            if ($priority) {
                $like = "%{$priority}%";
                $query = $query->where('priority', 'LIKE', $like);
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
        $sheet->setCellValue('B1', 'Location');
        $sheet->setCellValue('C1', 'Image');
        $sheet->setCellValue('D1', 'Link');
        $sheet->setCellValue('E1', 'Priority');
        $sheet->setCellValue('F1', 'Create By');
        $sheet->setCellValue('G1', 'Update By');
        $sheet->setCellValue('H1', 'Created At');
        $sheet->setCellValue('I1', 'Updated At');
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {

            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->location);
                $sheet->setCellValue('C' . $x, @$data->image);
                $sheet->setCellValue('D' . $x, @$data->link);
                $sheet->setCellValue('E' . $x, @$data->priority);
                $sheet->setCellValue('F' . $x, @$data->created_by);
                $sheet->setCellValue('G' . $x, @$data->updated_by);
                $sheet->setCellValue('H' . $x, @$data->created_at);
                $sheet->setCellValue('I' . $x, @$data->updated_at);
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


    public function detail(Request $request, $banner_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'BannerController', 'method_read');

        if ($checkPermission) {

            $roleCheck = Banner::where("id", $banner_id)->first();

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

        $sort_field = "id";
        $sort_type = "DESC";
        $location = $request->location; // Get location from query params

        // Start the query with your default priority condition
        $query = Banner::where("priority", 1);

        // Add the location filter if it exists in the request
        if ($location) {
            $query->where('location', 'LIKE', "%{$location}%");
        }

        $response = $query->orderBy($sort_field, $sort_type)->get();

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
        $checkPermission = $this->additional->checkPermission($request, 'BannerController', 'method_create');

        if ($checkPermission) {
            $validator = Validator::make($request->all(), [
                "location" => 'required|max:255',
                "link" => 'required|max:255',
                "priority" => 'required|integer',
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

            $model = new Banner();
            $model->location = $request->location;
            $model->link = $request->link;
            $model->priority = $request->priority;
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->save();

            if ($request->file('image')) {
                $file = @$request->file('image');
                $path = public_path('banner');
                $file_name = $file->getClientOriginalName();
                $extension = explode('.', $file_name);
                $name = $model->id . "." . end($extension);
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);
                $model->image = env("APP_URL")."banner/".$name;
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

    public function update(Request $request, $banner_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'BannerController', 'method_update');

        if ($checkPermission) {

            $rules = [
                "location" => 'required|max:255',
                "link" => 'required|max:255',
                "priority" => 'required|integer',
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

            $model = Banner::where("id", $banner_id)->first();

            if ($model) {
                $model->location = $request->location;
                $model->link = $request->link;
                $model->priority = $request->priority;
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                if ($request->file('image')) {
                    $file = @$request->file('image');
                    $path = public_path('banner');
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $model->id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $model->image = env("APP_URL")."banner/".$name;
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
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["banner_id" => [$message]]])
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


    public function destroy(Request $request, $banner_id)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'BannerController', 'method_delete');

        if ($checkPermission) {

            $roleCheck = Banner::where("id", $banner_id)->first();

            if ($roleCheck) {
                try {
                    Banner::where("id", $banner_id)->delete();
                } catch (Exception $e) {
                    // $message = response()->json($e->getMessage());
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
