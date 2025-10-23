<?php

namespace App\Ai\SpeechToText\Api;

use App\Ai\SpeechToText\Api\Request\TranscribeRequest;
use App\Audio\Actions\ConvertFileToMono;
use Saloon\Http\Connector;
use Saloon\Http\Response;

class AiConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return 'http://localhost:5001';
    }

    public function transcribe(string $audioFilePath): Response
    {
        $monoFilePath = new ConvertFileToMono;
        $path = $monoFilePath($audioFilePath);

        return $this->send(new TranscribeRequest($path));
    }
}
