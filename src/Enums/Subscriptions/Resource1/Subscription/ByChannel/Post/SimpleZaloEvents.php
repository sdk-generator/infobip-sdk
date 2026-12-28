<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post;

enum SimpleZaloEvents: string
{
    case CLICK = 'CLICK';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case TEMPLATEUPDATE = 'TEMPLATE_UPDATE';
}
