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

use App\Models\PointersOfMonth;
use App\Models\User;
use Closure;
use DB;
use Exception;

class PointersOfMonthController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }

    public function index(Request $request)
    {
        $checkPermission = $this->additional->checkPermission($request, 'PointersOfMonthController', 'method_read');
        if ($checkPermission) {
            $download = $request->download;
            $month_year = $request->month_year;
            $user_name = $request->user_name;
            $is_active = $request->is_active;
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

            $query = PointersOfMonth::with('user')->orderBy($sort_field, $sort_type);

            if ($month_year) {
                $like = "%{$month_year}%";
                $query = $query->where('month_year', 'LIKE', $like);
            }

            if ($user_name) {
                $query = $query->whereHas('user', function($q) use ($user_name) {
                    $q->where('name', 'LIKE', "%{$user_name}%");
                });
            }

            if ($is_active !== null && $is_active !== '') {
                $query = $query->where('is_active', $is_active);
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
        $sheet->setCellValue('B1', 'User Name');
        $sheet->setCellValue('C1', 'Month Year');
        $sheet->setCellValue('D1', 'Description');
        $sheet->setCellValue('E1', 'Custom Image');
        $sheet->setCellValue('F1', 'Is Active');
        $sheet->setCellValue('G1', 'Created By');
        $sheet->setCellValue('H1', 'Updated By');
        $sheet->setCellValue('I1', 'Created At');
        $sheet->setCellValue('J1', 'Updated At');
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);

        $x = 2;
        if (count($datas) > 0) {
            foreach ($datas as $data) {
                $sheet->setCellValue('A' . $x, @$data->id);
                $sheet->setCellValue('B' . $x, @$data->user->name);
                $sheet->setCellValue('C' . $x, @$data->formatted_month_year);
                $sheet->setCellValue('D' . $x, @$data->description);
                $sheet->setCellValue('E' . $x, @$data->custom_image);
                $sheet->setCellValue('F' . $x, @$data->is_active ? 'Active' : 'Inactive');
                $sheet->setCellValue('G' . $x, @$data->created_by);
                $sheet->setCellValue('H' . $x, @$data->updated_by);
                $sheet->setCellValue('I' . $x, @$data->created_at);
                $sheet->setCellValue('J' . $x, @$data->updated_at);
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

    public function detail(Request $request, $pointer_id)
    {
        $checkPermission = $this->additional->checkPermission($request, 'PointersOfMonthController', 'method_read');

        if ($checkPermission) {
            $pointerCheck = PointersOfMonth::with('user')->where("id", $pointer_id)->first();

            if ($pointerCheck) {
                return response()
                    ->json(['status' => 200, 'datas' => $pointerCheck, 'errors' => null])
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
        $is_active = $request->is_active;

        $query = PointersOfMonth::with('user');

        if ($is_active !== null && $is_active !== '') {
            $query->where('is_active', $is_active);
        }

        $response = $query->orderBy($sort_field, $sort_type)->get();

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }

    public function getCurrentPointer(Request $request)
    {
        // Get current active pointer of the month
        $currentPointer = PointersOfMonth::with('user')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->first();

        return response()
            ->json(['status' => 200, 'datas' => $currentPointer, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }

    public function store(Request $request)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'PointersOfMonthController', 'method_create');

        if ($checkPermission) {
            $validator = Validator::make($request->all(), [
                "user_id" => 'required|exists:users,user_id',
                "month_year" => 'required|date_format:Y-m',
                "description" => 'nullable|string|max:1000',
                'custom_image' => 'nullable|max:2000|mimes:jpg,jpeg,png,gif'
            ]);

            if ($validator->fails()) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => $validator->errors()])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            // Get user data to populate snapshot fields
            $user = User::where('user_id', $request->user_id)->first();
            if (!$user) {
                return response()
                    ->json(['status' => 422, 'datas' => null, 'errors' => ['user_id' => ['User not found']]])
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->setStatusCode(422);
            }

            // Deactivate all previous pointers (only one active at a time)
            PointersOfMonth::where('is_active', true)->update(['is_active' => false]);

            $model = new PointersOfMonth();
            $model->user_id = $request->user_id;
            $model->month_year = $request->month_year;
            $model->description = $request->description;
            
            // Populate user snapshot fields
            $model->user_points = $user->point ?? 0;
            $model->user_name = $user->name;
            $model->user_email = $user->email;
            $model->user_image = $user->image;
            
            $model->is_active = true; // New pointer is always active
            $model->created_by = $auth->username;
            $model->updated_by = $auth->username;
            $model->save();

            if ($request->file('custom_image')) {
                $file = @$request->file('custom_image');
                $path = public_path('pointers_of_month');
                if (!File::exists($path)) {
                    File::makeDirectory($path, 0755, true);
                }
                $file_name = $file->getClientOriginalName();
                $extension = explode('.', $file_name);
                $name = $model->id . "." . end($extension);
                $mediaUrl = $path . "/" . $name;
                if (File::exists($mediaUrl)) {
                    unlink($mediaUrl);
                }
                $file->move($path, $name);
                $model->custom_image = env("APP_URL")."pointers_of_month/".$name;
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

    public function update(Request $request, $pointer_id)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'PointersOfMonthController', 'method_update');

        if ($checkPermission) {
            $rules = [
                "user_id" => 'required|exists:users,user_id',
                "month_year" => 'required|date_format:Y-m',
                "description" => 'nullable|string|max:1000',
                'custom_image' => 'nullable|max:2000|mimes:jpg,jpeg,png,gif'
            ];

            if (!$request->file('custom_image')) {
                unset($rules['custom_image']);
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

            $model = PointersOfMonth::where("id", $pointer_id)->first();

            if ($model) {
                // Get user data to update snapshot fields if user changed
                if ($model->user_id != $request->user_id) {
                    $user = User::where('user_id', $request->user_id)->first();
                    if ($user) {
                        $model->user_points = $user->point ?? 0;
                        $model->user_name = $user->name;
                        $model->user_email = $user->email;
                        $model->user_image = $user->image;
                    }
                }

                // If this is being activated, deactivate others
                if ($request->is_active == true || $request->is_active == 1) {
                    PointersOfMonth::where('id', '!=', $pointer_id)->update(['is_active' => false]);
                    $model->is_active = true;
                }

                $model->user_id = $request->user_id;
                $model->month_year = $request->month_year;
                $model->description = $request->description;
                $model->updated_by = $auth->username;
                $model->updated_at = date('Y-m-d H:i:s');
                $model->save();

                if ($request->file('custom_image')) {
                    $file = @$request->file('custom_image');
                    $path = public_path('pointers_of_month');
                    if (!File::exists($path)) {
                        File::makeDirectory($path, 0755, true);
                    }
                    $file_name = $file->getClientOriginalName();
                    $extension = explode('.', $file_name);
                    $name = $model->id . "." . end($extension);
                    $mediaUrl = $path . "/" . $name;
                    if (File::exists($mediaUrl)) {
                        unlink($mediaUrl);
                    }
                    $file->move($path, $name);
                    $model->custom_image = env("APP_URL")."pointers_of_month/".$name;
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
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["pointer_id" => [$message]]])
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

    public function destroy(Request $request, $pointer_id)
    {
        $auth = $request->auth;
        $checkPermission = $this->additional->checkPermission($request, 'PointersOfMonthController', 'method_delete');

        if ($checkPermission) {
            $pointerCheck = PointersOfMonth::where("id", $pointer_id)->first();

            if ($pointerCheck) {
                try {
                    // Delete custom image file if exists
                    if ($pointerCheck->custom_image) {
                        $imagePath = public_path('pointers_of_month/' . basename($pointerCheck->custom_image));
                        if (File::exists($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                    
                    PointersOfMonth::where("id", $pointer_id)->delete();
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
                    ->json(['status' => 422, 'datas' => null, 'errors' => ["pointer_id" => [$message]]])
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

    // Get users for selection dropdown
    public function getUsers(Request $request)
    {
        $search = $request->search;
        $query = User::select('user_id as id', 'name', 'email', 'image');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('name', 'asc')->limit(50)->get();

        return response()
            ->json(['status' => 200, 'datas' => $users, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }

    // Public endpoint for getting current pointer and recent winners (no auth required)
    public function getPublicPointers(Request $request)
    {
        // Get current active pointer
        $currentPointer = PointersOfMonth::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->first();

        // Get recent pointers (last 6 months) for leaderboard
        $recentPointers = PointersOfMonth::where('is_active', false)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()
            ->json([
                'status' => 200, 
                'datas' => [
                    'current_pointer' => $currentPointer,
                    'recent_pointers' => $recentPointers
                ], 
                'errors' => null
            ])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }
}