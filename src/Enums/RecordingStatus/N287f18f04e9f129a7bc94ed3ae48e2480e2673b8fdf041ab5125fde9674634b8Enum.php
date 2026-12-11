<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\RecordingStatus;

/**
 * Recording status provided if recording was attempted.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.RecordingStatus
 */
enum N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Enum: string
{
    case FAILED = 'FAILED';
    case HOSTED = 'HOSTED';
    case SFTP = 'SFTP';
}
