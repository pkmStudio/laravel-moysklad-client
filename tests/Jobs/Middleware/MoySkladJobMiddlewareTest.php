<?php

declare(strict_types=1);

use PkmStudio\MoySkladClient\Exceptions\MoySkladApiDisabledException;
use PkmStudio\MoySkladClient\Jobs\Middleware\MoySkladJobMiddleware;

it('lets the job run through when no exception is thrown', function () {
    $middleware = new MoySkladJobMiddleware;
    $ran = false;

    $middleware->handle(new stdClass, function () use (&$ran) {
        $ran = true;
    });

    expect($ran)->toBeTrue();
});

it('releases the job with the recommended delay when the api is disabled', function () {
    $middleware = new MoySkladJobMiddleware;

    $job = Mockery::mock();
    $job->shouldReceive('release')->once()->with(120);

    $middleware->handle($job, function () {
        throw new MoySkladApiDisabledException('circuit open', 120);
    });
});

it('swallows any other throwable without releasing or failing the job', function () {
    $middleware = new MoySkladJobMiddleware;

    $job = Mockery::mock();
    $job->shouldNotReceive('release');
    $job->shouldNotReceive('fail');

    $middleware->handle($job, function () {
        throw new RuntimeException('unexpected boom');
    });

    expect(true)->toBeTrue();
});
