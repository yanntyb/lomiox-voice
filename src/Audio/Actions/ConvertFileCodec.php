<?php

namespace App\Audio\Actions;

use FFMpeg\FFMpeg;
use FFMpeg\Format\Audio\Wav;

class ConvertFileCodec
{
    public function __construct(private ?FFMpeg $ffmpeg = null)
    {
        $this->ffmpeg = $ffmpeg ?? FFMpeg::create();
    }

    public function __invoke(string $inputPath, string $codec, ?string $outputPath = null): string
    {
        if (! file_exists($inputPath)) {
            throw new \RuntimeException("Input file not found: {$inputPath}");
        }

        if ($outputPath === null) {
            $outputPath = sys_get_temp_dir().'/'.uniqid('audio_codec' . $codec, true).'.wav';
        }

        try {
            $audio = $this->ffmpeg->open($inputPath);

            $format = new Wav;
            $format->setAudioCodec($codec);

            $audio->save($format, $outputPath);

            return $outputPath;
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to convert audio to ' . $codec . ' codec '  . $e->getMessage(), 0, $e);
        }
    }
}
