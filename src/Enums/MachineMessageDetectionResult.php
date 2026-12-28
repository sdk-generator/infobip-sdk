<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MachineMessageDetectionResult: string
{
    case BEEP = 'BEEP';
    case SILENCE = 'SILENCE';
    case TIMEOUT = 'TIMEOUT';
}
