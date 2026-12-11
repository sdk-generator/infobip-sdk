<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\FileFormat;

/**
 * Format of the file.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.FileFormat
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.RecordingFile.FileFormat
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.FileFormat
 * - 6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591e.FileFormat
 */
enum N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum: string
{
    case MP3 = 'MP3';
    case MP4 = 'MP4';
    case WAV = 'WAV';
}
