<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CredentialsType: string
{
    case BASIC = 'BASIC';
    case HMAC = 'HMAC';
    case OAUTH = 'OAUTH';
}
