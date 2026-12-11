<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Defines which waiting strategy entity the condition applies to. Once defined, cannot be changed.
 *
 * Used by:
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.ConditionType
 */
enum ConditionTypeEnum: string
{
    case QUEUE = 'QUEUE';
    case SENDER = 'SENDER';
}
