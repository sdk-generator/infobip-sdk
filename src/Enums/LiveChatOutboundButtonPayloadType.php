<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LiveChatOutboundButtonPayloadType: string
{
    case POSTBACK = 'POSTBACK';
    case URL = 'URL';
}
