<?php

namespace App\Audio\Actions;

use FFMpeg\FFMpeg;
use FFMpeg\Format\Audio\Wav;

class ConvertFileToMono
{
    public function __construct(private ?FFMpeg $ffmpeg = null)
    {
        $this->ffmpeg = $ffmpeg ?? FFMpeg::create();
    }

    public function __invoke(string $inputPath, ?string $outputPath = null): string
    {
        if (! file_exists($inputPath)) {
            throw new \RuntimeException("Input file not found: {$inputPath}");
        }

        // If no output path provided, create a temporary file
        if ($outputPath === null) {
            $outputPath = sys_get_temp_dir().'/'.uniqid('audio_mono_', true).'.wav';
        }

        try {
            $audio = $this->ffmpeg->open($inputPath);

            $format = new Wav;
            $format->setAudioChannels(1);

            $audio->save($format, $outputPath);

            return $outputPath;
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to convert audio to mono: '.$e->getMessage(), 0, $e);
        }
    }
}
