<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\RecordingFileLocation;

/**
 * Location of recording file after processing.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.RecordingFile.Location
 * - 6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591e.RecordingFileLocation
 * - 7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352e.ProcessedLocation
 */
enum N6ee61eb40f9e4619d309dfe8df9b479488b43bcde7df95f6a044b2e14abf591eEnum: string
{
    case HOSTED = 'HOSTED';
    case UPLOADED = 'UPLOADED';
    case UPLOADING = 'UPLOADING';
}
