<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus404.Message
 */
enum V02CheckPostStatus404Enum: string
{
    case PhoneNumberNotFound = 'Phone number not found.';
}
