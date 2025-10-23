<?php

namespace App\Ai\SpeechToText\Api\Request;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasMultipartBody;

class TranscribeRequest extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::POST;

    private ?string $convertedFilePath = null;

    public function __construct(private string $path) {}

    public function resolveEndpoint(): string
    {
        return '/transcribe';
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue('audio', fopen($this->path, 'rb'), basename($this->path)),
        ];
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        dd($response->json());
    }
}
