<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SimpleAppleMessagesForBusinessEvents: string
{
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case TYPINGINDICATOR = 'TYPING_INDICATOR';
}
