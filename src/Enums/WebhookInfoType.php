<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WebhookInfoType: string
{
    case ONEND = 'ON_END';
    case ONSTATUSCHANGE = 'ON_STATUS_CHANGE';
}
