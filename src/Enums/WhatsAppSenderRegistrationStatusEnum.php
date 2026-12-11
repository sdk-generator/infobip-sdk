<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Add phone number status.
 *
 * Used by:
 * - 30350ea3b42c85fe379e7561e2b43510ecd150d18a85f55710d4f6347f698f75.WhatsAppSenderRegistrationStatus
 */
enum WhatsAppSenderRegistrationStatusEnum: string
{
    case OTPREQUESTED = 'OTP_REQUESTED';
    case SUBMITTEDFORREGISTRATION = 'SUBMITTED_FOR_REGISTRATION';
}
