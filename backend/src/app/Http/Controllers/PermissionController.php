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

use  App\Models\Permission;


class PermissionController extends Controller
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

        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_read');

        if($checkPermission){

            $download				= $request->download;
            $name				    = $request->name;
            $controller             = $request->controller;
            $page        		    = $request->page;
            $create_by              = $request->create_by;
            $update_by        		= $request->update_by;
            $sort_field 			= "permission_id";
            $sort_type 				= "DESC";

            $perPage        		= $request->limit;
            if(!$perPage){
                $perPage            = 10;
            }

            if($request->sort_type && $request->sort_type != 'none'){
                $sort_field 			= $request->sort_field;
                $sort_type 				= $request->sort_type;
            }

            $query =  Permission::orderBy($sort_field,$sort_type);
            if ($name) {
                $like = "%{$name}%";
                $query = $query->where('name','LIKE', $like);
            }


            if ($controller) {
                $like = "%{$controller}%";
                $query = $query->where('controller','LIKE', $like);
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
        $sheet->setCellValue('C1', 'Controller');
        $sheet->setCellValue('D1', 'Create By');
        $sheet->setCellValue('E1', 'Update By');
        $sheet->setCellValue('F1', 'Created At');
        $sheet->setCellValue('G1', 'Updated At');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);

        $x  = 2;
        if(count($datas) > 0){

            foreach($datas as $data){
                $sheet->setCellValue('A'.$x, @$data->permission_id);
                $sheet->setCellValue('B'.$x, @$data->name);
                $sheet->setCellValue('C'.$x, @$data->controller);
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
					->json(['status'=>500 ,'datas' => null, 'errors' => ['permission_id' => 'download file error']])
					->withHeaders([
						'Content-Type'          => 'application/json',
					  ])
					->setStatusCode(500);
		}


    }


    public function detail(Request $request,$permission_id)
    {
        $auth               = $request->auth;


        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_read');

        if($checkPermission){


            $roleCheck = Permission::where("permission_id" , $permission_id)->first();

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
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["permission_id" => [$message]]])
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


        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_create');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'controller'    => 'required|without_spaces|max:255|unique:permissions,controller',
                'name'          => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $model              = new Permission();
            $model->name        = $request->name;
            $model->controller  = $request->controller;
            $model->create_by   = $auth->username;
            $model->update_by   = $auth->username;
            $model->save();

            return response()
            ->json(['status'=>200 ,'datas' => ["permission_id" => $model->permission_id], 'errors' => null])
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


    public function update(Request $request,$permission_id)
    {
        $auth               = $request->auth;


        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_update');

        if($checkPermission){


            $validator = Validator::make($request->all(), [
                'controller'    => 'required|without_spaces|max:255|unique:permissions,controller,'.$permission_id.',permission_id',
                'name'          => 'required|max:255',
            ]);


            if ($validator->fails()) {
                return response()
                ->json(['status'=>422 ,'datas' => null, 'errors' => $validator->errors()])
                ->withHeaders([
                    'Content-Type'          => 'application/json',
                ])
                ->setStatusCode(422);
            }

            $roleCheck = Permission::where("permission_id" , $permission_id)->first();

            if($roleCheck){

                Permission::where("permission_id" , $permission_id)->update([
                    "name"          => $request->name,
                    "controller"    => $request->controller,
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
                ->json(['status'=>422 ,'datas' => null, 'errors' => ["permission_id" => [$message]]])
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


    public function destroy(Request $request,$permission_id)
    {
        $auth               = $request->auth;


        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_delete');

        if($checkPermission){


            $roleCheck = Permission::where("permission_id" , $permission_id)->first();

            if($roleCheck){
                Permission::where("permission_id" , $permission_id)->delete();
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


        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_upload');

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
                    "controller"    => $datas[$x][1],
                    "create_by"     => $auth->username,
                    "update_by"     => $auth->username,
                    "created_at"    => date('Y-m-d H:i:s'),
                    "updated_at"    => date('Y-m-d H:i:s')
                ];

            }

            $validator = Validator::make($massData, [
                '*.name'        => 'required|max:255',
                '*.controller'  => 'required|without_spaces|max:255|unique:permissions,controller',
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
                Permission::insert($chuck[$x]);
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


        $checkPermission    = $this->additional->checkPermission($request,'PermissionController','method_custom1');

        if($checkPermission){


            $file_name  = "permission_template.xlsx";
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
