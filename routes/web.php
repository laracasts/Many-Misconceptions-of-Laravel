<?php

use App\Demo\MagicDemo;
use App\Http\Controllers\PostController;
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
        $facade = Cache::getFacadeRoot();
        $container = app('cache');
        $injected = app(\Illuminate\Cache\CacheManager::class);

        return [
            'facade_obj_id' => spl_object_id($facade),
            'app_obj_id' => spl_object_id($container),
            'inject_obj_id' => spl_object_id($injected),
        ];
});

Route::get('/facade-test', function() {
    Cache::put('episode2', 'hello, world');

    return Cache::get('episode2');
});

Route::resource('posts', PostController::class);

Route::get('/resolve-trace', ResolveLogController::class);