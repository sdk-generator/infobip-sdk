<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsAppSenderRegistrationStatus: string
{
    case OTPREQUESTED = 'OTP_REQUESTED';
    case SUBMITTEDFORREGISTRATION = 'SUBMITTED_FOR_REGISTRATION';
}
