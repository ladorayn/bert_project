<?php
return [

    'default' => 'mysql',
    'fetch' => PDO::FETCH_CLASS,
    'migrations' => 'migrations',
    'connections' => [
         'mysql' => [
             'driver'    => 'mysql',
             'host'      => env('DB_HOST'),
             'port'      => env('DB_PORT'),
             'database'  => env('DB_DATABASE'),
             'username'  => env('DB_USERNAME'),
             'password'  => env('DB_PASSWORD'),
             'charset'   => env('DB_CHARSET'),
             'collation' => env('DB_COLLATION'),
             'timezone'  => env('DB_TIMEZONE', '+00:00'),
             'prefix'    => '',
             'strict'    => false,
            //  'options'  => array(
            //     PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
            //     PDO::MYSQL_ATTR_SSL_KEY  => storage_path(env('SSL_KEY')),
            //     PDO::MYSQL_ATTR_SSL_CERT => storage_path(env('SSL_CERT')),
            //     PDO::MYSQL_ATTR_SSL_CA   => storage_path(env('SSL_CA'))
            //              )
          ],
          'mysqlCT' => [
            'driver'    => 'mysql',
            'host'      => env('DB_HOST'),
            'port'      => env('DB_PORT'),
            'database'  => env('DB_DATABASE_2'),
            'username'  => env('DB_USERNAME'),
            'password'  => env('DB_PASSWORD'),
            'charset'   => env('DB_CHARSET'),
            'collation' => env('DB_COLLATION'),
            'timezone'  => env('DB_TIMEZONE', '+00:00'),
            'prefix'    => '',
            'strict'    => false,
            // 'options'  => array(
            //    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
            //    PDO::MYSQL_ATTR_SSL_KEY  => storage_path(env('SSL_KEY')),
            //    PDO::MYSQL_ATTR_SSL_CERT => storage_path(env('SSL_CERT')),
            //    PDO::MYSQL_ATTR_SSL_CA   => storage_path(env('SSL_CA'))
            //             )
         ],
     ],
 ];
