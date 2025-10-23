<?php

use App\Ai\SpeechToText\Actions\InstallServer;
use App\Ai\SpeechToText\Actions\StartServer;
use App\Ai\SpeechToText\Api\AiConnector;
use App\Ai\SpeechToText\Api\Request\TranscribeRequest;
use App\Audio\AudioServiceProvider;

test('API can transcribe the recherche.wav audio file', function () {
    // Check and install Python dependencies
    $installer = new InstallServer;
    $installed = $installer();

    if (! $installed) {
        $this->markTestSkipped('Python dependencies not installed. Run InstallServer manually or install: pip3 install flask vosk');
    }

    $server = new StartServer;
    $server();

    sleep(2);

    $response = ai()->transcribe(new AudioServiceProvider()->recherche());

    // Debug output if not successful
    if ($response->status() !== 200) {
        echo 'Response status: '.$response->status()."\n";
        echo 'Response body: '.json_encode($response->json(), JSON_PRETTY_PRINT)."\n";
    }

    // Verify the response
    expect($response->status())->toBe(200);
    expect($response->json())->toHaveKey('success');
    expect($response->json()['success'])->toBeTrue();
    expect($response->json())->toHaveKey('transcription');

    // The transcription should contain "recherche" (the French word)
    $transcription = strtolower($response->json()['transcription']);
    expect($transcription)->toContain('recherche');

    // Stop the server
    $server->stop();
});
