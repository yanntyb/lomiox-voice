<?php

use App\Ai\SpeechToText\Api\AiConnector;

if (! function_exists('ai')) {
    function ai(): AiConnector
    {
        return new AiConnector;
    }
}

if (! function_exists('storage_path')) {
    function storage_path($path = '')
    {
        return __DIR__.'/../storage/'.$path;
    }
}
