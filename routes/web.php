<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Config;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/send', function () {
    Mail::to('abderazaqzouhair@gmail.com')->send(new TestMail());
    return 'Test mail sent!';
});

Route::get('/mail-debug', function () {
    $smtp = Config::get('mail.mailers.smtp');
    return response()->json([
        'php' => [
            'loaded_ini' => php_ini_loaded_file(),
            'openssl_version' => defined('OPENSSL_VERSION_TEXT') ? OPENSSL_VERSION_TEXT : null,
            'openssl_cafile' => ini_get('openssl.cafile'),
            'curl_cainfo' => ini_get('curl.cainfo'),
        ],
        'mail_env' => [
            'MAIL_MAILER' => env('MAIL_MAILER'),
            'MAIL_HOST' => env('MAIL_HOST'),
            'MAIL_PORT' => env('MAIL_PORT'),
            'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION'),
            'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS'),
        ],
        'mail_config' => [
            'default' => Config::get('mail.default'),
            'from' => Config::get('mail.from'),
            'smtp' => [
                'host' => $smtp['host'] ?? null,
                'port' => $smtp['port'] ?? null,
                'encryption' => $smtp['encryption'] ?? null,
                'timeout' => $smtp['timeout'] ?? null,
                'local_domain' => $smtp['local_domain'] ?? null,
                'stream' => $smtp['stream'] ?? null,
            ],
        ],
        'dns' => [
            'smtp_host_a' => function_exists('gethostbyname') && !empty($smtp['host']) ? gethostbyname($smtp['host']) : null,
        ],
    ]);
});