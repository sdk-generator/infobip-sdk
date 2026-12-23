<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum UnsetOption: string
{
    case ANSWERS = 'ANSWERS';
    case AUTORESPONSE = 'AUTORESPONSE';
    case BLOCKLISTCONFIGURATION = 'BLOCKLISTCONFIGURATION';
    case CONVERSATIONS = 'CONVERSATIONS';
    case FORWARDING = 'FORWARDING';
    case PLATFORM = 'PLATFORM';
    case USERNAME = 'USERNAME';
}
