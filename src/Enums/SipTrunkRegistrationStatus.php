<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SipTrunkRegistrationStatus: string
{
    case REGISTERED = 'REGISTERED';
    case UNREGISTERED = 'UNREGISTERED';
}
