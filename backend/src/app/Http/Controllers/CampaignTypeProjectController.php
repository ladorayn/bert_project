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

use App\Models\CampaignTypeProject;
use Closure;
use DB;
use Exception;

class CampaignTypeProjectController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
    }
    public function select(Request $request)
    {

        $sort_field = "id";
        $sort_type = "DESC";

        $query = CampaignTypeProject::with(["user","question"])->orderBy($sort_field, $sort_type);

        $response = $query->get();

        return response()
            ->json(['status' => 200, 'datas' => $response, 'errors' => null])
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->setStatusCode(200);
    }

}
