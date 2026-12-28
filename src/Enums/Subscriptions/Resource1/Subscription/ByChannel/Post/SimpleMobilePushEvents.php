<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post;

enum SimpleMobilePushEvents: string
{
    case DELIVERY = 'DELIVERY';
    case SEEN = 'SEEN';
    case SENT = 'SENT';
}
