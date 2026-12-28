<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RecordingStatusEvent: string
{
    case Completed = 'completed';
    case InProgress = 'in-progress';
}
