<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Result of end of machine message detection.
 *
 * Used by:
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.MachineMessageDetectionResult
 */
enum MachineMessageDetectionResultEnum: string
{
    case BEEP = 'BEEP';
    case SILENCE = 'SILENCE';
    case TIMEOUT = 'TIMEOUT';
}
