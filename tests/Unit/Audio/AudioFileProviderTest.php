<?php

use App\Audio\AudioServiceProvider;

test('AudioFileProvider can be instantiated with default base path', function () {
    $provider = new AudioServiceProvider;

    expect($provider->getBasePath())->toBeString();
});

test('AudioFileProvider can be instantiated with custom base path', function () {
    $customPath = '/custom/path';
    $provider = new AudioServiceProvider($customPath);

    expect($provider->getBasePath())->toBe($customPath);
});

test('AudioFileProvider returns allowed extensions', function () {
    $provider = new AudioServiceProvider;
    $extensions = $provider->getAllowedExtensions();

    expect($extensions)->toBeArray()
        ->and($extensions)->toContain('wav', 'mp3', 'ogg', 'flac');
});

test('AudioFileProvider returns max file size', function () {
    $provider = new AudioServiceProvider;
    $maxSize = $provider->getMaxFileSize();

    expect($maxSize)->toBe(50 * 1024 * 1024);
});

test('AudioFileProvider checks if file exists', function () {
    $provider = new AudioServiceProvider();

    expect($provider->fileExists('recherche.wav'))->toBeTrue();
    expect($provider->fileExists('nonexistent.wav'))->toBeFalse();
});

test('AudioFileProvider can get file path for existing file', function () {
    $provider = new AudioServiceProvider();

    $path = $provider->getFilePath('recherche.wav');

    expect($path)->toBeString()
        ->and($path)->toContain('recherche.wav')
        ->and(file_exists($path))->toBeTrue();
});

test('AudioFileProvider throws exception for non-existent file', function () {
    $provider = new AudioServiceProvider();

    $provider->getFilePath('nonexistent.wav');
})->throws(\RuntimeException::class, 'Audio file not found');

test('AudioFileProvider validates audio files correctly', function () {
    $provider = new AudioServiceProvider();

    $validPath = $provider->getFilePath('recherche.wav');

    expect($provider->isValidAudioFile($validPath))->toBeTrue();
});

test('AudioFileProvider rejects non-existent files', function () {
    $provider = new AudioServiceProvider;

    expect($provider->isValidAudioFile('/path/to/nonexistent.wav'))->toBeFalse();
});
