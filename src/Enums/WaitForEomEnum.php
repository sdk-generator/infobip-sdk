<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates whether end of the message detection is enabled for the call. `ALWAYS` specifies that after detection of `MACHINE` the script will always wait for the end of the message before executing actions defined in `onMachineDetected`. `NEVER` specifies that after detection of `MACHINE` actions defined in `onMachineDetected` will be executed immediately. `ON_DETECTING` specifies that end of the message will be respected as long as actions in `onDetecting` are in progress, once these actions finish the script jumps to `onMachineDetected` section immediately.
 *
 * Used by:
 * - 13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a.WaitForEom
 */
enum WaitForEomEnum: string
{
    case ALWAYS = 'ALWAYS';
    case NEVER_ = 'NEVER';
    case ONDETECTING = 'ON_DETECTING';
}
