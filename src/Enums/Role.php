<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Role: string
{
    case AGENT = 'AGENT';
    case BOT = 'BOT';
    case SUPERVISOR = 'SUPERVISOR';
}
