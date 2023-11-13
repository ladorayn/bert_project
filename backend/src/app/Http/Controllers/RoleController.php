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

use App\Models\Roles;
use App\Models\PermissionRole;


class RoleController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional           = new Additional;
    }

    public function index(Request $request)
    {
        $auth               = $request->auth;
        $permision_roles     = $request->auth->permision_role;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_read');

        if($checkPermission){

            $download				= $request->download;
            $name				    = $request->name;
            $description            = $request->description;
            $page        		    = $request->page;
            $create_by              = $request->create_by;
            $update_by        		= $request->update_by;
            $sort_field 			= "role_id";
            $sort_type 				= "DESC";

            $perPage        		= $request->limit;
            if(!$perPage){
                $perPage            = 10;
            }

            if($request->sort_type && $request->sort_type != 'none'){
                $sort_field 			= $request->sort_field;
                $sort_type 				= $request->sort_type;
            }

            $query =  Roles::orderBy($sort_field,$sort_type);
            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('name','LIKE', $like);
            }


            if ($description) {
                $like = "%{$description}%";
                $query = $query->where('description','LIKE', $like);
            }

            if ($create_by) {
                $like = "%{$create_by}%";
                $query = $query->where('create_by','LIKE', $like);
            }

            if ($update_by) {
                $like = "%{$update_by}%";
                $query = $query->where('update_by','LIKE', $like);
            }

            if($perPage < 0){
                $perPage =  $query->count();
            }

            if($download == "download"){
                $response    = $query->get();
                return $this->downloadData($response);
            }else{
                $response    = $query->paginate($perPage);

                return response()
                ->json(['status'=>200 ,'datas' => $response, 'errors' => null])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(200);

            }

        }else{
            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);
        }

    }

    private function downloadData($datas){
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $name           = uniqid().".xlsx";
        $file_path  	= storage_path('download') . '/' . $name;

        $spreadsheet    = new Spreadsheet();
        $sheet          = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Role ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Description');
        $sheet->setCellValue('D1', 'Create By');
        $sheet->setCellValue('E1', 'Update By');
        $sheet->setCellValue('F1', 'Created At');
        $sheet->setCellValue('G1', 'Updated At');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $x  = 2;
        if(count($datas) > 0){

            foreach($datas as $data){
                $sheet->setCellValue('A'.$x, @$data->role_id);
                $sheet->setCellValue('B'.$x, @$data->name);
                $sheet->setCellValue('C'.$x, @$data->description);
                $sheet->setCellValue('D'.$x, @$data->create_by);
                $sheet->setCellValue('E'.$x, @$data->update_by);
                $sheet->setCellValue('F'.$x, @$data->created_at);
                $sheet->setCellValue('G'.$x, @$data->updated_at);
                $x++;
            }
        }

		$writer = new Xlsx($spreadsheet);
		$writer->save($file_path);
		 $headers	= ['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment'];
		if (file_exists($file_path)) {
		  $file = file_get_contents($file_path);
		  $res = response($file, 200)->withHeaders(['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment;filename="'.$name.'"']);
		   register_shutdown_function('unlink', $file_path);
		   return $res;
		}else{
			return response()
					->json(['status'=>500 ,'datas' => null, 'errors' => ['role_id' => 'download file error']])
					->withHeaders([
						'Content-Type'          => 'application/json',
					  ])
					->setStatusCode(500);
		}

    }


    private function removeDuplicateObjects($array, $key) {
        $counts = array_count_values(array_column($array, $key));
        $uniqueArray = [];

        foreach ($array as $item) {
            if ($counts[$item[$key]] > 1) {
                $counts[$item[$key]]--;
            } else {
                $uniqueArray[] = $item;
            }
        }

        return $uniqueArray;
    }

    public function detail(Request $request,$role_id)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_read');

        if($checkPermission){


            $roleCheck = Roles::with(['permission_role.permission'])
                                      ->where("role_id" , $role_id)->first();

            if($roleCheck){

                return response()
                        ->json(['status'=>200 ,'datas' => $roleCheck, 'errors' => null])
                        ->withHeaders([
                            'Content-Type'          => 'application/json',
                        ])
                    ->setStatusCode(200);

            }else{

                $message = trans("translate.dataNotFound");
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["role_id" => [$message]]])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);

            }

        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }



    public function store(Request $request)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_create');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'name'          => 'required|without_spaces|max:255|unique:roles,name',
                'description'   => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $model              = new Roles();
            $model->name        = $request->name;
            $model->description = $request->description;
            $model->create_by   = $auth->username;
            $model->update_by   = $auth->username;
            $model->save();

            return response()
            ->json(['status'=>200 ,'datas' => ["role_id" => $model->role_id], 'errors' => null])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(200);


        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }

    public function storeMatrix(Request $request)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_create');

        if($checkPermission){

            $validator = Validator::make($request->all(), [
                'name'          => 'required|without_spaces|max:255|unique:roles,name',
                'description'   => 'required|max:255',

                'permission_role.*.permission_id'     => 'required|numeric',
                'permission_role.*.method_create'     => 'required|in:0,1',
                'permission_role.*.method_read'       => 'required|in:0,1',
                'permission_role.*.method_update'     => 'required|in:0,1',
                'permission_role.*.method_delete'     => 'required|in:0,1',
                'permission_role.*.method_upload'     => 'required|in:0,1',
                'permission_role.*.method_custom1'    => 'required|in:0,1',
                'permission_role.*.method_custom2'    => 'required|in:0,1',
                'permission_role.*.method_custom3'    => 'required|in:0,1',
                'permission_role.*.method_custom4'    => 'required|in:0,1',
                'permission_role.*.method_custom5'    => 'required|in:0,1',

            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $role              = new Roles();
            $role->name        = $request->name;
            $role->description = $request->description;
            $role->create_by   = $auth->username;
            $role->update_by   = $auth->username;
            $role->save();

            if($request->permission_role !== null){

                $uniqueData = $this->removeDuplicateObjects($request->permission_role, 'permission_id');

                foreach($uniqueData as $index => $row){
                    $permission_role                      = new PermissionRole();
                    $permission_role->permission_id       = $request->permission_role[$index]['permission_id'];
                    $permission_role->role_id             = $role->role_id;
                    $permission_role->method_read         = $request->permission_role[$index]['method_read'];
                    $permission_role->method_create       = $request->permission_role[$index]['method_create'];
                    $permission_role->method_update       = $request->permission_role[$index]['method_update'];
                    $permission_role->method_delete       = $request->permission_role[$index]['method_delete'];
                    $permission_role->method_upload       = $request->permission_role[$index]['method_upload'];
                    $permission_role->method_custom1      = $request->permission_role[$index]['method_custom1'];
                    $permission_role->method_custom2      = $request->permission_role[$index]['method_custom2'];
                    $permission_role->method_custom3      = $request->permission_role[$index]['method_custom3'];
                    $permission_role->method_custom4      = $request->permission_role[$index]['method_custom4'];
                    $permission_role->method_custom5      = $request->permission_role[$index]['method_custom5'];
                    $permission_role->create_by           = $auth->username;
                    $permission_role->update_by           = $auth->username;
                    $permission_role->save();
                }
            }

            return response()
            ->json(['status'=>200 ,'datas' => ["role_id" => $role->role_id], 'errors' => null])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(200);


        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }


    public function updateMatrix(Request $request, $role_id)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_create');

        if($checkPermission){

            $validator = Validator::make($request->all(), [
                'name'          => 'required|without_spaces|max:255|unique:roles,name,'.$role_id.',role_id',
                'description'   => 'required|max:255',

                'permission_role.*.permission_id'     => 'required|numeric',
                'permission_role.*.method_create'     => 'required|in:0,1',
                'permission_role.*.method_read'       => 'required|in:0,1',
                'permission_role.*.method_update'     => 'required|in:0,1',
                'permission_role.*.method_delete'     => 'required|in:0,1',
                'permission_role.*.method_upload'     => 'required|in:0,1',
                'permission_role.*.method_custom1'    => 'required|in:0,1',
                'permission_role.*.method_custom2'    => 'required|in:0,1',
                'permission_role.*.method_custom3'    => 'required|in:0,1',
                'permission_role.*.method_custom4'    => 'required|in:0,1',
                'permission_role.*.method_custom5'    => 'required|in:0,1',

            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            Roles::where("role_id" , $role_id)->update([
                "name"          => $request->name,
                "description"   => $request->description,
                "update_by"     => $auth->username,
                "updated_at"    => date('Y-m-d H:i:s')
            ]);

            PermissionRole::where('role_id','=',$role_id)->delete();
            if($request->permission_role !== null){
                // $uniqueData = $this->removeDuplicateObjects($request->permission_role, 'permission_id');
                // foreach($uniqueData as $index => $row){

                foreach($request->permission_role as $index => $row){
                    $permission_role                      = new PermissionRole();
                    $permission_role->permission_id       = $request->permission_role[$index]['permission_id'];
                    $permission_role->role_id             = $role_id;
                    $permission_role->method_read         = $request->permission_role[$index]['method_read'];
                    $permission_role->method_create       = $request->permission_role[$index]['method_create'];
                    $permission_role->method_update       = $request->permission_role[$index]['method_update'];
                    $permission_role->method_delete       = $request->permission_role[$index]['method_delete'];
                    $permission_role->method_upload       = $request->permission_role[$index]['method_upload'];
                    $permission_role->method_custom1      = $request->permission_role[$index]['method_custom1'];
                    $permission_role->method_custom2      = $request->permission_role[$index]['method_custom2'];
                    $permission_role->method_custom3      = $request->permission_role[$index]['method_custom3'];
                    $permission_role->method_custom4      = $request->permission_role[$index]['method_custom4'];
                    $permission_role->method_custom5      = $request->permission_role[$index]['method_custom5'];
                    $permission_role->create_by           = $auth->username;
                    $permission_role->update_by           = $auth->username;
                    $permission_role->save();
                }
            }

            $message = trans("translate.successfullyUpdate");
                return response()
                        ->json(['status'=>200 ,'datas' => ['messages' => $message], 'errors' => null])
                        ->withHeaders([
                            'Content-Type'          => 'application/json',
                        ])
                    ->setStatusCode(200);


        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }

    public function update(Request $request,$role_id)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_update');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'name'          => 'required|without_spaces|max:255|unique:roles,name,'.$role_id.',role_id',
                'description'   => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $roleCheck = Roles::where("role_id" , $role_id)->first();

            if($roleCheck){

                Roles::where("role_id" , $role_id)->update([
                    "name"          => $request->name,
                    "description"   => $request->description,
                    "update_by"     => $auth->username,
                    "updated_at"    => date('Y-m-d H:i:s')
                ]);

                $message = trans("translate.successfullyUpdate");
                return response()
                        ->json(['status'=>200 ,'datas' => ['messages' => $message], 'errors' => null])
                        ->withHeaders([
                            'Content-Type'          => 'application/json',
                        ])
                    ->setStatusCode(200);

            }else{

                $message = trans("translate.dataNotFound");
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["role_id" => [$message]]])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);

            }

        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }


    public function destroy(Request $request,$role_id)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_delete');

        if($checkPermission){


            $roleCheck = Roles::where("role_id" , $role_id)->first();

            if($roleCheck){
                PermissionRole::where('role_id','=',$role_id)->delete();
                Roles::where("role_id" , $role_id)->delete();
                $message = trans("translate.successfullyDelete");
                return response()
                        ->json(['status'=>200 ,'datas' => ['messages' => $message], 'errors' => null])
                        ->withHeaders([
                            'Content-Type'          => 'application/json',
                        ])
                    ->setStatusCode(200);

            }else{

                $message = trans("translate.dataNotFound");
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["user_id" => [$message]]])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);

            }

        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }


    public function upload(Request $request)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_upload');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'file'              => 'required|mimes:xlsx',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $document       = $request->file('file');
            $inputFileType  = IOFactory::identify($document);
            $reader         = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
            $spreadsheet    = $reader->load($document);
            $datas          = $spreadsheet->getActiveSheet()->toArray();

            $massData       = [];

            for($x=1;$x<count($datas);$x++){

                $massData[] = [
                    "name"          => $datas[$x][0],
                    "description"   => $datas[$x][1],
                    "create_by"     => $auth->username,
                    "update_by"     => $auth->username,
                    "created_at"    => date('Y-m-d H:i:s'),
                    "updated_at"    => date('Y-m-d H:i:s')
                ];

            }

            $validator = Validator::make($massData, [
                '*.name'          => 'required|without_spaces|max:255|unique:roles,name',
                '*.description'   => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $chuck  = array_chunk($massData, 500);
            for($x=0;$x<count($chuck);$x++){
                Roles::insert($chuck[$x]);
                usleep(1000);
            }


            $message = trans("translate.successfullyAdd");
            return response()
                    ->json(['status'=>200 ,'datas' => ['messages' => $message], 'errors' => null])
                    ->withHeaders([
                        'Content-Type'          => 'application/json',
                    ])
                ->setStatusCode(200);


        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }


    public function downloadTemplate(Request $request)
    {
        $auth               = $request->auth;

        $checkPermission    = $this->additional->checkPermission($request,'RoleController','method_custom1');

        if($checkPermission){


            $file_name  = "role_template.xlsx";
            $file_path  = storage_path('template') . '/' . $file_name;

            $file = file_get_contents($file_path);
            $res = response($file, 200)->withHeaders(['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment;filename="'.$file_name.'"']);
            return $res;

        }else{

            $message = trans("translate.forbiddenAccess");
            return response()
            ->json(['status'=>403 ,'datas' => null, 'errors' => ["messages" => $message]])
            ->withHeaders([
                'Content-Type'          => 'application/json',
            ])
            ->setStatusCode(403);

        }

    }



}
