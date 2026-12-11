<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Camara.SimSwap.V0.Check.PostStatus404.Message
 */
enum V0CheckPostStatus404Enum: string
{
    case SIMSwapCantBeCheckedBecauseThePhoneNumberIsUnknown = 'SIM Swap can\'t be checked because the phone number is unknown';
}
