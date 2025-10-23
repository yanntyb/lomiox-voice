<?php

namespace App\Audio;

use App\Audio\Actions\ConvertFileCodec;
use App\Audio\Actions\ConvertFileToMono;

class AudioServiceProvider
{
    private const ALLOWED_EXTENSIONS = ['wav', 'mp3', 'ogg', 'flac'];

    private const MAX_FILE_SIZE = 50 * 1024 * 1024; // 50MB

    public function __construct(private ?string $basePath = null)
    {
        $this->basePath = $basePath ?? storage_path('audio');
    }

    public function configure(string $path): string
    {
        if (! $this->isValidAudioFile($path)) {
            throw new \RuntimeException("Invalid audio file: {$path}");
        }

        $converter = new AudioConverter();

        return $path
            |> (fn ($path) => $converter->convertToMono($path))
            |> (fn ($path) => $converter->convertToCodec($path, 'pcm_s16le'));
    }

    public function recherche(): string
    {
        return $this->configure($this->getFilePath('recherche.wav'));
    }

    /**
     * Get the full path to an audio file
     */
    public function getFilePath(string $filename): string
    {
        $path = $this->basePath.'/'.ltrim($filename, '/');

        if (! file_exists($path)) {
            throw new \RuntimeException("Audio file not found: {$filename}");
        }

        return $path;
    }

    /**
     * Validate if a file is a valid audio file
     */
    public function isValidAudioFile(string $filePath): bool
    {
        if (! file_exists($filePath)) {
            return false;
        }

        if (! is_readable($filePath)) {
            return false;
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if (! in_array($extension, self::ALLOWED_EXTENSIONS)) {
            return false;
        }

        $fileSize = filesize($filePath);
        if ($fileSize === false || $fileSize > self::MAX_FILE_SIZE) {
            return false;
        }

        return true;
    }

    /**
     * Check if a file exists in the base directory
     */
    public function fileExists(string $filename): bool
    {
        $path = $this->basePath.'/'.ltrim($filename, '/');

        return file_exists($path);
    }

    /**
     * Get the base path
     */
    public function getBasePath(): string
    {
        return $this->basePath;
    }

    /**
     * Get allowed extensions
     */
    public function getAllowedExtensions(): array
    {
        return self::ALLOWED_EXTENSIONS;
    }

    /**
     * Get max file size
     */
    public function getMaxFileSize(): int
    {
        return self::MAX_FILE_SIZE;
    }
}
