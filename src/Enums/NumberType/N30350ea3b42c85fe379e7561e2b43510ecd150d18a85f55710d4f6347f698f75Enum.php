<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\NumberType;

/**
 * Type of the phone number. It specifies verification type.
 *
 * Used by:
 * - 30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75.NumberType
 */
enum N30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75Enum: string
{
    case EXTERNALSMS = 'EXTERNAL_SMS';
    case EXTERNALVOICE = 'EXTERNAL_VOICE';
}
