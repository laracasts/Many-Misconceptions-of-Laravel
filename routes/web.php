<?php

use App\Demo\MagicDemo;
use App\Domain\BillingCalculator;
use App\Domain\Money;
use App\Domain\PostStatus;
use App\Events\OrderShipped;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ResolveLogController;
use App\Http\Controllers\SecurityController;
use App\Jobs\GenerateReport;
use App\Models\Invoice;
use App\Models\Report;
use App\Services\ApiClient;
use App\Services\Reports\PDF;
use Illuminate\Cache\Repository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Enum;
use Laravel\Pennant\Feature;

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

Route::get('/facade-trace', function(ApiClient $client) {
    // $client is the same as in facade-test    
    
    $facade = Cache::getFacadeRoot();
        $container = app('cache');
        $injected = app(\Illuminate\Cache\CacheManager::class);

        return [
            'facade_obj_id' => spl_object_id($facade),
            'app_obj_id' => spl_object_id($container),
            'inject_obj_id' => spl_object_id($injected),
        ];
});

Route::get('/facade-test', function(ApiClient $client) {
    // $client is the same as in facade-trace 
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
    
    GenerateReport::dispatch($report);
    
    return response()->json(['report_id' => $report->id]);
});

Route::get('/demo-a', function(BillingCalculator $calc) {
    $monthly = new Money(2500);
    $yearly = $calc->yearlyPrice($monthly);

    return [
        'monthly' => $monthly->formatted(),
        'yearly' => $yearly->formatted(),
    ];
});

Route::get('/demo-b', function() {
    $data = request()->validate([
        'status' => ['required', new Enum(PostStatus::class)],
    ]);

    $status = PostStatus::from($data['status']);

    return [
        'raw' => $data['status'],
        'enum' => $status,
        'is_published' => $status === PostStatus::Published,
    ];
});

Route::middleware('throttle:5,1')
    ->prefix('/security')
    ->controller(SecurityController::class)
    ->group(function() {
        Route::get('/csrf', 'create');
        Route::post('/csrf', 'store')
            ->name('security.store');
        Route::get('/xss', 'xss');
        Route::get('/hash/{valueToHash}', 'hash');
        Route::get('/inject', 'inject');
});

Route::get('/feature', function() {
    if(Feature::active('api-v2')) {
        return view('view2');
    }

    return view('view1');
});

Route::get('/ship', function() {
    event(new OrderShipped(1));

    return ['broadcasted' => true];
});

Route::get('/cast', function() {
    $invoice = Invoice::create(['total_cents' => new Money(2500)]);

    return [
        'raw' => $invoice->getRawOriginal('total_cents'),
        'formatted' => $invoice->total_cents->formatted(),
    ];
});

