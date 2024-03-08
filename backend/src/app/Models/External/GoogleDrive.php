<?php
namespace App\Models\External;

use Google\Client;

use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

use App\Models\FolderDrive;


class GoogleDrive
{
    protected $client;
    //protected $credential;

    public function __construct()
    {
        $this->client = $this->createGoogleClient();
        //$this->credential = env('CREDENTIAL_PATH');

    }

    protected function createGoogleClient()
    {
        $client = new Client();
        $client->setApplicationName('Your App Name');
        $client->setClientId(env('GOOGLE_DRIVE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_DRIVE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_DRIVE_REDIRECT_URI'));
        $client->setDeveloperKey(env('GOOGLE_DRIVE_DEVELOPER_KEY'));
        $client->setScopes([
            'https://www.googleapis.com/auth/drive.file',
            'https://www.googleapis.com/auth/drive',
            'https://www.googleapis.com/auth/drive.readonly',
        ]);
        $client->setAccessType('offline');
        // $client->setApprovalPrompt('force');

        // Load previously authorized credentials from a file.
        $tokenPath = storage_path(env('CREDENTIAL_PATH')) . 'token.json';
        // dd($tokenPath);
        if (file_exists($tokenPath)) {
           // dd(1);
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);
        }
        //dd(0);
        // If there is no previous token or it's expired, refresh the token.
        if ($client->isAccessTokenExpired()) {
            if ($client->getRefreshToken()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            } else {
                $authUrl = $client->createAuthUrl();
                echo "Open the following link in your browser:\n$authUrl\n";
                echo 'Enter verification code: ';
                $authCode = trim(fgets(STDIN));
                $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
                $client->setAccessToken($accessToken);

                // Save the credentials for the next run.
                if (!file_exists(dirname($tokenPath))) {
                    mkdir(dirname($tokenPath), 0700, true);
                }
                file_put_contents($tokenPath, json_encode($client->getAccessToken()));
                echo "Credentials saved to $tokenPath\n";
            }
        }

        return $client;
    }

    protected function expandHomeDirectory($path)
    {
        $homeDirectory = getenv('HOME');
        if (empty($homeDirectory)) {
            $homeDirectory = getenv('HOMEDRIVE') . getenv('HOMEPATH');
        }

        return str_replace('~', realpath($homeDirectory), $path);
    }

    public function listFile()
    {
        $driveService = new Drive($this->client);

        $optParams = array(
            'q' => "mimeType='application/vnd.google-apps.folder'",
        );

        $results = $driveService->files->listFiles($optParams);

        if (count($results->getFiles()) == 0) {
            print "No folders found.\n";
        } else {
            print "Folders:\n";
            foreach ($results->getFiles() as $file) {
                echo $file->getName().'<br/><br/>';
                //printf("%s (%s)\n", $file->getName(), $file->getId());
            }
        }

        // Print the names and IDs for up to 10 files.
        // $optParams = array(
        //     'pageSize' => 10,
        //     'fields' => 'nextPageToken, files(id, name)'
        // );
        // $results = $service->files->listFiles($optParams);

        // if (count($results->getFiles()) == 0) {
        //     print "No files found.\n";
        // } else {
        //     print "Files:\n";
        //     foreach ($results->getFiles() as $file) {
        //         printf("%s (%s)\n", $file->getName(), $file->getId());
        //     }
        // }
    }
    public function uploadFile($filePath, $nameFile, $nameFolder,$id)
    {
        $driveService = new Drive($this->client);

        $parentFolderId = '1gZYQ426_xoYS6Uhpc8nHQFyMhjfagLBP'; // Ganti dengan ID folder 'campan' Anda

        $checkFolderId = FolderDrive::where('campaign_id',$id)->first();

        if($checkFolderId){
            $folderId = $checkFolderId->folder_id;
        }else{
            $folderMetadata = new DriveFile([
                'name' => $nameFolder,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => [$parentFolderId],
            ]);

            $folder = $driveService->files->create($folderMetadata, ['fields' => 'id']);

            $folderId = $folder->id;

            $folderLocal = new FolderDrive();
            $folderLocal->folder_id = $folderId;
            $folderLocal->nama_folder = $nameFolder;
            $folderLocal->save();

        }

        // Upload file 'test.jpg' ke dalam folder 'kelas'
        $fileMetadata = new DriveFile([
            'name' => $nameFile,
            'parents' => [$folderId],
        ]);

        $content = file_get_contents($filePath); // Sesuaikan dengan lokasi file 'test.jpg' pada instalasi Anda
        $file = $driveService->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => 'image/jpeg',
            'uploadType' => 'multipart',
        ]);
        $cek = $file->webContentLink;

        $fileID = $driveService->files->get($file->getId());
        $fileUrl = $fileID->getWebContentLink();
        $fileUrl2 = $fileID->getWebContentLink();

        echo $fileUrl."-".$fileUrl2."-".$cek;

        // $fileID2 = $driveService->files->get('150kOruMLFAv54fdaGcSwgiX0w5AL0jbK');
        // $fileUrl2 = $fileID2->getWebViewLink();

        // // $fileID3 = $driveService->files->get('150kOruMLFAv54fdaGcSwgiX0w5AL0jbK');
        // // $fileUrl3 = $fileID3->getAlternateLink();

        // echo "satu: ".$file->getId()."<br/>";
        // echo "dua: ".$file->id."<br/>";
        // // echo "dua: ".$file->getWebContentLink()."<br/>";
        // echo "tiga: ".$fileUrl."<br/>";
        // echo "empat: ".$fileUrl2."<br/>";
        // // echo "lima: ".$fileUrl3."<br/>";


        return $file;
    }

    public function deleteFile($fileId)
    {
        $service = new Google_Service_Drive($this->client);
        $service->files->delete($fileId);

        return 'File deleted successfully';
    }

    public function downloadFile($fileId)
    {
        $service = new Drive($this->client);

        $file = $service->files->get($fileId);
        $mime = $file->getMimeType();
        $name = $file->getName();
        $filecontent = $service->files->get($fileId, array("alt" => "media"));
        $content = $filecontent->getBody()->getContents();

        // Menyimpan konten file ke folder lokal
        // $localFilePath = public_path('download')."/" . $name ;

        // echo $localFilePath;
        // file_put_contents($localFilePath, $content);


        $response = [];

        $response['name'] = $name;
        $response['content'] = $content;
        $response['mime'] = $mime;

        return $response;

    }

}
