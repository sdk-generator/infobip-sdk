<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ApiDomainAccess: string
{
    case GRANTED = 'GRANTED';
    case OWNER = 'OWNER';
}
