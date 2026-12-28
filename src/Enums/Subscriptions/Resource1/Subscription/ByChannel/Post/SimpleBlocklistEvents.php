<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post;

enum SimpleBlocklistEvents: string
{
    case BLOCK = 'BLOCK';
    case UNBLOCK = 'UNBLOCK';
}
