<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventWithFormat8Event: string
{
    case CLICK = 'CLICK';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
}
