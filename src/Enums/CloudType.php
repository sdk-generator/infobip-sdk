<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CloudType: string
{
    case APNS = 'APNS';
    case GCM = 'GCM';
    case HMS = 'HMS';
    case WEB = 'WEB';
}
