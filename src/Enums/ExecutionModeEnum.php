<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates whether detection is performed before (`SYNC`) or after (`ASYNC`) bridging the call. `ASYNC` only applies if there is no announcement playing to the callee side, otherwise it behaves like `SYNC`.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.ExecutionMode
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.MachineDetectionModeType
 */
enum ExecutionModeEnum: string
{
    case ASYNC = 'ASYNC';
    case SYNC = 'SYNC';
}
