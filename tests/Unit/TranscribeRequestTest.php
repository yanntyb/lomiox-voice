<?php

use App\Ai\SpeechToText\Api\Request\TranscribeRequest;
use Saloon\Enums\Method;

test('TranscribeRequest has correct endpoint', function () {
    $request = new TranscribeRequest('/path/to/audio.wav');

    expect($request->resolveEndpoint())->toBe('/transcribe');
});

test('TranscribeRequest uses POST method', function () {
    $request = new TranscribeRequest('/path/to/audio.wav');

    expect($request->getMethod())->toBe(Method::POST);
});
