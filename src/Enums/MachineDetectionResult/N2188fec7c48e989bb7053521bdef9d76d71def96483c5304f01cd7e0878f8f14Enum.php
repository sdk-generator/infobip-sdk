<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\MachineDetectionResult;

/**
 * Machine detection indicates whether the call was answered by a machine (MACHINE) or a human (HUMAN). If machine detection was not enabled or did not return a conclusive result, it will return null (NULL).
 *
 * Used by:
 * - 2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14.MachineDetectionResult
 */
enum N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum: string
{
    case HUMAN = 'HUMAN';
    case MACHINE = 'MACHINE';
    case NULL_ = 'NULL';
}
