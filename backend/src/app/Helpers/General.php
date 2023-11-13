<?php
namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use DateTime;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;

use App\Models\LogErrorUpload;

class General {
    public static function xmlToArray($xml, $options = array()) {
        $defaults = array(
            'namespaceSeparator' => ':',//you may want this to be something other than a colon
            'attributePrefix' => '@',   //to distinguish between attributes and nodes with the same name
            'alwaysArray' => array(),   //array of xml tag names which should always become arrays
            'autoArray' => true,        //only create arrays for tags which appear more than once
            'textContent' => '$',       //key used for the text content of elements
            'autoText' => true,         //skip textContent key if node has no attributes or child nodes
            'keySearch' => false,       //optional search and replace on tag and attribute names
            'keyReplace' => false       //replace values for above search values (as passed to str_replace())
        );
        $options = array_merge($defaults, $options);
        $namespaces = $xml->getDocNamespaces();
        $namespaces[''] = null; //add base (empty) namespace

        //get attributes from all namespaces
        $attributesArray = array();
        foreach ($namespaces as $prefix => $namespace) {
            foreach ($xml->attributes($namespace) as $attributeName => $attribute) {
                //replace characters in attribute name
                if ($options['keySearch']) $attributeName =
                        str_replace($options['keySearch'], $options['keyReplace'], $attributeName);
                $attributeKey = $options['attributePrefix']
                        . ($prefix ? $prefix . $options['namespaceSeparator'] : '')
                        . $attributeName;
                $attributesArray[$attributeKey] = (string)$attribute;
            }
        }

        //get child nodes from all namespaces
        $tagsArray = array();
        foreach ($namespaces as $prefix => $namespace) {
            foreach ($xml->children($namespace) as $childXml) {
                //recurse into child nodes
                $childArray = self::xmlToArray($childXml, $options);
                list($childTagName, $childProperties) =  [key($childArray), current($childArray)];//array_map($childArray);

                //replace characters in tag name
                if ($options['keySearch']) $childTagName =
                        str_replace($options['keySearch'], $options['keyReplace'], $childTagName);
                //add namespace prefix, if any
                if ($prefix) $childTagName = $prefix . $options['namespaceSeparator'] . $childTagName;

                if (!isset($tagsArray[$childTagName])) {
                    //only entry with this key
                    //test if tags of this type should always be arrays, no matter the element count
                    $tagsArray[$childTagName] =
                            in_array($childTagName, $options['alwaysArray']) || !$options['autoArray']
                            ? array($childProperties) : $childProperties;
                } elseif (
                    is_array($tagsArray[$childTagName]) && array_keys($tagsArray[$childTagName])
                    === range(0, count($tagsArray[$childTagName]) - 1)
                ) {
                    //key already exists and is integer indexed array
                    $tagsArray[$childTagName][] = $childProperties;
                } else {
                    //key exists so convert to integer indexed array with previous value in position 0
                    $tagsArray[$childTagName] = array($tagsArray[$childTagName], $childProperties);
                }
            }
        }

        //get text content of node
        $textContentArray = array();
        $plainText = trim((string)$xml);
        if ($plainText !== '') $textContentArray[$options['textContent']] = $plainText;

        //stick it all together
        $propertiesArray = !$options['autoText'] || $attributesArray || $tagsArray || ($plainText === '')
                ? array_merge($attributesArray, $tagsArray, $textContentArray) : $plainText;

        //return node as array
        return array(
            $xml->getName() => $propertiesArray
        );

    }

    public static function unique_multi_array($array, $key) {
        $temp_array = array();
        $i = 0;
        $key_array = array();

        foreach($array as $val) {
            if (!in_array($val[$key], $key_array)) {
                $key_array[$i] = $val[$key];
                $temp_array[$i] = $val;
            }
            $i++;
        }
        return $temp_array;
      }

    public static function seconds_to_dhm($seconds) {
        $d = floor ($seconds / 86400);
        $h = floor (($seconds - $d * 86400) / 3600);
        $m = floor (($seconds - ($d * 86400) - ($h * 3600))/60);

        return "{$d}D {$h}H {$m}M";
      }

    public static function addLogErrorUpload($unique_id,$row_no,$description,$status,$create_by){
                $logErrorUpload = new LogErrorUpload();
                $logErrorUpload->unique_id = $unique_id;
                $logErrorUpload->row_no = $row_no;
                $logErrorUpload->description = $description;
                $logErrorUpload->status = $status;
                $logErrorUpload->create_by = $create_by;
                $logErrorUpload->save();
        }

    public function downloadLogErrorUpload($unique_id){
        set_time_limit(0);
        error_reporting(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        $name           = uniqid();
        $file_path  	= storage_path('download') . '/' . $name;

        $spreadsheet    = new Spreadsheet();
        $sheet          = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Row No');
        $sheet->setCellValue('B1', 'Description');
        $sheet->setCellValue('C1', 'Status');
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        $x  = 2;
        $datas = LogErrorUpload::where('unique_id',$unique_id)->get();

        if(count($datas) > 0){
            foreach($datas as $data){

                                $sheet->setCellValue('A'.$x,@$data['row_no']);
                                $sheet->setCellValue('B'.$x,@$data['description']);
                                $sheet->setCellValue('C'.$x,@$data['status']);
                                $x++;
                            }
            }

        $writer = new Xlsx($spreadsheet);
        $writer->save($file_path);

        if (file_exists($file_path)) {
        $file = file_get_contents($file_path);
        $res = response($file, 200)->withHeaders(['Content-Type' => 'application/vnd.ms-excel', 'Content-Disposition' => 'attachment;filename="'.$name.'"']);
        register_shutdown_function('unlink', $file_path);
        return $res;
        }else{
        return response()
                                ->json(['status'=>500 ,'datas' => null, 'errors' => ['transport_order_header_id' => 'download file error']])
                                ->withHeaders([
                                    'Content-Type'          => 'application/json',
                                ])
                                ->setStatusCode(500);
                    }


        }



}
