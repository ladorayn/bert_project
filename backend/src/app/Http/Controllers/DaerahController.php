<?php

namespace App\Http\Controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Mail;
use Ramsey\Uuid\Uuid;

use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\Client as Client;
use GuzzleHttp\Exception\ClientErrorResponseException;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\RequestInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

use Illuminate\Support\Facades\File;

use App\Http\Controllers\AdditionalController as Additional;

use App\Models\Daerah;
use App\Models\DaerahProvinsi;
use App\Models\DaerahKota;
use App\Models\DaerahKecamatan;
use App\Models\DaerahKelurahan;
use App\Models\DaerahTps;
use Closure;
use DB;
use Exception;

class DaerahController extends Controller
{
    protected $additional;

    public function __construct()
    {
        $this->additional = new Additional;
        $this->client = new Client();
    }

    public function getProvinsi()
    {
        $url = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/0.json';

        $response = $this->client->request('GET', $url, [
            'headers' => [
                'Content-Type' => 'application/json',
                //'AppToken'          => $this->token
            ]
        ]);

        $decode = json_decode($response->getBody(), TRUE);

        foreach ($decode as $raw) {
            $model = new DaerahProvinsi();
            $model->nama = $raw['nama'];
            $model->kode = $raw['kode'];
            $model->save();
        }

    }

    public function getKota()
    {
        $data = DaerahProvinsi::whereNull('bawah')->get();

        foreach ($data as $raw) {

            $provinsi = $raw->kode;
            $url = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/' . $provinsi . '.json';
            $response = $this->client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $decode = json_decode($response->getBody(), TRUE);

            foreach ($decode as $rows) {
                $massData[] = [
                    "parent" => $provinsi,
                    "nama" => $rows['nama'],
                    "kode" => $rows['kode'],

                ];
            }

            DaerahKota::where('parent', $provinsi)->delete();
            $chuck = array_chunk($massData, 500);
            for ($x = 0; $x < count($chuck); $x++) {
                DaerahKota::insert($chuck[$x]);
                usleep(1000);
            }

            $massData = [];

            $jumlah = count($decode);
            DaerahProvinsi::where('id', $raw->id)->update([
                "bawah" => $jumlah
            ]);

        }

    }

    public function getKecamatan()
    {
        $data = DaerahKota::whereNull('bawah')->get();

        foreach ($data as $raw) {

            $provinsi = $raw->parent;
            $kota = $raw->kode;
            $url = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/' . $provinsi . '/' . $kota . '.json';
            $response = $this->client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $decode = json_decode($response->getBody(), TRUE);

            foreach ($decode as $rows) {
                $massData[] = [
                    "parent" => $kota,
                    "nama" => $rows['nama'],
                    "kode" => $rows['kode'],
                ];
            }

            DaerahKecamatan::where('parent', $kota)->delete();
            $chuck = array_chunk($massData, 500);
            for ($x = 0; $x < count($chuck); $x++) {
                DaerahKecamatan::insert($chuck[$x]);
                usleep(1000);
            }

            $massData = [];

            $jumlah = count($decode);
            DaerahKota::where('id', $raw->id)->update([
                "bawah" => $jumlah
            ]);

        }

    }

    public function getKelurahan()
    {
        $data = DaerahKecamatan::whereNull('bawah')->get();

        foreach ($data as $raw) {

            $provinsi = substr($raw->parent, 0, 2);
            $kota = $raw->parent;
            $kecamatan = $raw->kode;
            $url = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/' . $provinsi . '/' . $kota . '/' . $kecamatan . '.json';
            // dd($url);
            $response = $this->client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $decode = json_decode($response->getBody(), TRUE);

            foreach ($decode as $rows) {
                $massData[] = [
                    "parent" => $kecamatan,
                    "nama" => $rows['nama'],
                    "kode" => $rows['kode'],
                ];
            }

            DaerahKelurahan::where('parent', $kecamatan)->delete();
            $chuck = array_chunk($massData, 500);
            for ($x = 0; $x < count($chuck); $x++) {
                DaerahKelurahan::insert($chuck[$x]);
                usleep(1000);
            }

            $massData = [];

            $jumlah = count($decode);
            DaerahKecamatan::where('id', $raw->id)->update([
                "bawah" => $jumlah
            ]);

        }

    }

