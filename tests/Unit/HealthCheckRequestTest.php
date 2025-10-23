<?php

use App\Ai\SpeechToText\Api\Request\CheckHealthRequest;
use Saloon\Enums\Method;

test('HealthCheckRequest has correct endpoint', function () {
    $request = new CheckHealthRequest;

    expect($request->resolveEndpoint())->toBe('/health');
});

test('HealthCheckRequest uses GET method', function () {
    $request = new CheckHealthRequest;

    expect($request->getMethod())->toBe(Method::GET);
});
