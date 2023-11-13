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

use  App\Models\PermissionRole;


class PermissionRoleController extends Controller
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

        $checkPermission    = $this->additional->checkPermission($request,'PermissionRoleController','method_read');

        if($checkPermission){

            $download				= $request->download;
            $role_name   		    = $request->role_name;
            $role_description	    = $request->role_description;
            $permission_controller  = $request->permission_controller;
            $permission_name        = $request->permission_name;
            $page        		    = $request->page;
            $create_by              = $request->create_by;
            $update_by        		= $request->update_by;
            $sort_field 			= "permission_role_id";
            $sort_type 				= "DESC";

            $perPage        		= $request->limit;
            if(!$perPage){
                $perPage            = 10;
            }

            $query =  PermissionRole::with(["role","permission"])->orderBy($sort_field,$sort_type);

            if($request->sort_type && $request->sort_type != 'none'){
                $sort_field 			= $request->sort_field;
                $sort_type 				= $request->sort_type;
            }

            $query = PermissionRole::join('roles', 'roles.role_id', '=', 'permission_role.role_id')
                                    ->join('permissions', 'permissions.permission_id', '=', 'permission_role.permission_id')
                                    ->select (
                                        'permission_role.*',
                                        'roles.name as role_name','roles.description as role_description',
                                        'permissions.name as permission_name','permissions.controller as permission_controller',
                                    );

            if($request->sort_field == "role_name" && $request->sort_type != 'none'){
                $query->orderBy('roles.name', $sort_type);
            } elseif($request->sort_field == "role_name" && $request->sort_type != 'none') {
                $query->orderBy('roles.description', $sort_type);
            } elseif($request->sort_field == "permission_name" && $request->sort_type != 'none') {
                $query->orderBy('permissions.name', $sort_type);
            } elseif($request->sort_field == "permission_controller" && $request->sort_type != 'none') {
                $query->orderBy('permissions.controller', $sort_type);
            } else{
                $query->orderBy($sort_field,$sort_type);
            }


            if ($role_name) {
                $like = "%{$role_name}%";
                $query->whereHas('role',function($q) use ($like){
                    return $q->where('roles.name','LIKE',$like);
                });
            }


            if ($role_description) {
                $like = "%{$role_description}%";
                $query->whereHas('role',function($q) use ($like){
                    return $q->where('roles.description','LIKE',$like);
                });
            }


            if ($permission_name) {
                $like = "%{$permission_name}%";
                $query->whereHas('permission',function($q) use ($like){
                    return $q->where('permissions.name','LIKE',$like);
                });
            }


            if ($permission_controller) {
                $like = "%{$permission_controller}%";
                $query->whereHas('permission',function($q) use ($like){
                    return $q->where('permissions.controller','LIKE',$like);
                });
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
        $sheet->setCellValue('A1', 'permission role id');
        $sheet->setCellValue('B1', 'role code');
        $sheet->setCellValue('C1', 'role description');
        $sheet->setCellValue('D1', 'permission name');
        $sheet->setCellValue('E1', 'permission controller');
        $sheet->setCellValue('F1', 'method create');
        $sheet->setCellValue('G1', 'method read');
        $sheet->setCellValue('H1', 'method update');
        $sheet->setCellValue('I1', 'method delete');
        $sheet->setCellValue('J1', 'method upload');
        $sheet->setCellValue('K1', 'method custom1');
        $sheet->setCellValue('L1', 'method custom2');
        $sheet->setCellValue('M1', 'method custom3');
        $sheet->setCellValue('N1', 'method custom4');
        $sheet->setCellValue('O1', 'method custom5');
        $sheet->setCellValue('P1', 'create by');
        $sheet->setCellValue('Q1', 'update by');
        $sheet->setCellValue('R1', 'created at');
        $sheet->setCellValue('S1', 'updated at');
        $sheet->getStyle('A1:S1')->getFont()->setBold(true);

        $x  = 2;
        if(count($datas) > 0){

            foreach($datas as $data){

                $method_create = "false";
                if($data->method_create){
                    $method_create = "true";
                }

                $method_read = "false";
                if($data->method_read){
                    $method_read = "true";
                }

                $method_update = "false";
                if($data->method_update){
                    $method_update = "true";
                }

                $method_delete = "false";
                if($data->method_delete){
                    $method_delete = "true";
                }

                $method_upload = "false";
                if($data->method_upload){
                    $method_upload = "true";
                }

                $method_custom1 = "false";
                if($data->method_custom1){
                    $method_custom1 = "true";
                }

                $method_custom2 = "false";
                if($data->method_custom2){
                    $method_custom2 = "true";
                }

                $method_custom3 = "false";
                if($data->method_custom3){
                    $method_custom3 = "true";
                }

                $method_custom4 = "false";
                if($data->method_custom4){
                    $method_custom4 = "true";
                }

                $method_custom5 = "false";
                if($data->method_custom5){
                    $method_custom5 = "true";
                }

                $sheet->setCellValue('A'.$x, @$data->permission_role_id);
                $sheet->setCellValue('B'.$x, @$data->role->name);
                $sheet->setCellValue('C'.$x, @$data->role->description);
                $sheet->setCellValue('D'.$x, @$data->permission->name);
                $sheet->setCellValue('E'.$x, @$data->permission->controller);
                $sheet->setCellValue('F'.$x, @$method_create);
                $sheet->setCellValue('G'.$x, @$method_read);
                $sheet->setCellValue('H'.$x, @$method_update);
                $sheet->setCellValue('I'.$x, @$method_delete);
                $sheet->setCellValue('J'.$x, @$method_upload);
                $sheet->setCellValue('K'.$x, @$method_custom1);
                $sheet->setCellValue('L'.$x, @$method_custom2);
                $sheet->setCellValue('M'.$x, @$method_custom3);
                $sheet->setCellValue('N'.$x, @$method_custom4);
                $sheet->setCellValue('O'.$x, @$method_custom5);
                $sheet->setCellValue('P'.$x, @$data->create_by);
                $sheet->setCellValue('Q'.$x, @$data->update_by);
                $sheet->setCellValue('R'.$x, @$data->created_at);
                $sheet->setCellValue('S'.$x, @$data->updated_at);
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
					->json(['status'=>500 ,'datas' => null, 'errors' => ['permission_role_id' => 'download file error']])
					->withHeaders([
						'Content-Type'          => 'application/json',
					  ])
					->setStatusCode(500);
		}
    }


    public function detail(Request $request,$permission_role_id)
    {
        $auth               = $request->auth;

        $permision_roles    = $request->auth->permision_role;

        $checkPermission    = $this->additional->checkPermission($request,'PermissionRoleController','method_read');

        if($checkPermission){

            $roleCheck = PermissionRole::with(["role","permission"])->where("permission_role_id" , $permission_role_id)->first();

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
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["permission_role_id" => [$message]]])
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


        $checkPermission    = $this->additional->checkPermission($request,'PermissionRoleController','method_create');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'permission_id'     => 'required|numeric',
                'role_id'           => 'required|numeric',
                'method_create'     => 'required|in:0,1',
                'method_read'       => 'required|in:0,1',
                'method_update'     => 'required|in:0,1',
                'method_delete'     => 'required|in:0,1',
                'method_upload'     => 'required|in:0,1',
                'method_custom1'    => 'required|in:0,1',
                'method_custom2'    => 'required|in:0,1',
                'method_custom3'    => 'required|in:0,1',
                'method_custom4'    => 'required|in:0,1',
                'method_custom5'    => 'required|in:0,1',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $check   = PermissionRole::where([["permission_id",$request->permission_id],["role_id",$request->role_id]])->first();
            if($check){

                $message = trans("translate.duplicateData");
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["messages" => $message]])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);

            }else{

                $model                      = new PermissionRole();
                $model->permission_id       = $request->permission_id;
                $model->role_id             = $request->role_id;
                $model->method_read         = $request->method_read;
                $model->method_create       = $request->method_create;
                $model->method_update       = $request->method_update;
                $model->method_delete       = $request->method_delete;
                $model->method_upload       = $request->method_upload;
                $model->method_custom1      = $request->method_custom1;
                $model->method_custom2      = $request->method_custom2;
                $model->method_custom3      = $request->method_custom3;
                $model->method_custom4      = $request->method_custom4;
                $model->method_custom5      = $request->method_custom5;
                $model->create_by           = $auth->username;
                $model->update_by           = $auth->username;
                $model->save();

                return response()
                ->json(['status'=>200 ,'datas' => ["permission_role_id" => $model->permission_role_id], 'errors' => null])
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


    public function update(Request $request,$permission_role_id)
    {
        $auth               = $request->auth;


        $checkPermission    = $this->additional->checkPermission($request,'PermissionRoleController','method_update');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'permission_id'     => 'required|numeric',
                'role_id'           => 'required|numeric',
                'method_create'     => 'required|in:0,1',
                'method_read'       => 'required|in:0,1',
                'method_update'     => 'required|in:0,1',
                'method_delete'     => 'required|in:0,1',
                'method_upload'     => 'required|in:0,1',
                'method_custom1'    => 'required|in:0,1',
                'method_custom2'    => 'required|in:0,1',
                'method_custom3'    => 'required|in:0,1',
                'method_custom4'    => 'required|in:0,1',
                'method_custom5'    => 'required|in:0,1',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $check = PermissionRole::where("permission_role_id" , $permission_role_id)->first();

            if($check){

                $checkNoData = PermissionRole::where([["permission_role_id", "!=" , $permission_role_id],["permission_id",$request->permission_id],["role_id",$request->role_id]])->first();

                if($checkNoData){

                    $message = trans("translate.duplicateData");
                    return response()
                    ->json(['status'=>422 ,'datas' => null, 'errors' => ["messages" => $message]])
                    ->withHeaders([
                        'Content-Type'          => 'application/json',
                    ])
                    ->setStatusCode(422);

                }else{

                    PermissionRole::where("permission_role_id" , $permission_role_id)->update([
                        "permission_id"         => $request->permission_id,
                        "role_id"               => $request->role_id,
                        "method_create"         => $request->method_create,
                        "method_read"           => $request->method_read,
                        "method_update"         => $request->method_update,
                        "method_delete"         => $request->method_delete,
                        "method_upload"         => $request->method_upload,
                        "method_custom1"        => $request->method_custom1,
                        "method_custom2"        => $request->method_custom2,
                        "method_custom3"        => $request->method_custom3,
                        "method_custom4"        => $request->method_custom4,
                        "method_custom5"        => $request->method_custom5,
                        "update_by"             => $auth->username,
                        "updated_at"            => date('Y-m-d H:i:s')
                    ]);

                    $message = trans("translate.successfullyUpdate");
                    return response()
                            ->json(['status'=>200 ,'datas' => ['messages' => $message], 'errors' => null])
                            ->withHeaders([
                                'Content-Type'          => 'application/json',
                            ])
                        ->setStatusCode(200);

                }

            }else{

                $message = trans("translate.dataNotFound");
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["permission_role_id" => [$message]]])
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


    public function destroy(Request $request,$permission_role_id)
    {
        $auth               = $request->auth;


        $checkPermission    = $this->additional->checkPermission($request,'PermissionRoleController','method_delete');

        if($checkPermission){


            $roleCheck = PermissionRole::where("permission_role_id" , $permission_role_id)->first();

            if($roleCheck){
                PermissionRole::where("permission_role_id" , $permission_role_id)->delete();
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


}
