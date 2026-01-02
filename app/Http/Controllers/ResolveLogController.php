<?php

namespace App\Http\Controllers;

use Illuminate\Cache\Repository;
use Illuminate\Http\Request;

class ResolveLogController extends Controller
{

    public function __construct(private Repository $cache) {}
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $this->cache->put('from_controller', 'yep', 60);

        return 'ok';
    }
}
