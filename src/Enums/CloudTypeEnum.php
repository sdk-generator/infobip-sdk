<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Push registration id of the instance
 *
 * Used by:
 * - 0b965bbf4d30392749e4c8a67c9c9019687026499d9a24d369daabb6b31c98b8.CloudType
 */
enum CloudTypeEnum: string
{
    case APNS = 'APNS';
    case GCM = 'GCM';
    case HMS = 'HMS';
    case WEB = 'WEB';
}
