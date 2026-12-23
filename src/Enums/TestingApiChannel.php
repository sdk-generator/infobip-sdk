<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TestingApiChannel: string
{
    case CALLS = 'CALLS';
    case LIVECHAT = 'LIVE_CHAT';
    case WHATSAPP = 'WHATSAPP';
}
