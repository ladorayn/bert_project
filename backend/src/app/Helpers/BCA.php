<?php
namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use DateTime;
use App\tmsbj\LINC_BCA_CONFIG;
use App\tmsbj\TMSBJ_BCA_RESPONSE;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Stmt\Else_;

class BCA {
    public static function get_token($client_id, $client_secret, $service_url ) {
        $curl = curl_init();

        $headers = array(
            'Authorization:Basic '.base64_encode($client_id.":".$client_secret).'',
            'Content-Type:application/x-www-form-urlencoded'
        );

        curl_setopt($curl, CURLOPT_URL, $service_url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, "grant_type=client_credentials");

        $output = curl_exec($curl);
        curl_close($curl);

        $hasil = json_decode($output, TRUE);
        $token = $hasil["access_token"];
        return $token;
    }
    public static function get_signature($access_token, $api_secret, $timestamp, $datenow, $uri, $bodyData, $service_url) {
        $curl = curl_init();

        // Harus disort agar mudah kalkulasi HMAC
        //ksort($bodyData);
        // Supaya jgn strip "ReferenceID" "/" jadi "/\" karena HMAC akan menjadi tidak cocok
        $curl_post_data = json_encode($bodyData, JSON_UNESCAPED_SLASHES);

        $headers = array(
            'Timestamp:'.$timestamp,
            'URI:'.$uri,
            'AccessToken:'.$access_token,
            'APISecret:'.$api_secret,
            'HTTPMethod:POST',
            'Content-Type:application/json'
        );

        curl_setopt($curl, CURLOPT_URL, $service_url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $curl_post_data);

        $output = curl_exec($curl);
        curl_close($curl);

        $hasil_sig = explode('CalculatedHMAC:', $output);
        $signature = trim($hasil_sig[1]);
        return $signature;
    }
    public static function rupiah($angka)
    {
        if($angka==null or $angka=="")
            $angka = 0;
        $hasil_rupiah = "Rp " . number_format($angka, 0, ',', '.');
        return $hasil_rupiah;
    }
    public  static function mail() {
        $data = array('name'=>"Arunkumar");
        Mail::send('mail', $data, function($message) {
        $message->to('wahyukitech@gmail.com', 'Arunkumar')->subject('Test Mail from Selva');
        $message->from('No-Reply.Apigateway@lincgrp.com', 'Linc ApiGateway BCA');
        });
        }
    public static function SendMail($Trans) {
        $data1 =  DB::table('V_BCA_DETAIL')->where([['Trans','=', $Trans], ['Type','=', 'IN']])->get();
        $bjTrans  =  '';
        $bjType  =  '';
        $bjDate  =  '';
        $bjLoadId  =  '';
        $bjDriverName  =  '';
        $AccountNumber  =  '';
        $bjAmount  =  '';
        $bjUserName  =  '';
        $bjFlag = '';
        $cdate = '';
        $subject = '';
        $bjStatus = '';
        $subjectbj = '';
        foreach($data1 as $value)
        {
            $bjTrans = $value->Trans;
            $bjType = $value->Type;
            $bjDate = $value->Date;
            $bjLoadId = $value->LoadId;
            $bjDriverName = $value->DriverName;
            $AccountNumber = $value->AccountNumber;
            $bjAmount = $value->Amount;
            $bjUserName = $value->UserName;
            $bjFlag = $value->Flag;
            $cdate = $value->created_at;
            $subjectbj = $value->TypeBJ;
            $bjStatus = $value->Status;
            if($subjectbj == 'DP')
            {
                $subjectbj = ' DISPATCH AUTO BCA LOAD ID '.$bjLoadId.' '.$bjDate;
            }elseif($subjectbj == 'SE')
            {
                $subjectbj = ' SETTLEMENT AUTO BCA LOAD ID '.$bjLoadId.' '.$bjDate;
            }else
            {
                $subjectbj = $subjectbj.' AUTO BCA LOAD ID '.$bjLoadId.' '.$bjDate;
            }
        }

        $bjAmount = BCA::rupiah($bjAmount);
        Mail::send( 'MailBCA', ['bjTrans' => $bjTrans,
                    'bjType' => $bjType,
                    'bjDate' => $bjDate,
                    'bjLoadId' => $bjLoadId,
                    'bjDriverName' => $bjDriverName,
                    'AccountNumber' => $AccountNumber,
                    'bjAmount' => $bjAmount,
                    'bjUserName' => $bjUserName,
                    'bjFlag' => $bjFlag,
                    'bjFlagDesc' => $bjStatus,
                    'cdate' => $cdate], function ($m) use ($data1, $subjectbj) {
            $m->from('No-Reply.Apigateway@lincgrp.com', 'Linc ApiGateway BCA');
            $m->to('apigatewaydev@lincgrp.com', 'ApiGateway DEV')->subject( $subjectbj );
        });
        //apigatewaydev@lincgrp.com
    }
    public static function get_bank_transfer($TransBJ, $client,  $Trans, $norek, $amount, $noref, $Remark1, $Remark2)
    {
        $curl = curl_init();
        
        $bca_config = LINC_BCA_CONFIG::where('client',$client)->get();
        $CorporateID = '';
        $CurrencyCode =  '';
        $SourceAccountNumber =  '';
        $api_key = '';
        $api_secret =  '';
        $client_id =  '';
        $client_secret =  '';
        $service_url =  '';
        $service_url_token =  '';
        $service_url_signature =  '';
        $uri =  '';
        $max_amount = '';
        foreach($bca_config as $value)
        {
            $CorporateID = $value->CorporateID;
            $CurrencyCode = $value->CurrencyCode;
            $SourceAccountNumber = $value->SourceAccountNumber;
            $api_key = $value->api_key;
            $api_secret = $value->api_secret;
            $client_id = $value->client_id;
            $client_secret = $value->client_secret;
            $service_url = $value->service_url;
            $service_url_token = $value->service_url_token;
            $service_url_signature = $value->service_url_signature;
            $uri = $value->uri;
            $max_amount = $value->max_amount;
        }
        if($amount > $max_amount)
        {

        }
        $datetime         = new DateTime(date('Y-m-d H:i:s.uO'));
        $datenow          = date('Y-m-d');
        $ISO8601          = sprintf("$datenow".'T'.date('H:i:s').".000+07:00", substr(microtime(), 2, 3), date('P'));
        $tokenBCA         = BCA::get_token($client_id, $client_secret, $service_url_token);
        $update_token     = array (
                'aauthtoken' => $tokenBCA,
                'aauthtoken_date' => date('Y-m-d H:i:s')
        );
        //get signature
        $bodyData = array();
        $bodyData['Amount'] =$amount;
        $bodyData['BeneficiaryAccountNumber'] =strtolower(str_replace(' ', '',$norek));
        $bodyData['CorporateID'] = $CorporateID;
        $bodyData['CurrencyCode'] = $CurrencyCode;
        $bodyData['ReferenceID'] =strtolower(str_replace(' ', '',$noref));
        $bodyData['Remark1'] = strtolower(str_replace(' ', '',$Remark1));
        $bodyData['Remark2'] = strtolower(str_replace(' ', '',$Remark2));
        $bodyData['SourceAccountNumber'] = strtolower(str_replace(' ', '',$SourceAccountNumber));
        $bodyData['TransactionDate'] =$datenow;
        $bodyData['TransactionID'] =strtolower(str_replace(' ', '',$Trans));
        $signatureBCA = BCA::get_signature($tokenBCA, $api_secret, $ISO8601, $datenow, $uri, $bodyData, $service_url_signature);
        $curl_post_data = json_encode($bodyData, JSON_UNESCAPED_SLASHES);
        $headers = array(
            'Authorization:Bearer '.$tokenBCA,
            'Content-Type:application/json',
            'X-BCA-Key:'.$api_key,
            'X-BCA-Signature:'.$signatureBCA,
            'X-BCA-Timestamp:'.$ISO8601
        );

        curl_setopt($curl, CURLOPT_URL, $service_url);
        curl_setopt($curl, CURLOPT_HTTPGET, 1);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $curl_post_data);
        $output = curl_exec($curl);
        $requestdata = curl_getinfo($curl, CURLINFO_HEADER_OUT);
        $requestdata = $requestdata['request_header'];
        
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $hasil = json_decode($output, TRUE);
        if(isset($hasil["TransactionID"]))
        {
            $TransactionID = $hasil["TransactionID"];
            $TransactionDate = $hasil["TransactionDate"];
            $ReferenceID = $hasil["ReferenceID"];
            $Status = $hasil["Status"];

            if($httpcode <> '200')
                $Status = 'Error '.$httpcode.': '. $Status;
            TMSBJ_BCA_RESPONSE::insert(
                                [
                                    'Client' => $client,
                                    'Type' => 'IN',
                                    'Trans' => $TransBJ,
                                    'TransactionID' => $TransactionID,
                                    'TransactionDate' => date('Y-m-d'),
                                    'ReferenceID' => $ReferenceID,
                                    'SourceAccount' => $SourceAccountNumber,
                                    'DestinAccount' => $norek,
                                    'Amount' => $amount,
                                    'SignatureBCA' => $signatureBCA,
                                    'Service_url' => $service_url,
                                    'Service_url_token' => $service_url_token,
                                    'Service_url_signature' => $service_url_signature,
                                    'Service_datetime' => $datenow,
                                    'Status' =>$Status,
                                    'JsonRequest' => $requestdata,
                                    'JsonResponse' => $output
                                ]
                            );
        }else
        {
            if($amount=='0' or $amount == '0,0' or $amount = '0.0')
            {
                $Status = $hasil["ErrorMessage"]["English"];  
                if($httpcode <> '200')
                    $Status = 'Error '.$httpcode.': '. $Status;   
            }else
            {
                $Status = 'Error :'. $hasil["ErrorMessage"]["English"];
            }
            
            TMSBJ_BCA_RESPONSE::insert(
                                [
                                    'Client' => $client,
                                    'Type' => 'IN',
                                    'Trans' => $TransBJ,
                                    'TransactionID' => '',
                                    'TransactionDate' => date('Y-m-d'),
                                    'ReferenceID' => $noref,
                                    'SourceAccount' => $SourceAccountNumber,
                                    'DestinAccount' => $norek,
                                    'Amount' => $amount,
                                    'SignatureBCA' => $signatureBCA,
                                    'Service_url' => $service_url,
                                    'Service_url_token' => $service_url_token,
                                    'Service_url_signature' => $service_url_signature,
                                    'Service_datetime' => $datenow,
                                    'Status' =>$Status.', StatusCode:'.$httpcode,
                                    'JsonRequest' => $requestdata,
                                    'JsonResponse' => $output
                                ]
                            );
        }
        //BCA::SendMail($TransBJ);
        return $hasil;
    }

}
