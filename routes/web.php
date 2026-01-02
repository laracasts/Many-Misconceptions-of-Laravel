<?php

use App\Demo\MagicDemo;
use App\Http\Controllers\ResolveLogController;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo-instance', function() {
    $demo = new MagicDemo();

    return $demo->anyMethod('argument 1', 'argument 2', 'arguments');
});

Route::get('/demo-static', function() {
    return MagicDemo::anyStaticMethod('argument 16', 'argument 22', 'arguments asdf');
});

Route::get('/facade-trace', function() {
    Cache::put('demo', 'Laracasts', 60);

    $viaFacade = Cache::get('demo');
    $repo = app(Repository::class);
    $viaContainer = $repo->get('demo');

    return [
        'viaFacade' => $viaFacade,
        'viaContainer' => $viaContainer,
    ];
});

Route::get('/resolve-trace', ResolveLogController::class);