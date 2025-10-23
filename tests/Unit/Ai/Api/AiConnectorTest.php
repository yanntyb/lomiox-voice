<?php

use App\Ai\SpeechToText\Api\AiConnector;

test('AiConnector resolves correct base URL', function () {
    $connector = new AiConnector;

    expect($connector->resolveBaseUrl())->toBe('http://localhost:5001');
});