    public function getTps()
    {

        $data = DaerahKelurahan::whereNull('bawah')->limit(2000)->get();

        foreach ($data as $raw) {

            $provinsi = substr($raw->parent, 0, 2);
            $kota = substr($raw->parent, 0, 4);
            $kecamatan = $raw->parent;
            $kelurahan = $raw->kode;
            $url = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/' . $provinsi . '/' . $kota . '/' . $kecamatan . '/' . $kelurahan . '.json';
            // dd($url);
            $response = $this->client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $decode = json_decode($response->getBody(), TRUE);

            foreach ($decode as $rows) {
                $massData[] = [
                    "parent" => $kelurahan,
                    "nama" => $rows['nama'],
                    "kode" => $rows['kode'],
                ];
            }

            DaerahTps::where('parent', $kelurahan)->delete();
            $chuck = array_chunk($massData, 500);
            for ($x = 0; $x < count($chuck); $x++) {
                DaerahTps::insert($chuck[$x]);
                usleep(1000);
            }

            $massData = [];

            $jumlah = count($decode);
            DaerahKelurahan::where('id', $raw->id)->update([
                "bawah" => $jumlah
            ]);

        }

    }

    public function getSuara()
    {
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $data = DaerahTps::whereNull('bawah')->where('run', 0)->limit(1000)->get();
        // return $data;
        foreach ($data as $raw) {

            $provinsi = substr($raw->parent, 0, 2);
            $kota = substr($raw->parent, 0, 4);
            $kecamatan = substr($raw->parent, 0, 6);
            $kelurahan = $raw->parent;
            $tps = $raw->kode;
            $url = 'https://sirekap-obj-data.kpu.go.id/pemilu/hhcw/ppwp/' . $provinsi . '/' . $kota . '/' . $kecamatan . '/' . $kelurahan . '/' . $tps . '.json';
            // $url    = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/'.$provinsi.'/'.$kota.'/'.$kecamatan.'/'.$kelurahan.'.json';

            $response = $this->client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $decode = json_decode($response->getBody(), TRUE);

            // {
            //     "chart": {
            //         "null": null,
            //         "100025": 121,
            //         "100026": 15,
            //         "100027": 0
            //     },
            //     "images": [
            //         "https://sirekap-obj-formc.kpu.go.id/2e38/pemilu/ppwp/11/05/07/20/02/1105072002001-20240215-022619--f005fee9-5a36-4a4e-89c4-8c7776de09fd.jpg",
            //         "https://sirekap-obj-formc.kpu.go.id/2e38/pemilu/ppwp/11/05/07/20/02/1105072002001-20240215-033531--18bbb7a3-7d3d-485e-868c-d494cc68276d.jpg",
            //         "https://sirekap-obj-formc.kpu.go.id/2e38/pemilu/ppwp/11/05/07/20/02/1105072002001-20240215-022835--b71ea204-9689-4149-80c6-03712c6ba099.jpg"
            //     ],
            //     "administrasi": {
            //         "suara_sah": 136,
            //         "suara_total": 142,
            //         "pemilih_dpt_j": 156,
            //         "pemilih_dpt_l": 74,
            //         "pemilih_dpt_p": 82,
            //         "pengguna_dpt_j": 140,
            //         "pengguna_dpt_l": 65,
            //         "pengguna_dpt_p": 75,
            //         "pengguna_dptb_j": 0,
            //         "pengguna_dptb_l": 0,
            //         "pengguna_dptb_p": 0,
            //         "suara_tidak_sah": 6,
            //         "pengguna_total_j": 142,
            //         "pengguna_total_l": 66,
            //         "pengguna_total_p": 76,
            //         "pengguna_non_dpt_j": 2,
            //         "pengguna_non_dpt_l": 1,
            //         "pengguna_non_dpt_p": 1
            //     },
            //     "psu": null,
            //     "ts": "2024-02-16 09:30:28",
            //     "status_suara": true,
            //     "status_adm": true
            // }

            // {
            //     "chart": null,
            //     "images": [
            //         null,
            //         null,
            //         null
            //     ],
            //     "administrasi": null,
            //     "psu": null,
            //     "ts": "2024-02-15 07:00:44",
            //     "status_suara": false,
            //     "status_adm": false
            // }

            if ($decode['chart']) {
                DaerahTps::where('id', $raw->id)->update([
                    "bawah" => 1,
                    "paslon1" => $decode['chart']["100025"],
                    "paslon2" => $decode['chart']["100026"],
                    "paslon3" => $decode['chart']["100027"],
                    "suara_sah" => $decode['administrasi']["suara_sah"],
                    "suara_total" => $decode['administrasi']["suara_total"],
                    "tanggal" => $decode['ts'],
                    "run" => 1,
                ]);
            } else {
                DaerahTps::where('id', $raw->id)->update([
                    "run" => 1,
                ]);

            }




        }

    }

