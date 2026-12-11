<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Recording type.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.RecordingType
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.RecordingType
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.MediaTypeApiModel
 */
enum RecordingTypeEnum: string
{
    case AUDIO = 'AUDIO';
    case AUDIOANDVIDEO = 'AUDIO_AND_VIDEO';
}
