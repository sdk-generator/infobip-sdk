<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Message;

/**
 * Detailed error message.
 *
 * Used by:
 * - Errors.Camara.KycMatch.V03.MatchResource.PostStatus404.Message
 */
enum ResourcePostStatus404Enum: string
{
    case ThePhoneNumberProvidedIsNotAssociatedWithACustomerAccount = 'The phone number provided is not associated with a customer account';
}
