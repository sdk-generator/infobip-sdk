<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventWithFormatEvent: string
{
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case TYPINGINDICATOR = 'TYPING_INDICATOR';
}
