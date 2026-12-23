<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PushOutboundContentOptionsInboxMessageExpirationTimeUnit: string
{
    case DAYS = 'DAYS';
    case MONTHS = 'MONTHS';
}
