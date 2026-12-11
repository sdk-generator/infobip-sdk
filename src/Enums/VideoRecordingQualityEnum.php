<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Video recording quality. Applicable only for recordings with video.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.VideoRecordingQuality
 */
enum VideoRecordingQualityEnum: string
{
    case HIGH = 'HIGH';
    case STANDARD = 'STANDARD';
}
