<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post;

enum SimpleViberEvents: string
{
    case CLICK = 'CLICK';
    case CONSENTUPDATE = 'CONSENT_UPDATE';
    case DELIVERY = 'DELIVERY';
    case INBOUNDMESSAGE = 'INBOUND_MESSAGE';
    case SEEN = 'SEEN';
    case TEMPLATEUPDATE = 'TEMPLATE_UPDATE';
}
