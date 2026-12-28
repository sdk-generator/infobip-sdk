<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SubscriptionsSimpleMmsEvents: string
{
    case CLICK = 'CLICK';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
}
