<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Hangup action marks the end of the IVR flow execution, leading to the call actually being hung up.
 *
 * Used by:
 * - 13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a.Hangup
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.Hangup.Action
 */
enum HangupEnum: string
{
    case Hangup = 'hangup';
}
