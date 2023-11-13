<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use DateTime;
use App\tmsbj\LINC_BCA_CONFIG;
use App\tmsbj\TMSBJ_BCA_RESPONSE;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Stmt\Else_;

class Email
{
    public static function logwrite($msg){
        $file = fopen("Power Bi Log for BJ.txt", "a");
        fwrite($file,PHP_EOL . date("Y-m-d H:i:s -> ").$msg);
        echo $msg;
        fclose($file);
    }
    public static function DownloadAttach()
    {
        $hostname = '{outlook.office365.com:993/imap/ssl/novalidate-cert}BLUJAY';;
        $username = 'data.interface@lincgrp.com';
        $password = 'L1nc!123';
        $savedir = "C:/srv/data/htdocs/report/email_cron/";
        $EmailMoveInto = 'BLUJAY/BJC';
        $thn = 2020;
        $subjects = [
            "LOAD CHARGES SCHEMA_00_01" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_01",
            "LOAD CHARGES SCHEMA_00_02" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_02",
            "LOAD CHARGES SCHEMA_00_03" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_03",
            "LOAD CHARGES SCHEMA_00_04" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_04",
            "LOAD CHARGES SCHEMA_00_05" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_05",
            "LOAD CHARGES SCHEMA_00_06" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_06",
            "LOAD CHARGES SCHEMA_00_07" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_07",
            "LOAD CHARGES SCHEMA_00_08" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_08",
            "LOAD CHARGES SCHEMA_00_09" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_09",
            "LOAD CHARGES SCHEMA_00_10" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_10",
            "LOAD CHARGES SCHEMA_00_11" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_11",
            "LOAD CHARGES SCHEMA_00_12" => "Ad Hoc Report - LOAD CHARGES SCHEMA_00_12",
            "LOAD CHARGES SCHEMA_08_01" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_01",
            "LOAD CHARGES SCHEMA_08_02" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_02",
            "LOAD CHARGES SCHEMA_08_03" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_03",
            "LOAD CHARGES SCHEMA_08_04" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_04",
            "LOAD CHARGES SCHEMA_08_05" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_05",
            "LOAD CHARGES SCHEMA_08_06" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_06",
            "LOAD CHARGES SCHEMA_08_07" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_07",
            "LOAD CHARGES SCHEMA_08_08" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_08",
            "LOAD CHARGES SCHEMA_08_09" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_09",
            "LOAD CHARGES SCHEMA_08_10" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_10",
            "LOAD CHARGES SCHEMA_08_11" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_11",
            "LOAD CHARGES SCHEMA_08_12" => "Ad Hoc Report - LOAD CHARGES SCHEMA_08_12",
            "LOAD CHARGES SCHEMA_16_01" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_01",
            "LOAD CHARGES SCHEMA_16_02" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_02",
            "LOAD CHARGES SCHEMA_16_03" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_03",
            "LOAD CHARGES SCHEMA_16_04" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_04",
            "LOAD CHARGES SCHEMA_16_05" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_05",
            "LOAD CHARGES SCHEMA_16_06" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_06",
            "LOAD CHARGES SCHEMA_16_07" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_07",
            "LOAD CHARGES SCHEMA_16_08" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_08",
            "LOAD CHARGES SCHEMA_16_09" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_09",
            "LOAD CHARGES SCHEMA_16_10" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_10",
            "LOAD CHARGES SCHEMA_16_11" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_11",
            "LOAD CHARGES SCHEMA_16_12" => "Ad Hoc Report - LOAD CHARGES SCHEMA_16_12",
        ];
        echo "Starting Email Attachment Extractor program\n";
        try {
            /* try to connect */
            $inbox = imap_open($hostname, $username, $password) or die('Cannot connect to mail: ' . imap_last_error());
            $check = imap_mailboxmsginfo($inbox);
            echo "Mailbox opened \nMail inside Folder BLUJAY: " . $check->Nmsgs . "\n\n";
            foreach ($subjects as $FileAttachmentName => $subject) {
                $emails = imap_search($inbox, 'SUBJECT "' . $subject . '"');
                echo "Searching email that has subjet " . $subject . "\n";
                $max_emails = 1;
                if ($emails) {
                    $count = 1;
                    /* put the newest emails on top */
                    Email::logwrite("Email that has subject (" . $subject . ") : " . count($emails) . "\n");
                    /* for every email... */
                    foreach ($emails as $email_number) {
                        $overview = imap_fetch_overview($inbox, $email_number, 0);
                        $swedate = date("Y_m_d", strtotime($overview[0]->date));
                        $message = imap_fetchbody($inbox, $email_number, 2);
                        /* get mail structure */
                        $structure = imap_fetchstructure($inbox, $email_number);
                        $attachments = array();
                        /* if any attachments found... */
                        if (isset($structure->parts) && count($structure->parts)) {
                            for ($i = 0; $i < count($structure->parts); $i++) {
                                $attachments[$i] = array(
                                    'is_attachment' => false,
                                    'filename' => '',
                                    'name' => '',
                                    'attachment' => ''
                                );
                                if ($structure->parts[$i]->ifdparameters) {
                                    foreach ($structure->parts[$i]->dparameters as $object) {
                                        if (strtolower($object->attribute) == 'filename') {
                                            $attachments[$i]['is_attachment'] = true;
                                            $attachments[$i]['filename'] = $object->value;
                                        }
                                    }
                                }
                                if ($structure->parts[$i]->ifparameters) {
                                    foreach ($structure->parts[$i]->parameters as $object) {
                                        if (strtolower($object->attribute) == 'name') {
                                            $attachments[$i]['is_attachment'] = true;
                                            $attachments[$i]['name'] = $object->value;
                                        }
                                    }
                                }
                                if ($attachments[$i]['is_attachment']) {
                                    $attachments[$i]['attachment'] = imap_fetchbody($inbox, $email_number, $i + 1);
                                    /* 3 = BASE64 encoding */
                                    if ($structure->parts[$i]->encoding == 3) {
                                        $attachments[$i]['attachment'] = base64_decode($attachments[$i]['attachment']);
                                    }
                                    /* 4 = QUOTED-PRINTABLE encoding */ elseif ($structure->parts[$i]->encoding == 4) {
                                        $attachments[$i]['attachment'] = quoted_printable_decode($attachments[$i]['attachment']);
                                    }
                                }
                            }
                        }
                        /* iterate through each attachment and save it */
                        foreach ($attachments as $attachment) {
                            if ($attachment['is_attachment'] == true) {
                                $filename = $attachment['name'];
                                if (empty($filename)) $filename = $attachment['filename'];
                                if (empty($filename)) $filename = time() . ".dat";
                                /* prefix the email number to the filename in case two emails
					 * have the attachment with the same file name.
					 */
                                //$explodeswdate = explode(" ",$swedate);
                                $namafile = $FileAttachmentName . ".xlsx";
                                #$fp = fopen("../email_cron/" . $namafile, "w+");
                                # $fp = fopen($savedir . $email_number . "-" . $filename, "w+");
                                $fp = fopen($savedir . $namafile, "w+");
                                fwrite($fp, $attachment['attachment']);
                                fclose($fp);
                                Email::logwrite("Email attachment has been saved as name " . $namafile . "\n");
                            }
                        }
                        Email::logwrite("Processed email number : " . $email_number . "\n");
                        $move = imap_mail_move($inbox, $email_number, $EmailMoveInto);
                        Email::logwrite("Email number : " . $email_number . " has been moved into folder " . $EmailMoveInto . " \n\n");
                        if ($count++ >= $max_emails) break;
                    }
                    imap_expunge($inbox);
                } else {
                    echo "Email that has subject " . $subject . " not found\n\n";
                }
            }
        } catch (Exception $e) {
            Email::logwrite("Error happened: " . $e->getMessage());
        } finally {
            /* close the connection */
            //imap_close($inbox);
        }
        echo "Program email attachment extractor done\n";
    }
}
