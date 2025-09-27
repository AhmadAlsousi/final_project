<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],
        'category' => [
            'driver' => 'local',
            'root' => storage_path('app/public/category'),
            'url' => env('APP_URL').'/storage/category',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,

        ],
        'service' => [
            'driver' => 'local',
            'root' => storage_path('app/public/service_provider'),
            'url' => env('APP_URL').'/storage/service_provider',
            'visibility' => 'public',


        ],
        'order-provider' => [
            'driver' => 'local',
            'root' => storage_path('app/public/order-provider'),
            'url' => env('APP_URL') . '/storage/order-provider',
            'visibility' => 'public',
        ],
        'gallery-provider' => [
            'driver' => 'local',
            'root' => storage_path('app/public/gallery-provider'),
            'url' => env('APP_URL') . '/storage/gallery-provider',
            'visibility' => 'public',

        ],
        'image_Offers'=>[
            'driver' => 'local',
            'root' => storage_path('app/public/image_Offers'),
            'url' => env('APP_URL').'/storage/image_Offers',
            'visibility' => 'public',

        ],

        'subcategory' => [
            'driver' => 'local',
            'root' => storage_path('app/public/subcategory'),
            'url' => env('APP_URL').'/storage/subcategory',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,

        ],
        'customer' => [
            'driver' => 'local',
            'root' => storage_path('app/public/customer'),
            'url' => env('APP_URL').'/storage/customer',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,

        ],
        'slider' => [
            'driver' => 'local',
            'root' => storage_path('app/public/slider'),
            'url' => env('APP_URL').'/storage/slider',
            'visibility' => 'public',
            'report' => false,
            'throw' => false,
        ],
        'entities'=>[
            'driver' => 'local',
            'root' => storage_path('app/public/entities'),
            'url' => env('APP_URL').'/storage/entities',
            'visibility' => 'public',
            'report' => false,
            'throw' => false,
        ],
        'subcategories'=>[
            'driver' => 'local',
            'root' => storage_path('app/public/subcategories'),
            'url' => env('APP_URL').'/storage/subcategories',
            'visibility' => 'public',
            'report' => false,
            'throw' => false,
        ],
        'avatar'=>[
            'driver' => 'local',
            'root' => storage_path('app/public/avatar'),
            'url' => env('APP_URL').'/storage/avatar',
            'visibility' => 'public',
            'report' => false,
            'throw' => false,
        ],




        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
