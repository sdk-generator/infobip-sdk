<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandRegistrationWebhookMessageEvent: string
{
    case BRANDSTATUSUPDATE = 'BRAND_STATUS_UPDATE';
}
