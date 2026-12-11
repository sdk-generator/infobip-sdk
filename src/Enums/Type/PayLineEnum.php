<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Value that indicates whether the line item is final or pending.
 *
 * Used by:
 * - 91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14.ApplePayLineItem.Type
 */
enum PayLineEnum: string
{
    case Final_ = 'final';
    case Pending = 'pending';
}
