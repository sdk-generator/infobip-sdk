<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum InThreadAuthenticationStatus: string
{
    case INTERACTIONCANCELED = 'INTERACTION_CANCELED';
    case UNKNOWN = 'UNKNOWN';
    case UNSUPPORTED = 'UNSUPPORTED';
    case VERIFICATIONFAILED = 'VERIFICATION_FAILED';
    case VERIFIED = 'VERIFIED';
}
