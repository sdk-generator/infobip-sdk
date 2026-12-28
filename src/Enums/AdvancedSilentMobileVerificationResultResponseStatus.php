<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AdvancedSilentMobileVerificationResultResponseStatus: string
{
    case COMPLETED = 'COMPLETED';
    case DEVICEREDIRECT = 'DEVICE_REDIRECT';
}
