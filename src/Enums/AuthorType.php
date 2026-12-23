<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AuthorType: string
{
    case AGENT = 'AGENT';
    case BOT = 'BOT';
    case CUSTOMER = 'CUSTOMER';
    case SYSTEM = 'SYSTEM';
}
