<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\SubscriptionChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ChannelSubscriptionIdPathd5544173 extends UriParams
{
    #[Required]
    public SubscriptionChannel $channel;

    #[Required]
    public string $subscriptionId;
}
