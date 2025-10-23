<?php

namespace App\Ai\SpeechToText\Api\Request;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class CheckHealthRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/health';
    }
}
