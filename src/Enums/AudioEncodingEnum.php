<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Audio encoding format for the media stream.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.AudioEncoding
 */
enum AudioEncodingEnum: string
{
    case BASE64 = 'BASE64';
    case RAW = 'RAW';
}
