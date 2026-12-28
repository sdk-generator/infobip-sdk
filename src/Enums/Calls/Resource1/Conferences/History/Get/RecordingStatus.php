<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Calls\Resource1\Conferences\History\Get;

enum RecordingStatus: string
{
    case FAILED = 'FAILED';
    case PARTIALLYFAILED = 'PARTIALLY_FAILED';
    case SUCCESSFUL = 'SUCCESSFUL';
}
