<?php

use App\Testing\FakeCacheStore;
use Illuminate\Cache\Repository;

test('example', function () {
    $fakeStore = new FakeCacheStore();
    $fakeRepository = new Repository($fakeStore);

    $this->app->instance('cache', $fakeRepository);

    $response = $this->get('/facade-test');

    $response->assertOk();
    $response->assertSee('hello, world');

    $this->assertSame('hello, world', $fakeStore->data['episode2']);
});
