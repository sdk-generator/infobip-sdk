<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\RecordingStatus;

/**
 * Status of call recording.
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.CallRecording.Status
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.RecordingStatus
 * - 7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352e.Status
 */
enum N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Enum: string
{
    case FAILED = 'FAILED';
    case PARTIALLYFAILED = 'PARTIALLY_FAILED';
    case SUCCESSFUL = 'SUCCESSFUL';
}
