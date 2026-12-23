<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum UrlSecurityConfigType: string
{
    case BASIC = 'BASIC';
    case HMAC = 'HMAC';
}
