<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ResourceType: string
{
    case ALPHA = 'ALPHA';
    case APPLERESOURCE = 'APPLE_RESOURCE';
    case DOMAIN = 'DOMAIN';
    case NUMBER = 'NUMBER';
    case RCSRESOURCE = 'RCS_RESOURCE';
}
