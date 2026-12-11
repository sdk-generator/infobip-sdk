<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Camara.NumberRecycling.V02.Check.PostStatus422.Message
 */
enum PostStatus422Enum: string
{
    case TheServiceIsNotAvailableForTheProvidedPhoneNumber = 'The service is not available for the provided phone number';
}
