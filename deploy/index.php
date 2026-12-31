<?php

/*
| Hostinger version of public/index.php.
|
|   /home/<account>/domains/<domain>/laravel/       the whole project
|   /home/<account>/domains/<domain>/public_html/   the contents of "public", plus this file as index.php
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$laravel = __DIR__.'/../laravel';

if (file_exists($maintenance = $laravel.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravel.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $laravel.'/bootstrap/app.php';

$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