    public function getPembetulan()
    {
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        // https://kp24-fd486.et.r.appspot.com/h?id=5108092006
        /*
        {
            "result": {
                "lastRecomputedTs": 1708436022197,
                "names": [
                    "BALI",
                    "BULELENG",
                    "TEJAKULA",
                    "TEJAKULA"
                ],
                "id": "5108092006",
                "aggregated": {
                    "1": [
                        {
                            "totalKpuTps": 0,
                            "totalLaporTps": 0,
                            "idLokasi": "51080920061",
                            "pas2": 0,
                            "totalTps": 1,
                            "pas3": 0,
                            "totalCompletedTps": 0,
                            "dpt": 271,
                            "totalJagaTps": 0,
                            "totalPendingTps": 0,
                            "totalSamBotErrorTps": 0,
                            "name": "1",
                            "totalErrorTps": 0,
                            "pas1": 0,
                            "updateTs": 0
                        }
                    ],
                    "2": [
                        {
                            "pendingUploads": {},
                            "totalKpuTps": 0,
                            "totalLaporTps": 0,
                            "idLokasi": "51080920062",
                            "pas2": 72,
                            "totalTps": 1,
                            "pas3": 97,
                            "totalCompletedTps": 1,
                            "dpt": 268,
                            "totalJagaTps": 0,
                            "totalPendingTps": 0,
                            "totalSamBotErrorTps": 0,
                            "uid": "ABCIzYcgVffOn8Df1K0AaMxt8Oo1",
                            "ouid": "IqrFPF1HDgaswKt8RUgXoTBWil62",
                            "name": "2",
                            "totalErrorTps": 0,
                            "pas1": 6,
                            "updateTs": 1708077244606
                        },
                        {
                            "pendingUploads": {},
                            "totalLaporTps": 0,
                            "idLokasi": "51080920062",
                            "pas2": 72,
                            "totalTps": 1,
                            "pas3": 97,
                            "totalCompletedTps": 0,
                            "dpt": 268,
                            "totalJagaTps": 0,
                            "totalPendingTps": 1,
                            "anyPendingTps": "51080920062",
                            "uid": "ABCIzYcgVffOn8Df1K0AaMxt8Oo1",
                            "uploadedPhoto": {
                                "photoUrl": "http://lh3.googleusercontent.com/b-I1OhA_4g7eq8MhUnDvwQrIcFP7mXic8TYp2PMnzGFEitVEOkUtI9DEs1rF3OED9Y7kYmNxmPlU_XOmPV6yfsddLKG975_E9REH_w",
                                "imageId": "L29i05ygGk9I5yJhQ7Ep"
                            },
                            "ouid": "IqrFPF1HDgaswKt8RUgXoTBWil62",
                            "name": "2",
                            "totalErrorTps": 0,
                            "pas1": 6,
                            "updateTs": 1708055646406
                        }
                    ],
                    "3": [
                        {
                            "totalKpuTps": 0,
                            "totalLaporTps": 0,
                            "idLokasi": "51080920063",
                            "pas2": 0,
                            "totalTps": 1,
                            "pas3": 0,
                            "totalCompletedTps": 0,
                            "dpt": 266,
                            "totalJagaTps": 0,
                            "totalPendingTps": 0,
                            "totalSamBotErrorTps": 0,
                            "name": "3",
                            "totalErrorTps": 0,
                            "pas1": 0,
                            "updateTs": 0
                        }
                        */

        $data = DaerahTps::whereNull('bawah')->where('run', 0)->limit(1000)->get();
        // return $data;
        foreach ($data as $raw) {

            $provinsi = substr($raw->parent, 0, 2);
            $kota = substr($raw->parent, 0, 4);
            $kecamatan = substr($raw->parent, 0, 6);
            $kelurahan = $raw->parent;
            $tps = $raw->kode;
            $url = 'https://sirekap-obj-data.kpu.go.id/pemilu/hhcw/ppwp/' . $provinsi . '/' . $kota . '/' . $kecamatan . '/' . $kelurahan . '/' . $tps . '.json';
            // $url    = 'https://sirekap-obj-data.kpu.go.id/wilayah/pemilu/ppwp/'.$provinsi.'/'.$kota.'/'.$kecamatan.'/'.$kelurahan.'.json';

            $response = $this->client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $decode = json_decode($response->getBody(), TRUE);

            // {
            //     "chart": {
            //         "null": null,
            //         "100025": 121,
            //         "100026": 15,
            //         "100027": 0
            //     },
            //     "images": [
            //         "https://sirekap-obj-formc.kpu.go.id/2e38/pemilu/ppwp/11/05/07/20/02/1105072002001-20240215-022619--f005fee9-5a36-4a4e-89c4-8c7776de09fd.jpg",
            //         "https://sirekap-obj-formc.kpu.go.id/2e38/pemilu/ppwp/11/05/07/20/02/1105072002001-20240215-033531--18bbb7a3-7d3d-485e-868c-d494cc68276d.jpg",
            //         "https://sirekap-obj-formc.kpu.go.id/2e38/pemilu/ppwp/11/05/07/20/02/1105072002001-20240215-022835--b71ea204-9689-4149-80c6-03712c6ba099.jpg"
            //     ],
            //     "administrasi": {
            //         "suara_sah": 136,
            //         "suara_total": 142,
            //         "pemilih_dpt_j": 156,
            //         "pemilih_dpt_l": 74,
            //         "pemilih_dpt_p": 82,
            //         "pengguna_dpt_j": 140,
            //         "pengguna_dpt_l": 65,
            //         "pengguna_dpt_p": 75,
            //         "pengguna_dptb_j": 0,
            //         "pengguna_dptb_l": 0,
            //         "pengguna_dptb_p": 0,
            //         "suara_tidak_sah": 6,
            //         "pengguna_total_j": 142,
            //         "pengguna_total_l": 66,
            //         "pengguna_total_p": 76,
            //         "pengguna_non_dpt_j": 2,
            //         "pengguna_non_dpt_l": 1,
            //         "pengguna_non_dpt_p": 1
            //     },
            //     "psu": null,
            //     "ts": "2024-02-16 09:30:28",
            //     "status_suara": true,
            //     "status_adm": true
            // }

            // {
            //     "chart": null,
            //     "images": [
            //         null,
            //         null,
            //         null
            //     ],
            //     "administrasi": null,
            //     "psu": null,
            //     "ts": "2024-02-15 07:00:44",
            //     "status_suara": false,
            //     "status_adm": false
            // }

            if ($decode['chart']) {
                DaerahTps::where('id', $raw->id)->update([
                    "bawah" => 1,
                    "paslon1" => $decode['chart']["100025"],
                    "paslon2" => $decode['chart']["100026"],
                    "paslon3" => $decode['chart']["100027"],
                    "suara_sah" => $decode['administrasi']["suara_sah"],
                    "suara_total" => $decode['administrasi']["suara_total"],
                    "tanggal" => $decode['ts'],
                    "run" => 1,
                ]);
            } else {
                DaerahTps::where('id', $raw->id)->update([
                    "run" => 1,
                ]);

            }




        }

    }

