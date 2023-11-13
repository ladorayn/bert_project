<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Filesystem;
use League\Flysystem\PhpseclibV3\SftpAdapter;

class SftpServiceProvider extends ServiceProvider
{
    public function register()
    {
        Storage::extend('sftp', function ($app, $config) {
            return new Filesystem(new SftpAdapter([
                'host' => "172.22.100.154",
                'port' => 22,
                'username' => "rpaSFTP",
                'password' => "L1nc!78910",
                'root' => "/",
                'timeout' => 10,

            ]));
        });
    }
}
