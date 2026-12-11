<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Recording status delivered with the record callback.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.RecordingStatusEvent
 */
enum RecordingStatusEventEnum: string
{
    case Completed = 'completed';
    case InProgress = 'in-progress';
}
