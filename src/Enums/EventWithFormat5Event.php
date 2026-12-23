<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventWithFormat5Event: string
{
    case CLICK = 'CLICK';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
}
