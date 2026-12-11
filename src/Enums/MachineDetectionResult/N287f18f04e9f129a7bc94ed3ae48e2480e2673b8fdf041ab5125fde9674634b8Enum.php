<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\MachineDetectionResult;

/**
 * Result of Answering Machine Detection. Possible values are `HUMAN` and `MACHINE`.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.MachineDetectionResult
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.DetectionResult
 */
enum N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8Enum: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
}
