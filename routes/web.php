<?php

use App\Demo\MagicDemo;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ResolveLogController;
use App\Models\Report;
use App\Services\Reports\PDF;
use Illuminate\Cache\Repository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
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

Route::post('/reports/generate', function (Request $request) {
    $report = Report::create([
        'user_id' => $request->user()->id,
        'type' => $request->input('type'),
    ]);
    
    // This happens during the HTTP request
    // User waits while this completes
    $data = DB::table('orders')
        ->whereBetween('created_at', [$report->start_date, $report->end_date])
        ->get();
    
    $pdf = PDF::loadView('reports.template', ['data' => $data]);
    $report->update(['file_path' => $pdf->save()]);
    
    // User finally gets a response after 8 seconds
    return response()->json(['report_id' => $report->id]);
});