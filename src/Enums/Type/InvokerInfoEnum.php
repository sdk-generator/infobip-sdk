<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Type of the invoker who triggered the event.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.InvokerInfo.Type
 */
enum InvokerInfoEnum: string
{
    case Client = 'client';
    case System = 'system';
    case User = 'user';
}