    public function selectProvinsi(Request $request)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'DaerahController', 'method_read');

        if ($checkPermission) {

            $provinsi = $request->provinsi;

            $sort_field = "nama";
            $sort_type = "ASC";

            $perPage = $request->limit;
            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = DaerahProvinsi::where('nama', 'like', '%' . $provinsi . '%')
                ->orderBy($sort_field, $sort_type);


            if ($perPage < 0) {
                $perPage = $query->count();
            }
            $response = $query->get();


            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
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

    public function selectKota(Request $request, $kode_provinsi)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'DaerahController', 'method_read');

        if ($checkPermission) {

            $kota = $request->kota;

            $sort_field = "nama";
            $sort_type = "ASC";

            $perPage = $request->limit;
            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = DaerahKota::where('nama', 'like', '%' . $kota . '%')
                ->where('parent', $kode_provinsi)
                ->orderBy($sort_field, $sort_type);


            if ($perPage < 0) {
                $perPage = $query->count();
            }
            $response = $query->get();


            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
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

    public function selectKecamatan(Request $request, $kode_kota)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'DaerahController', 'method_read');

        if ($checkPermission) {

            $kecamatan = $request->kecamatan;

            $sort_field = "nama";
            $sort_type = "ASC";

            $perPage = $request->limit;
            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = DaerahKecamatan::where('nama', 'like', '%' . $kecamatan . '%')
                ->where('parent', $kode_kota)
                ->orderBy($sort_field, $sort_type);


            if ($perPage < 0) {
                $perPage = $query->count();
            }
            $response = $query->get();


            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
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

    public function selectKelurahan(Request $request, $kode_kecamatan)
    {
        $auth = $request->auth;

        $checkPermission = $this->additional->checkPermission($request, 'DaerahController', 'method_read');

        if ($checkPermission) {

            $kelurahan = $request->kelurahan;

            $sort_field = "nama";
            $sort_type = "ASC";

            $perPage = $request->limit;
            if (!$perPage) {
                $perPage = 10;
            }

            if ($request->sort_type && $request->sort_type != 'none') {
                $sort_field = $request->sort_field;
                $sort_type = $request->sort_type;
            }

            $query = DaerahKelurahan::where('nama', 'like', '%' . $kelurahan . '%')
                ->where('parent', $kode_kecamatan)
                ->orderBy($sort_field, $sort_type);


            if ($perPage < 0) {
                $perPage = $query->count();
            }
            $response = $query->get();


            return response()
                ->json(['status' => 200, 'datas' => $response, 'errors' => null])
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


}
