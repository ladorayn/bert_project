<?php
use League\Flysystem\Sftp\SftpAdapter;
use League\Flysystem\Filesystem;

return [
'default' => env('FILESYSTEM_DRIVER', 'local'),
'disks' => [
    'local' => [
        'driver' => 'local',
        'root' => storage_path('app'),
    ],
    'sftp' => [
        'driver' => 'sftp',
        'host' => env('SFTP_HOST'),
        'port' => env('SFTP_PORT', 22),
        'username' => env('SFTP_USERNAME'),
        'password' => env('SFTP_PASSWORD'),
        'root' => env('SFTP_ROOT'),
        'permPublic' => 0755,
        'directoryPerm' => 0755,
        'visibility' => 'public',
        'timeout' => 30,
    ],
],
];
