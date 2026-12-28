<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post;

enum SimpleAppleMessagesForBusinessEvents: string
{
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case TYPINGINDICATOR = 'TYPING_INDICATOR';
}
