<?php

use App\Audio\AudioConverter;
use App\Audio\AudioServiceProvider;

test('AudioConverter can be instantiated', function () {
    $converter = new AudioConverter;

    expect($converter)->toBeInstanceOf(AudioConverter::class);
});

test('AudioConverter can detect stereo audio file', function () {
    $converter = new AudioConverter;

    expect($converter->isStereo(new AudioServiceProvider()->recherche()))->toBeTrue();
});

test('AudioConverter can convert stereo to mono', function () {
    $converter = new AudioConverter;

    // Convert stereo to mono
    $monoPath = $converter->convertToMono(new AudioServiceProvider()->recherche());

    expect($monoPath)->toBeString()
        ->and(file_exists($monoPath))->toBeTrue()
        ->and($converter->isStereo($monoPath))->toBeFalse();

    // Clean up
    @unlink($monoPath);
});

test('AudioConverter can convert to specific output path', function () {
    $converter = new AudioConverter;
    $outputPath = sys_get_temp_dir().'/test_mono_output.wav';

    // Convert with specific output path
    $result = $converter->convertToMono(new AudioServiceProvider()->recherche(), $outputPath);

    expect($result)->toBe($outputPath)
        ->and(file_exists($outputPath))->toBeTrue()
        ->and($converter->isStereo($outputPath))->toBeFalse();

    // Clean up
    @unlink($outputPath);
});

test('AudioConverter throws exception for non-existent input file', function () {
    $converter = new AudioConverter;

    $converter->convertToMono('/path/to/nonexistent.wav');
})->throws(\RuntimeException::class, 'Input file not found');

test('AudioConverter throws exception when checking non-existent file', function () {
    $converter = new AudioConverter;
    $converter->isStereo('/path/to/nonexistent.wav');
})->throws(\RuntimeException::class, 'File not found');

test('AudioConverter detects mono file correctly', function () {
    $converter = new AudioConverter;
    $monoPath = $converter->convertToMono(new AudioServiceProvider()->recherche());
    expect($converter->isStereo($monoPath))->toBeFalse();
});
