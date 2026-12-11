<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Subscriptions\Resource1\Subscription\ByChannel;

final class BySubscriptionId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'channel',
        'subscriptionId',
    ];

    public \InfobipSDK\Enums\SubscriptionChannelEnum $channel;
    public string $subscriptionId;

    public function __construct(\InfobipSDK\Enums\SubscriptionChannelEnum $channel, string $subscriptionId)
    {
        $this->channel = $channel;
        $this->subscriptionId = $subscriptionId;
        $this->validateLevel('request');
    }
}
