<?php

namespace App\Audio;

use App\Audio\Actions\ConvertFileCodec;
use App\Audio\Actions\ConvertFileToMono;
use FFMpeg\FFMpeg;

class AudioConverter
{

    private static FFMpeg $ffmpeg;

    public function convertToMono(string $inputPath, ?string $outputPath = null): string
    {
        return new ConvertFileToMono(self::ffmpeg())->__invoke($inputPath, $outputPath);
    }

    public function convertToCodec(string $inputPath, string $codec, ?string $outputPath = null)
    {
        return new ConvertFileCodec(self::ffmpeg())->__invoke($inputPath, $codec, $outputPath);
    }

    public static function ffmpeg(): FFMpeg
    {
        return self::$ffmpeg ??= FFMpeg::create();
    }
}
